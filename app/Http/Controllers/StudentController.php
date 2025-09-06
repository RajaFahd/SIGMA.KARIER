<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\Job_listing;
use App\Models\Job_application;
use App\Models\Company;
use App\Models\Mentorship;
use App\Models\Mentor;
use App\Models\Connection;
use App\Models\ClassModel;
use App\Models\Cart;
use App\Models\Payment;
use App\Models\TransactionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // HOME
    public function showHome(Request $request, $id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
    
        $job_listings = Job_listing::with('company');

        // Search by title or description
        if ($request->filled('search')) {
            $job_listings->where(function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%')
                      ->orWhere('desc', 'like', '%' . $request->search . '%');
            });
        }
    
        // Filter by type_paid, type_work, or location
        if ($request->filled('filters') || $request->filled('location')) {
            $job_listings->where(function ($query) use ($request) {
                if ($request->filled('filters')) {
                    $filters = explode(',', $request->filters);
                    foreach ($filters as $filter) {
                        $query->orWhere('type_paid', $filter)
                              ->orWhere('type_work', $filter)
                              ->orWhere('location', 'like', '%' . $filter . '%');
                    }
                }
            
                if ($request->filled('location')) {
                    $query->orWhere('location', 'like', '%' . $request->location . '%');
                }
            });
        }
    
        $job_listings = $job_listings
            ->orderByRaw("CASE 
                            WHEN status = 'verified' THEN 1 
                            WHEN status = 'pending' THEN 2 
                            ELSE 3 
                          END")
            ->orderBy('created_at', 'desc')
            ->paginate(9);
    
        return view('student.home', compact('student', 'job_listings'));
    }
    public function showJobDetail($id, $id_job)
    {
        // Authorization check
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $job = Job_listing::with(['company'])->findOrFail($id_job);
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        // regex ubah URL jadi link <a>
        $job->desc = preg_replace(
            '/(https?:\/\/[^\s]+)/',
            '<a href="$1" target="_blank" class="text-blue-600 underline">Visit Vacancies</a>',
            e($job->desc) // escape dulu biar aman
        );
        // Check if student has already applied
        $hasApplied = Job_application::where('id_student', $student->id_student)
            ->where('id_job', $id_job)
            ->exists();
        // Get application date if exists
        $applicationDate = null;
        if ($hasApplied) {
            $applicationDate = Job_application::where('id_student', $student->id_student)
                ->where('id_job', $id_job)
                ->value('applied_at');
        }

        return view('student.home.detail_job', [
            'student' => $student,
            'job' => $job, 
            'hasApplied' => $hasApplied,
            'applicationDate' => $applicationDate,
            'success' => session('success')
        ]);
    }
    public function applyJob(Request $request, $id, $id_job)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        // Check if already applied
        $hasApplied = Job_application::where('id_student', $id)
            ->where('id_job', $id_job)
            ->exists();
            
        if ($hasApplied) {
            return redirect()->back()->with('error', 'You have already applied for this job');
        }
        Job_application::create([
            'id_student' => $id,
            'id_company' => Job_Listing::findOrFail($id_job)->id_company,
            'id_job'     => $id_job,
            'status'     => 'pending',
            'applied_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }
    public function destroyJob($id, $id_job)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        // Verify the student owns the application
        $application = Job_application::where('id_student', $id)
                                    ->where('id_job', $id_job)
                                    ->firstOrFail();

        // Delete the application
        $application->delete();

        return redirect()->back()->with('success', 'Application cancelled successfully.');
    }
    // MENTORSHIP
    public function showMentorship(Request $request, $id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $mentorships = Mentorship::with(['mentor'])
            ->whereHas('mentor')
            ->when($request->search, function($query) use ($request) {
                return $query->where(function($q) use ($request) {
                    $q->where('topic', 'like', '%'.$request->search.'%')
                      ->orWhereHas('mentor', function($q) use ($request) {
                          $q->where('full_name', 'like', '%'.$request->search.'%');
                      });
                });
            })
            ->where('status', 'pending') // Hanya tampilkan yang ongoing
            ->paginate(9);

        return view('student.mentorship', compact('student','mentorships'));
    }
    public function showDetailMentor($id, $id_mentor)
    {
        // Verify company ownership
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $mentor = Mentor::findOrFail($id_mentor);

        return view('student.mentorship.detailmentor', compact('student', 'mentor'));
    }

    // CONNECTION
    public function showConnection(Request $request, $id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        
        // Dapatkan parameter search dari request
        $search = $request->input('search');
        
        // Query perusahaan dengan filter search jika ada
        $companies = Company::when($search, function ($query) use ($search) {
            return $query->where('name', 'like', '%'.$search.'%')
                       ->orWhere('industry', 'like', '%'.$search.'%')
                       ->orWhere('address', 'like', '%'.$search.'%');
        })->paginate(9);
    
        return view('student.connection', compact('student', 'companies'));
    }
    public function showDetailCompany($id, $id_company)
    {
        // Verify company ownership
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $company = Company::findOrFail($id_company);

        return view('student.connection.detailcompany', compact('student', 'company'));
    }

    // MEMBERSHIP
    public function showClass($id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $classes = ClassModel::paginate(9);

        return view('student.class', compact('student', 'classes'));
    }
    public function showDetailClass($id, $id_class)
    {
        // Verify company ownership
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $class = ClassModel::findOrFail($id_class);

        return view('student.class.detail', compact('student', 'class'));
    }
    public function showCart($id)
    {
        // Pastikan student yang login sesuai
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
    
        // Ambil semua item di cart (tanpa pengecekan availability)
        $cartItems = Cart::with('item')
                    ->where('id_student', $id)
                    ->get();
    
        if ($cartItems->isEmpty()) {
            session()->forget('last_checkout_hash');
        }
    
        // Cek pending payment
        $hasPendingPayment = Payment::where('id_student', $id)
            ->where('status', 'pending')
            ->exists();
        $pendingPayment = Payment::where('id_student', $id)
            ->where('status', 'pending')
            ->first();
    
        // Hash cart
        $currentCartHash = md5(json_encode($cartItems->pluck('id_cart')->sort()->values()->toArray()));
    
        // Tombol checkout aktif kalau:
        // - tidak ada pending payment
        // - cart tidak kosong
        $canCheckout = !$hasPendingPayment && $cartItems->isNotEmpty();
        
        return view('student.cart', compact(
            'cartItems',
            'student',
            'canCheckout',
            'currentCartHash',
            'hasPendingPayment',
            'pendingPayment'
        ));
    }
    public function addCart(Request $request, $id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        // Validasi request
        $request->validate([
            'item_id' => 'required',
            'item_type' => 'required|string|in:mentorship,class'
        ]);

        try {
            // Cari item berdasarkan type
            switch ($request->item_type) {
                case 'mentorship':
                    $item = Mentorship::findOrFail($request->item_id);
                    $itemId = $item->id_mentorship;
                    break;
                case 'class':
                    $item = ClassModel::findOrFail($request->item_id);
                    $itemId = $item->id_class;
                    break;
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid item type'
                    ], 400);
            }

            // Cek apakah item sudah ada di cart
            $existingCart = Cart::where('id_student', $id)
                ->where('item_id', $itemId)
                ->where('item_type', $request->item_type)
                ->first();

            if ($existingCart) {
                // Sudah ada → tolak
                return response()->json([
                    'success' => false,
                    'message' => 'This item is already in your cart'
                ], 409);
            }

            // Buat cart baru
            Cart::create([
                'id_student' => $id,
                'item_id' => $itemId,
                'item_type' => $request->item_type,
                'quantity' => 1,
                'price' => $item->price
            ]);
            // 🔹 Update payment kalau ada yang pending
            $payment = Payment::where('id_student', $student->id_student)
                ->where('status', 'pending')
                ->first();
            
            if ($payment) {
                $payment->amount += $item->price;
                $payment->save();
            }
            return response()->json([
                'success' => true,
                'message' => 'Item added to cart successfully',
                'cart_count' => Cart::where('id_student', $id)->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to cart',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroyCart($id, $id_cart)
    {
        // Verify the authenticated student
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $cartItem = Cart::findOrFail($id_cart);
        // Cari payment aktif student (misal status 'pending')
        $payment = Payment::where('id_student', $student->id_student)
            ->where('status', 'pending')
            ->first();

        if ($payment) {
            // Kurangi total sesuai harga item
            $payment->amount -= $cartItem->item->price;
            if ($payment->amount < 0) {
                $payment->amount = 0; // jaga2 biar ga minus
            }
            $payment->save();
        }
        // Hapus semua item dengan item_type dan item_id yang sama
        $deletedCount = $student->cart()
            ->where('item_type', $cartItem->item_type)
            ->where('item_id', $cartItem->item_id)
            ->delete();

        return back()->with('success', 'Item removed from cart');
    }
    public function showPayment($id)
    {
        // Verify the authenticated student
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        // Ambil semua payment student
        $payments = Payment::with('student.user')
            ->where('id_student', $id)
            ->get();

        // Ambil history transaksi
        $histories = TransactionHistory::where('id_student', $student->id_student)->get();

        // Ambil daftar item langsung dari cart (tanpa session)
        $cartItems = $student->cart()->with('item')->get();
        $itemsList = $cartItems->map(function ($cart) {
            return $cart->item->topic ?? $cart->item->title ?? '';
        })->filter()->implode(', ');
        return view('student.payment', compact('student','payments', 'itemsList', 'histories'));
    }
    public function createPayment(Request $request, $id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $cartItems = $student->cart()->with('item')->get();
    
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang Anda kosong.');
        }
    
        // Hitung total harga
        $totalAmount = $cartItems->sum(fn($cart) => $cart->item->price ?? 0);
    
        if ($totalAmount <= 0) {
            return back()->with('error', 'Cart is empty.');
        }
    
        // Buat daftar item
        $itemsList = $cartItems->map(fn($cart) => $cart->item->topic ?? $cart->item->title ?? '')
            ->filter()
            ->implode(', ');
    
        // Simpan payment
        Payment::create([
            'id_student' => $student->id_student,
            'amount'     => $totalAmount,
            'methode'    => 'bank',
            'status'     => 'pending',
        ]);
    
        return redirect()->route('students.showPayment', ['id' => $id])
            ->with([
                'payments_data' => Payment::with('student.user')->where('id_student', $id)->get(),
                'student_data'  => $student,
                'itemsList_data'=> $itemsList
            ]);
    }
    public function updatePaymentMethod(Request $request, $id, $id_payment)
    {
        // Pastikan student yang login sesuai
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $request->validate([
            'methode' => 'required|in:bank,e-wallet,qris'
        ]);

        $payment = Payment::findOrFail($id_payment);
        $payment->methode = $request->methode;
        $payment->save();

        return redirect()->back()->with('success', 'Metode pembayaran berhasil diperbarui.');
    }
    public function destroyPayment($id, $id_payment)
    {
        // Pastikan student yang login sesuai
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $payment = Payment::with('student')->findOrFail($id_payment);
        // Ambil cart terakhir atau item yang relevan (misal sudah checkout)
        $cartItems = Cart::where('id_student', $payment->id_student)->get();

        // Buat string nama item, aman jika kosong
        $name_item = $cartItems->isNotEmpty()
            ? implode(', ', $cartItems->map(fn($c) => $c->item->title ?? $c->item->topic)->toArray())
            : 'No items';
        // Simpan ke transaction_histories
        TransactionHistory::create([
            'id_student'     => $payment->id_student,
            'id_payment'     => $payment->id_payment,
            'name_item'      => $name_item,
            'total_payment'  => $payment->amount,
            'methode'        => $payment->methode,
            'status'         => $payment->status,
        ]);
        $payment->delete();
        session()->forget('last_checkout_hash');
        return back()->with('success', 'Payment berhasil dihapus.');
    }
    public function destroyHistory($id, $id_history)
    {
        // Pastikan student yang login sesuai
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();
        $history = TransactionHistory::where('id_student', $id)->findOrFail($id_history);
        $history->delete();

        return redirect()->back()->with('success', 'Riwayat transaksi berhasil dihapus.');
    }
//PROFILE
    public function showProfile($id)
    {
        // Cek apakah pengguna saat ini memiliki izin untuk melihat profil ini
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        // Ambil data student beserta relasinya
        $student = Student::with(['user', 'job_application', 'mentorship', 'field'])
                          ->where('id_student', $id)
                          ->firstOrFail();

        // Decode sosmed yang tersimpan dalam format JSON (jika ada)
        $sosmed = json_decode($student->sosmed, true) ?? [];

        // Hitung jumlah lamaran kerja dan jumlah bimbingan
        $applyCount = Job_application::where('id_student', $student->id_student)->count();
        $mentorshipCount = $student->mentorship()->count();
        $connectionCount = Connection::where('id_student', $student->id_student)->count();

        // Tampilkan data ke view
        return view('student.profile', compact('student', 'sosmed', 'applyCount', 'mentorshipCount', 'connectionCount'));
    }

    public function createStudentProfile($id)
    {
        $student = Student::where('id_user', $id)->first() ?? null;

        if ($student) {
            // Jika sudah ada data student, langsung redirect ke profile
            return redirect()->route('students.showHome', ['id' => $id]);
        }

        return view('student.profile.create', compact('id', 'student'));
    }
    public function storeStudentProfile(Request $request, $id_user)
    {
        $existing = Student::where('id_user', $id_user)->first();
        if ($existing) {
            return redirect()->route('students.showProfile', ['id' => $existing->id_student]);
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'desc' => 'required|string',
            'university' => 'required|string|max:255',
            'major' => 'required|string',
            'phone' => 'required|string|max:20|regex:/^8[1-9][0-9]{6,11}$/',
            'address' => 'required|string',
            'sosmed' => 'nullable|string',
            'experience' => 'required|string',
            'position' => 'required|string|max:100',
            'skill' => 'required|string',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'cv' => 'nullable|file|mimes:pdf,doc,docx',
            'portfolio' => 'nullable|file|mimes:pdf,doc,docx',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $cvPath = $request->hasFile('cv') ? $request->file('cv')->store('cvs', 'public') : null;
        $portfolioPath = $request->hasFile('portfolio') ? $request->file('portfolio')->store('portfolios', 'public') : null;
        $imgPath = $request->hasFile('img')  ? $request->file('img')->store('profile_images', 'public') : null;

        $student = Student::create([
            'id_user' => $id_user,
            'full_name' => $request->full_name,
            'desc' => $request->desc,
            'university' => $request->university,
            'major' => $request->major,
            'phone' => $request->phone,
            'address' => $request->address,
            'sosmed' => $request->sosmed,
            'experience' => $request->experience,
            'cv' => $cvPath,
            'portfolio' => $portfolioPath,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'img' => $imgPath,
        ]);
        // Ambil field pertama yang sudah ada
        $field = $student->field()->first();
            
        $skills = explode(',', $request->skill);
        $position = $request->position;

        foreach ($skills as $skill) {
            $student->field()->create([
                'position' => $position,
                'skill' => trim($skill), // trim biar ga ada spasi ekstra
            ]);
        }

        return redirect()->route('students.showProfile', ['id' => $student->id_student])
            ->with('success', 'Profile created successfully!');
    }


    public function editStudentProfile($id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        $student = Student::findOrFail($id);
        return view('student.profile.update', compact('student'));
    }

    public function updateStudentProfile(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'desc' => 'required|string',
            'university' => 'required|string|max:255',
            'major' => 'required|string',
            'phone' => 'required|string|max:20|regex:/^8[1-9][0-9]{6,11}$/',
            'address' => 'required|string',
            'sosmed' => 'nullable|string',
            'experience' => 'required|string',
            'position' => 'required|string|max:100',
            'skill' => 'required|string',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'cv' => 'nullable|file|mimes:pdf,doc,docx',
            'portfolio' => 'nullable|file|mimes:pdf,doc,docx',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $student = Student::findOrFail($id);

        // Upload CV
        if ($request->hasFile('cv')) {
            if ($student->cv) {
                Storage::delete('public/cvs/' . $student->cv);
            }
            $cvPath = $request->file('cv')->store('cvs', 'public');
            $student->cv = str_replace('public/cvs/', '', $cvPath);
        }

        if ($request->hasFile('portfolio')) {
            if ($student->portfolio) {
                Storage::delete('public/portfolios/' . $student->portfolio);
            }
            $portfolioPath = $request->file('portfolio')->store('portfolios', 'public');
            $student->portfolio = str_replace('public/portfolios/', '', $portfolioPath);
        }

        if ($request->hasFile('img')) {
            if ($student->img) {
                Storage::delete('public/profile_images/' . $student->img);
            }
            $imgPath = $request->hasFile('img')  ? $request->file('img')->store('profile_images', 'public') : null;
            $student->img = str_replace('public/profile_images/', '', $imgPath);
        }

        // Update data
        $student->full_name = $request->full_name;
        $student->desc = $request->desc;
        $student->university = $request->university;
        $student->major = $request->major;
        $student->phone = $request->phone;
        $student->address = $request->address;
        $student->sosmed = $request->sosmed;
        $student->experience = $request->experience;
        $student->birth_date = $request->birth_date;
        $student->gender = $request->gender;
        $student->save();
        $field = $student->field()->first();
        $student->field()->delete();
        $skills = explode(',', $request->skill);
        $position = $request->position;
            
        foreach ($skills as $skill) {
            $student->field()->create([
                'position' => $position,
                'skill' => trim($skill),
            ]);
        }
        return redirect()->route('students.showProfile', $id)->with('success', 'Profile updated successfully!');
    }
    public function showApply($id)
    {
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }

        $student = Student::with('job_application.job_listing.company')->findOrFail($id);
        $applications = $student->job_application;

        return view('student.profile.apply', compact('student', 'applications'));
    }

    public function showMentorshipProfile($id)
    {
        // Pastikan student login sesuai
        if (auth()->user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
    
        // Ambil data student + mentorship (via pivot)
        $student = Student::with(['mentorship.mentor.user'])->findOrFail($id);
    
        // Ambil mentorships dari relasi pivot
        $mentorships = $student->mentorship ?? collect();
    
        return view('student.profile.mentorship', compact('student', 'mentorships'));
    }

    public function showConnectionProfile(Request $request, $id)
    {
        // Verify the authenticated student matches the requested profile
        if (Auth::user()->student->id_student != $id) {
            abort(403, 'Unauthorized access');
        }
        // Ambil data student + mentorship (via pivot)
        $student = Student::with('user')->where('id_user', auth()->user()->id_user)->first();

        $search = $request->input('search');
        // Get all connections for this student with company data
        $connections = Connection::with('company')
            ->where('id_student', $id)
            ->when($search, function ($query) use ($search) {
                $query->whereHas('company', function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                      ->orWhere('industry', 'like', '%'.$search.'%')
                      ->orWhere('address', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();
        return view('student.profile.connection', [
            'connections' => $connections,
            'student' => Auth::user()->student
        ]);
    }
    public function acceptConnectionProfile($id, $connection)
    {
        // Validasi kepemilikan comstudentpany
        $student = Auth::user()->student;
        if (!$student || $student->id_student != $id) {
            abort(403, 'Unauthorized action.');
        }

        // Temukan koneksi yang dimaksud
        $connection = Connection::where('id_connection', $connection)
                        ->where('id_student', $id)
                        ->firstOrFail();

        // Validasi status harus pending
        if ($connection->status != 'pending') {
            return back()->with('error', 'Hanya koneksi dengan status pending yang bisa diterima.');
        }

        // Update status
        $connection->update(['status' => 'connected']);

        return back()->with('success', 'Koneksi berhasil diterima.');
    }
    /**
     * Remove a connection
     */
    public function destroyConnectionProfile(Request $request, $id, $connection)
    {
        // Verify the authenticated student matches the requested profile
        if (Auth::user()->student->id_student != $id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }

        try {
            $connection = Connection::where('id_connection', $connection)
                ->where('id_student', $id)
                ->firstOrFail();

            $connection->delete();

            return response()->json([
                'success' => true,
                'message' => 'Connection removed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove connection: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new connection request
     */
    public function createConnection(Request $request, $id, $companyId)
    {
        // Verify the authenticated student matches the requested profile
        if (Auth::user()->student->id_student != $id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }
        
        try {
            // Check if connection already exists
            $existing = Connection::where('id_student', $id)
                ->where('id_company', $companyId)
                ->exists();
            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Connection request already exists'
                ], 400);
            }

            // Create new connection
            Connection::create([
                'id_student' => $id,
                'id_company' => $companyId,
                'status' => 'pending',
                'requested_by' => 'student',
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Connection request sent successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create connection: ' . $e->getMessage()
            ], 500);
        }
    }
}   