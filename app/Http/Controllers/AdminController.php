<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Company;
use App\Models\Job_listing;
use App\Models\Mentorship;
use App\Models\Cart;
use App\Models\Payment;
use App\Models\Honor;
use App\Models\TransactionHistory;
use App\Models\ClassModel;
use App\Models\Homepage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
//HOMEPAGE
    public function indexHomepage()
    {
        // Kalau masih ada session login
        if (Auth::check()) {
            $user = Auth::user();      
            return $this->redirectByRole($user);
        }
        $banners = Homepage::where('type', 'banner')->get();
        $ratings = Homepage::where('type', 'rating')->get();
        $mitras  = Homepage::where('type', 'logo_mitra')->get();
        
        return view('homepage', compact('banners', 'ratings', 'mitras'));
    }
    private function redirectByRole($user)
    {
        switch ($user->role) {
            case 'student':
                $student = Student::where('id_user', $user->id_user)->first();
                if (!$student) {
                    return redirect()->route('students.createProfile', ['id' => $user->id_user]);
                }
                return redirect()->route('students.showHome', ['id' => $student->id_student]);
            
            case 'mentor':
                $mentor = Mentor::where('id_user', $user->id_user)->first();
                if (!$mentor) {
                    return redirect()->route('mentors.createProfile', ['id' => $user->id_user]);
                }
                if ($mentor->status === 'pending') {
                    Auth::logout();
                    return redirect('/signin')->withErrors([
                        'email' => 'Akun Anda non-aktif, harap segera hubungi admin untuk konfirmasi.'
                    ]);
                }
                return redirect()->route('mentors.showHome', ['id' => $mentor->id_mentor]);
            
            case 'company':
                $company = Company::where('id_user', $user->id_user)->first();
                if (!$company) {
                    return redirect()->route('companies.createProfile', ['id' => $user->id_user]);
                }
                if ($company->status === 'pending') {
                    Auth::logout();
                    return redirect('/signin')->withErrors([
                        'email' => 'Akun Anda non-aktif, harap segera hubungi admin untuk konfirmasi.'
                    ]);
                }
                return redirect()->route('companies.showHome', ['id' => $company->id_company]);
            
            case 'admin':
                $admin = Admin::where('id_user', $user->id_user)->first();
                if (!$admin) {
                    Auth::logout();
                    return redirect('/signin')->withErrors(['email' => 'Anda bukan admin']);
                }
                return redirect()->route('admin.home', ['id' => $admin->id_admin]);
            
            default:
                Auth::logout();
                return redirect('/signin')->withErrors(['email' => 'Role tidak dikenali.']);
        }
    }
//ADMIN HOME    
    public function showHome($id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $totalStudents = Student::count();
        $totalMentors = Mentor::count();
        $totalCompanies = Company::count();
        $totalJob = Job_listing::count();
        $totalMentorship = Mentorship::count();
        $homepages = Homepage::all();
        
        return view('admin.home', compact('admin', 'totalStudents', 'totalMentors', 'totalCompanies', 'totalJob', 'totalMentorship', 'homepages'));
    }
//MANAGE BANNER
    public function storeManageBanner(Request $request, $id)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $request->validate([
            'type' => 'required|in:banner,rating,logo_mitra',
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $imagePath = $request->file('img')->store('homepage', 'public');
            
            Homepage::create([
                'type' => $request->type,
                'img' => $imagePath
            ]);

            return redirect()->route('admin.home', ['id' => $admin -> id_admin])->with('success', 'Added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add banner: ' . $e->getMessage());
        }
    }

    public function updateManageBanner(Request $request, $id, $id_homepage)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $request->validate([
            'type' => 'required|in:banner,rating,logo_mitra',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $homepage = Homepage::findOrFail($id_homepage);
            $data = ['type' => $request->type];

            if ($request->hasFile('img')) {
                // Delete old image
                if ($homepage->img) {
                    Storage::disk('public')->delete($homepage->img);
                }
                $data['img'] = $request->file('img')->store('homepage', 'public');
            }

            $homepage->update($data);

            return redirect()->route('admin.home', ['id' => $admin -> id_admin])->with('success', 'Banner updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update banner: ' . $e->getMessage());
        }
    }

    public function destroyManageBanner($id, $id_homepage)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        try {
            $homepage = Homepage::findOrFail($id_homepage);
            
            // Delete image from storage
            if ($homepage->img) {
                Storage::disk('public')->delete($homepage->img);
            }
            
            $homepage->delete();

            return redirect()->route('admin.home', ['id' => $admin -> id_admin])->with('success', 'Banner deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete banner: ' . $e->getMessage());
        }
    }
//MANAGE STUDENT
    public function indexManageStudent(Request $request, $id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $query = Student::query();
    
        // Search by name or ID (tetap AND dengan filter lainnya)
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('id_student', $search);
            });
        }
    
        // OR logic untuk filter lainnya
        $query->where(function ($q) use ($request) {
            if ($request->filled('university')) {
                $q->orWhere('university', 'like', "%{$request->university}%");
            }
            if ($request->filled('major')) {
                $q->orWhere('major', 'like', "%{$request->major}%");
            }
            if ($request->filled('gender')) {
                $q->orWhere('gender', $request->gender);
            }
            if ($request->filled('membership')) {
                $q->orWhere('membership', $request->membership);
            }
        });
    
        $students = $query->orderBy('created_at', 'desc')->paginate(9);
        return view('admin.student', compact('students', 'admin'));
    }

    public function showManageStudent($id, $id_student)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $student = Student::with('user')->findOrFail($id_student);
        return view('admin.student.show', compact('student', 'admin'));
    }

    public function toggleMembership($id, $id_student)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $student = Student::findOrFail($id_student);
        $student->membership = !$student->membership;
        $student->save();

        return redirect()->back()->with('success', 'Membership status updated.');
    }

    public function destroyManageStudent($id, $id_student)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $student = Student::findOrFail($id_student);
        $student->delete();

        return redirect()->back()->with('success', 'Student removed.');
    }

//MANAGE MENTOR
    public function indexManageMentor(Request $request, $id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $q = Mentor::query();

        // OR logic untuk semua filter
        $q->where(function ($query) use ($request) {
            if ($request->filled('full_name')) {
                $query->orWhere('full_name', 'like', '%'.$request->full_name.'%');
            }
            if ($request->filled('expertise')) {
                $query->orWhere('expertise', 'like', '%'.$request->expertise.'%');
            }
            if ($request->filled('status')) {
                $query->orWhere('status', $request->status);
            }
        });

        $mentors = $q->orderBy('full_name')->paginate(9);
        return view('admin.mentor', compact('mentors', 'admin'));
    }

    public function showManageMentor($id, $id_mentor)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentor = Mentor::with('user')->findOrFail($id_mentor);
        return view('admin.mentor.show', compact('mentor', 'admin'));
    }

    public function toggleStatusManageMentor($id, $id_mentor)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentor = Mentor::findOrFail($id_mentor);
        $mentor->status = $mentor->status === 'verified' ? 'pending' : 'verified';
        $mentor->save();

        return redirect()->back()->with('success', 'Status mentor diperbarui.');
    }

    public function destroyManageMentor($id, $id_mentor)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }

        $admin = Admin::with('user')->where('id_admin', $id)
            ->where('id_user', auth()->id())
            ->firstOrFail();

        $mentor = Mentor::findOrFail($id_mentor);

        // Ambil dulu semua mentorship yg terkait mentor ini
        $mentorships = $mentor->mentorship()->get();

        // Lepas pivot
        $mentor->mentorship()->detach();

        // Cek setiap mentorship
        foreach ($mentorships as $mentorship) {
            // Kalau mentorship ini sudah tidak punya mentor lain → hapus
            if ($mentorship->mentor()->count() === 0) {
                $mentorship->delete();
            }
        }

        // Hapus mentor
        $mentor->delete();

        return redirect()->back()->with('success', 'Mentor dan mentorship terkait berhasil dihapus.');
    }

//MANAGE COMPANY
    public function indexManageCompany(Request $request, $id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $q = Company::query();

        // OR logic untuk semua filter
        $q->where(function ($query) use ($request) {
            if ($request->filled('name')) {
                $query->orWhere('name', 'like', '%'.$request->name.'%');
            }
            if ($request->filled('industry')) {
                $query->orWhere('industry', 'like', '%'.$request->industry.'%');
            }
            if ($request->filled('address')) {
                $query->orWhere('address', 'like', '%'.$request->address.'%');
            }
            if ($request->filled('status')) {
                $query->orWhere('status', $request->status);
            }
        });

        $companies = $q->orderBy('name')->paginate(9);
        return view('admin.company', compact('companies', 'admin'));
    }

    public function showManageCompany($id, $id_company)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $company = Company::with('user')->findOrFail($id_company);
        return view('admin.company.show', compact('company', 'admin'));
    }

    public function toggleStatusManageCompany($id, $id_company)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $company = Company::findOrFail($id_company);
        $company->status = $company->status === 'verified' ? 'pending' : 'verified';
        $company->save();

        return redirect()->back()->with('success', 'Status company diperbarui.');
    }

    public function destroyManageCompany($id, $id_company)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $company = Company::findOrFail($id_company);
        $company->delete();
        return redirect()->back()->with('success', 'Company dihapus.');
    }

//MANAGE JOB
    public function indexManageJob(Request $request, $id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $q = Job_listing::query();

        // OR logic untuk semua filter
        $q->where(function ($query) use ($request) {
            if ($request->filled('title')) {
                $query->orWhere('title', 'like', '%'.$request->title.'%');
            }
            if ($request->filled('location')) {
                $query->orWhere('location', 'like', '%'.$request->location.'%');
            }
            if ($request->filled('type_work')) {
                $query->orWhere('type_work', $request->type_work);
            }
            if ($request->filled('type_paid')) {
                $query->orWhere('type_paid', $request->type_paid);
            }
            if ($request->filled('quota')) {
                $query->orWhere('quota', $request->quota);
            }
            if ($request->filled('status')) {
                $query->orWhere('status', $request->status);
            }
            if ($request->filled('deadline')) {
                $query->orWhereDate('deadline', $request->deadline);
            }
        });

        $jobs = $q
            ->orderByRaw("CASE 
                            WHEN status = 'verified' THEN 1 
                            WHEN status = 'pending' THEN 2 
                            ELSE 3 
                          END")
            ->orderBy('created_at', 'desc')
            ->paginate(9);
        return view('admin.job', compact('jobs', 'admin'));
    }

    public function showManageJob($id, $id_job)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $job = Job_listing::with('company')->findOrFail($id_job);
        // regex ubah URL jadi link <a>
        $job->desc = preg_replace(
            '/(https?:\/\/[^\s]+)/',
            '<a href="$1" target="_blank" class="text-blue-600 underline">Visit Vacancies</a>',
            e($job->desc) // escape dulu biar aman
        );
        return view('admin.job.show', compact('job', 'admin'));
    }

    public function toggleStatusManageJob($id, $id_job)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $job = Job_listing::findOrFail($id_job);
        $job->status = $job->status === 'verified' ? 'pending' : 'verified';
        $job->save();

        return redirect()->back()->with('success', 'Status job listing diperbarui.');
    }

    public function destroyManageJob($id, $id_job)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $job = Job_listing::findOrFail($id_job);
        $job->delete();

        return redirect()->back()->with('success', 'Job listing dihapus.');
    }

//MANAGE MENTORSHIP
    public function indexManageMentorship(Request $request, $id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentorships = Mentorship::query()
            ->when(request('topic'), function($query) {
                $query->where('topic', 'like', '%'.request('topic').'%');
            })
            ->when(request('date'), function($query) {
                $query->whereDate('date', request('date'));
            })
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->orderBy('date', 'desc')
            ->paginate(10);
        return view('admin.mentorship', compact('mentorships', 'admin'));
    }

    public function showManageMentorship($id, $id_mentorship)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentorship = Mentorship::with(['mentor', 'student'])->findOrFail($id_mentorship);
        // ambil semua transaction_histories yang punya payment
        $histories = TransactionHistory::with(['student'])->get();
        return view('admin.mentorship.show', compact('mentorship', 'admin', 'histories'));
    }
    public function storeOrUpdateStudent(Request $request, $id, $id_mentorship)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }

        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        $request->validate([
            'id_history' => 'required|exists:transaction_histories,id_history',
        ]);

        $mentorship = Mentorship::findOrFail($id_mentorship);

        // PERBAIKAN: Gunakan where + firstOrFail
        $history = TransactionHistory::with(['student'])->where('status', 'paid')->where('id_history', $request->id_history)->firstOrFail();

        // Langsung gunakan data student dari transaction history
        if (!$history->id_student) {
            return back()->with('error','Transaksi tidak memiliki student valid.');
        }
        // Cari student berdasarkan ID yang disimpan di history
        $student = Student::find($history->id_student);
        
        if (!$student) {
            return back()->with('error','Student tidak ditemukan.');
        }
        // hapus data lama di mentorship_student untuk mentorship ini
        $mentorship->student()->detach();

        // attach student dengan menyertakan id_history
        $mentorship->student()->attach($history->student->id_student, [
            'id_history' => $history->id_history // TAMBAHKAN INI
        ]);

        return back()->with('success', 'Student otomatis terhubung dari Payment & berhasil diperbarui.');
    }

    public function toggleStatusManageMentorship($id, $id_mentorship)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentorship = Mentorship::findOrFail($id_mentorship);
        if ($mentorship->status === 'pending') {
            $mentorship->status = 'ongoing';
        } elseif ($mentorship->status === 'ongoing') {
            $mentorship->status = 'completed';
        } elseif ($mentorship->status === 'completed') {
            $mentorship->status = 'canceled';
        } else {
            $mentorship->status = 'pending';
        }
        $mentorship->save();

        return redirect()->back()->with('success', 'Status mentorship diperbarui.');
    }

    public function destroyManageMentorship($id, $id_mentorship)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentorship = Mentorship::findOrFail($id_mentorship);
        $mentorship->delete();
        return redirect()->back()->with('success', 'Mentorship dihapus.');
    }
    public function indexManageClass($id)
    {
        // Verify the authenticated admin matches the requested profile
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $classes = ClassModel::query()
            ->when(request('title'), function($query) {
                $query->where('title', 'like', '%'.request('title').'%');
            })
            ->when(request('min_price'), function($query) {
                $query->where('price', '>=', request('min_price'));
            })
            ->when(request('max_price'), function($query) {
                $query->where('price', '<=', request('max_price'));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.class', compact('admin', 'classes'));
    }
    // Show create form
    public function createManageClass($id)
    {
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        return view('admin.class.create', compact('admin'));
    }

    // Store new class
    public function storeManageClass(Request $request, $id)
    {
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $class = new ClassModel();
        $class->title = $validated['title'];
        $class->description = $validated['description'];
        $class->price = $validated['price'];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('class_images', 'public');
            $class->img = $path;
        }

        $class->save();
        // Update title dengan kode yang benar setelah dapat ID
        $class->title = 'CLS#' . $class->id_class . '-' . str_replace('CLS#-', '', $validated['title']);
        $class->save();
        return redirect()->route('admin.classes.index', compact('id'))
                        ->with('success', 'Class created successfully');
    }

    // Show edit form
    public function editManageClass($id, $id_class)
    {
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        $class = ClassModel::findOrFail($id_class);

        return view('admin.class.update', compact('admin', 'class'));
    }

    // Update class
    public function updateManageClass(Request $request, $id, $id_class)
    {
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        $class = ClassModel::findOrFail($id_class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        // Pastikan title tetap mengandung kode class yang benar
        $validated['title'] = 'CLS#' . $class->id_class . '-' . str_replace('CLS#' . $class->id_class . '-', '', $validated['title']);
        $class->title = $validated['title'];
        $class->description = $validated['description'];
        $class->price = $validated['price'];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($class->img) {
                Storage::disk('public')->delete($class->img);
            }

            $path = $request->file('image')->store('class_images', 'public');
            $class->img = $path;
        }

        $class->save();

        return redirect()->route('admin.classes.index', compact('id'))
                        ->with('success', 'Class updated successfully');
    }

    // Delete class
    public function destroyManageClass($id, $id_class)
    {
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        $class = ClassModel::findOrFail($id_class);

        // Delete image if exists
        if ($class->img) {
            Storage::disk('public')->delete($class->img);
        }

        $class->delete();

        return redirect()->route('admin.classes.index', compact('id'))
                        ->with('success', 'Class deleted successfully');
    }
    public function indexManagePayment($id)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }

        $admin = Admin::with('user')
            ->where('id_admin', $id)
            ->where('id_user', auth()->id())
            ->firstOrFail();

        // Payments untuk list + filter
        $payments = Payment::with(['student.user', 'student.cart.item'])
            ->when(request('student'), function($query) {
                $query->whereHas('student.user', function($q) {
                    $q->where('full_name', 'like', '%' . request('student') . '%');
                });
            })
            ->when(request('payment_id'), function($query) {
                $query->where('id_payment', request('payment_id'));
            })
            ->when(request('status'), function($query) {
                $query->where('status', request('status'));
            })
            ->orderBy('payment_date', 'desc')
            ->paginate(10);

        // Semua riwayat transaksi
        $histories = TransactionHistory::with('student.user')->get();

        return view('admin.payment', compact('admin', 'payments', 'histories'));
    }

    public function destroyHistory($id, $id_history)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }

        $history = TransactionHistory::findOrFail($id_history);
        $history->delete();

        return redirect()->back()->with('success', 'Riwayat transaksi berhasil dihapus.');
    }
    public function updatePaymentStatus($id, $id_payment)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $payment = Payment::findOrFail($id_payment);
        $payment->update([
            'status' => request('status'),
            'payment_date' => request('status') == 'paid' ? now() : null
        ]);

        return back()->with('success', 'Payment status updated');
    }

    public function updatePaymentDate($id, $id_payment)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $payment = Payment::findOrFail($id_payment);
        $payment->update([
            'payment_date' => request('payment_date')
        ]);

        return back()->with('success', 'Payment date updated');
    }
    public function destroyPayment($id, $id_payment)
    {
        // Pastikan student yang login sesuai
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        // Ambil payment beserta student
        $payment = Payment::with('student')->findOrFail($id_payment);

        // Ambil cart terakhir atau item yang relevan
        $cartItems = Cart::where('id_student', $payment->id_student)->get();

        // Buat string nama item, aman jika kosong
        $name_item = $cartItems->isNotEmpty()
            ? implode(', ', $cartItems->map(fn($c) => $c->item->title ?? $c->item->topic)->toArray())
            : 'No items';

        // Simpan ke transaction_histories
        TransactionHistory::create([
            'id_student'    => $payment->id_student,
            'name_item'     => $name_item,
            'total_payment' => $payment->amount,
            'methode'       => $payment->methode,
            'status'        => $payment->status,
        ]);
        $payment->delete();
        session()->forget('last_checkout_hash');
        return back()->with('success', 'Payment berhasil dihapus.');
    }
    // Tampilkan semua honor
    public function indexManageHonor($id)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $honors = Honor::with('mentor')->get();
        return view('admin.honor', compact('admin', 'honors'));
    }

    // Form create honor
    public function createManageHonor($id)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $mentors = Mentor::all();
        return view('admin.honor.create', compact('admin', 'mentors'));
    }

    // Simpan honor baru
    public function storeManageHonor(Request $request, $id)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $request->validate([
            'id_mentor' => 'required|exists:mentors,id_mentor',
            'title' => 'required|string|max:100',
            'desc' => 'required|string',
            'date_awarded' => 'required|date',
        ]);

        Honor::create($request->all());
        return redirect()->route('admin.honors.index', ['id' => $id])->with('success', 'Honor added successfully.');
    }

    // Form edit honor
    public function editManageHonor($id, $id_honor)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $honor = Honor::findOrFail($id_honor);
        $mentors = Mentor::all();
        return view('admin.honor.update', compact('admin', 'honor', 'mentors'));
    }

    // Update honor
    public function updateManageHonor(Request $request, $id, $id_honor)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $request->validate([
            'id_mentor' => 'required|exists:mentors,id_mentor',
            'title' => 'required|string|max:100',
            'desc' => 'required|string',
            'date_awarded' => 'required|date',
        ]);

        $honor = Honor::findOrFail($id_honor);
        $honor->update($request->all());

        return redirect()->route('admin.honors.index', ['id' => $id])->with('success', 'Honor updated successfully.');
    }

    // Hapus honor
    public function destroyManageHonor($id, $id_honor)
    {
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $honor = Honor::findOrFail($id_honor);
        $honor->delete();
        return redirect()->route('admin.honors.index', ['id' => $id])->with('success', 'Honor deleted successfully.');
    }
    public function showCart($id)
    {
        // Pastikan admin yang login sesuai ID URL (opsional)
        if (Auth::user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
    
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

        $query = Cart::with(['student', 'item']);

        $searchTerm = request('search');
        $hasSearchResults = false;

        if (!empty($searchTerm)) {
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHasMorph('item', \App\Models\ClassModel::class, function ($q2) use ($searchTerm) {
                    $q2->where('title', 'like', "%{$searchTerm}%");
                })->orWhereHasMorph('item', \App\Models\Mentorship::class, function ($q2) use ($searchTerm) {
                    $q2->where('topic', 'like', "%{$searchTerm}%");
                });
            });
        
            $hasSearchResults = $query->clone()->exists();
        }


        $carts = $query->get();

        return view('admin.cart', compact('admin', 'carts', 'searchTerm', 'hasSearchResults'));
    }
    public function bulkDelete(Request $request, $id)
    {
        try {
            // Authorization check
            if (Auth::user()->admin->id_admin != $id) {
                abort(403, 'Unauthorized access');
            }

            $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();

            // Validasi input request
            $validated = $request->validate([
                'search' => 'required|string|max:255',
            ]);

            $searchTerm = $validated['search'];
            Log::info('Bulk delete initiated for search term: ' . $searchTerm);

            DB::beginTransaction();

            // Query untuk mencari cart items berdasarkan search term
            $cartsQuery = Cart::where(function($query) use ($searchTerm) {
                $query->whereHasMorph(
                    'item',
                    [\App\Models\ClassModel::class],
                    function($q) use ($searchTerm) {
                        $q->where('title', 'like', "%{$searchTerm}%");
                    }
                )
                ->orWhereHasMorph(
                    'item',
                    [\App\Models\Mentorship::class],
                    function($q) use ($searchTerm) {
                        $q->where('topic', 'like', "%{$searchTerm}%");
                    }
                );
            });

            // Debug: log SQL query
            Log::info('Bulk delete SQL: ' . $cartsQuery->toSql());
            Log::info('Bulk delete bindings: ', $cartsQuery->getBindings());

            $deletedCount = $cartsQuery->count();
            Log::info('Items found for deletion: ' . $deletedCount);

            if ($deletedCount > 0) {
                $cartsQuery->delete();
                Log::info('Successfully deleted ' . $deletedCount . ' cart items');
            }

            DB::commit();

            return redirect()->route('admin.cart.show', ['id' => $id])
                ->with('success', "Berhasil menghapus {$deletedCount} item sesuai pencarian '{$searchTerm}'");

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Bulk delete error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return redirect()->back()
                ->with('error', 'Gagal menghapus item: ' . $e->getMessage());
        }
    }

    public function destroyCart($id, $item, $id_student)
    {
        // Authorization
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        // Cari student
        $student = Student::with('user')->findOrFail($id_student);

        // Cari item cart
        $cartItem = Cart::where('id_cart', $item)
            ->where('id_student', $student->id_student)
            ->firstOrFail();

        // Cari payment aktif student (status pending)
        $payment = Payment::where('id_student', $student->id_student)
            ->where('status', 'pending')
            ->first();

        if ($payment) {
            // Kurangi total sesuai harga item
            $payment->amount -= $cartItem->item->price;
            if ($payment->amount < 0) {
                $payment->amount = 0; // jaga-jaga biar ga minus
            }
            $payment->save();
        }
        $cartItem->delete();

        return redirect()->route('admin.cart.show', ['id' => auth()->user()->admin->id_admin])
            ->with('success', 'Item berhasil dihapus dari cart');
    }
    // AdminController.php
    public function showAdmin($id)
    {
        // Authorization check
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        $admin = Admin::with('user')->where('id_admin', $id)->where('id_user', auth()->id())->firstOrFail();
        $admins = Admin::paginate(10);

        return view('admin.admin', compact('admin', 'admins'));
    }

    public function destroyAdmin($id, $id_admin)
    {
        // Authorization check
        if (auth()->user()->admin->id_admin != $id) {
            abort(403, 'Unauthorized access');
        }
        
        // Prevent self-deletion
        if ($id == $id_admin) {
            return redirect()->route('admin.admin.show', ['id' => auth()->user()->admin->id_admin])
                ->with('error', 'You cannot delete yourself');
        }

        $admin = Admin::findOrFail($id_admin);
        $admin->delete();

        return redirect()->route('admin.admin.show', ['id' => auth()->user()->admin->id_admin])
            ->with('success', 'Admin deleted successfully');
    }
}