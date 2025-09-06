<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Models\Job_listing;
use App\Models\Job_application;
use App\Models\Student;
use App\Models\Connection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function showHome($id)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        return view('company.home', compact('company'));
    }
    public function showConnection(Request $request, $id)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }

        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        // Dapatkan parameter search dari request
        $search = $request->input('search');
        // Eager load students with their fields (skills and positions)
        $students = Student::with('field')->when($search, function ($query) use ($search) {
            return $query->where('full_name', 'like', '%'.$search.'%')
                         ->orWhere('university', 'like', '%'.$search.'%')
                         ->orWhere('address', 'like', '%'.$search.'%')
                         ->orWhereHas('field', function ($q) use ($search) {
                             $q->where('skill', 'like', '%'.$search.'%')
                               ->orWhere('position', 'like', '%'.$search.'%');
                         });
        })
        ->paginate(9);

        return view('company.connection', compact('company', 'students', 'search'));
    }
    public function showDetailConnection($id, $studentId)
    {
        // Verify company ownership
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }

        // Get company and student with relationships
        $company = Company::with('user')->findOrFail($id);
        $student = Student::with(['user', 'field'])
                    ->findOrFail($studentId);

        // Check if connection exists between company and student
        $connection = Connection::where('id_company', $id)
                      ->where('id_student', $studentId)
                      ->first();

        return view('company.connection.detail', compact('company', 'student', 'connection'));
    }
    public function showVacancy($id)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        $jobListings = Job_listing::where('id_company', $company->id_company)
                        ->orderBy('deadline', 'desc')
                        ->get();
        return view('company.vacancy', compact('company', 'jobListings'));
    }
    public function createVacancy($id)
    {
        // Pastikan company yang login adalah pemilik
        if (Auth::user()->company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }

        $company = Company::findOrFail($id);

        return view('company.vacancy.create', compact('company'));
    }

    public function storeVacancy(Request $request, $id)
    {
        if (Auth::user()->company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }
        $company = Company::findOrFail($id);


        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'desc' => 'required|string',
            'requirement' => 'required|string',
            'location' => 'required|string|max:100',
            'type_work' => 'required|in:remote,onsite,hybrid',
            'type_paid' => 'required|in:paid,unpaid',
            'quota' => 'nullable|integer|min:1',
            'deadline' => 'required|date',
        ]);

        Job_listing::create(array_merge($validated, [
            'id_company' => $company->id_company,
            'id_admin' => null,
            'status' => 'verified',
            'created_at' => now(),
        ]));

        return redirect()->route('companies.showVacancy', $id)
            ->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function editVacancy($id, $id_job)
    {
        if (Auth::user()->company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }
        $company = Company::findOrFail($id);
        $job = Job_listing::findOrFail($id_job);


        return view('company.vacancy.update', compact('company', 'job'));
    }

    public function updateVacancy(Request $request, $id, $id_job)
    {
        if (Auth::user()->company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }
        $company = Company::findOrFail($id);
        $job = Job_listing::findOrFail($id_job);


        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'desc' => 'required|string',
            'requirement' => 'required|string',
            'location' => 'required|string|max:100',
            'type_work' => 'required|in:remote,onsite,hybrid',
            'type_paid' => 'required|in:paid,unpaid',
            'quota' => 'nullable|integer|min:1',
            'deadline' => 'required|date',
        ]);

        $job->update($validated);

        return redirect()->route('companies.showVacancy', $id)
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroyVacancy($id, $id_job)
    {
        if (Auth::user()->company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }
        $company = Company::findOrFail($id);
        $job = Job_listing::findOrFail($id_job);


        $job->delete();

        return redirect()->route('companies.showVacancy', $id)
            ->with('success', 'Lowongan berhasil dihapus.');
    }
    public function showApplication($id)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        $jobListings = Job_listing::with(['job_application.student'])
                        ->where('id_company', $company->id_company)
                        ->orderBy('deadline', 'desc')
                        ->get();
        // $company = company::with('user')->where('id_user', auth()->user()->id_user)->first();
        return view('company.application', compact('company', 'jobListings'));
    }
    public function updateApplication(Request $request, $id, $id_application)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $application = Job_application::findOrFail($id_application);
        $application->status = $request->status;
        $application->save();

        // Ambil quota job_listing terkait
        $jobListing = $application->job_listing;
        $quota = $jobListing->quota;

        // Hitung jumlah yang sudah accepted
        $acceptedCount = $jobListing->job_application()
            ->where('status', 'accepted')
            ->count();

        // Kalau quota terpenuhi
        if ($acceptedCount >= $quota) {
            // Reject semua yang belum accepted
            $jobListing->job_application()
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        }

        return redirect()->back()->with('success', 'Application status updated!');
    }
    public function showProfile($id)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        $connectionCount = Connection::where('id_company', $company->id_company)->count();
        $vacancyCount = Job_listing::where('id_company', $company->id_company)->count();
        return view('company.profile', compact('company', 'connectionCount', 'vacancyCount'));
    }
    public function createCompanyProfile($id)
    {
        $company = Company::where('id_user', $id)->first() ?? null;

        if ($company) {
            // Jika sudah ada data student, langsung redirect ke profile
            return redirect()->route('companies.showHome', ['id' => $id]);
        }

        return view('company.profile.create', compact('id', 'company'));
    }
    public function storeCompanyProfile(Request $request, $id_user)
    {
        $existing = Company::where('id_user', $id_user)->first();
        if ($existing) {
            return redirect()->route('companies.showProfile', ['id' => $existing->id_company]);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'industry' => 'required|string|max:100',
            'desc' => 'required|string',
            'address' => 'required|string',
            'website' => 'required|string|max:150',
            'phone' => 'required|string|max:20|regex:/^8[1-9][0-9]{6,11}$/',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imgPath = $request->hasFile('img')  ? $request->file('img')->store('profile_images', 'public') : null;

        $company = Company::create([
            'id_user' => $id_user,
            'name' => $request->name,
            'industry' => $request->industry,
            'desc' => $request->desc,
            'address' => $request->address,
            'website' => $request->website,
            'phone' => $request->phone,
            'img' => $imgPath,
            'status' => 'pending',
        ]);

        // Logout the user
        Auth::logout();
        
        // Redirect to signin page with success message
        return redirect('/signin')
            ->with('success', 'Profile berhasil dibuat! Segera hubungi admin untuk aktifkan akun.');
    }
    public function editCompanyProfile($id)
    {
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        return view('company.profile.update', compact('company'));
    }

    public function updateCompanyProfile(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'industry' => 'required|string|max:100',
            'desc' => 'required|string',
            'address' => 'required|string',
            'website' => 'required|string|max:150',
            'phone' => 'required|string|max:20|regex:/^8[1-9][0-9]{6,11}$/',
            'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();

        if ($request->hasFile('img')) {
            if ($company->img) {
                Storage::delete('public/profile_images/' . $company->img);
            }
            $imgPath = $request->hasFile('img')  ? $request->file('img')->store('profile_images', 'public') : null;
            $company->img = str_replace('public/profile_images/', '', $imgPath);
        }

        // Update data
        $company->name = $request->name;
        $company->industry = $request->industry;
        $company->desc = $request->desc;
        $company->address = $request->address;
        $company->website = $request->website;
        $company->phone = $request->phone;
        $company->save();

        return redirect()->route('companies.showProfile', $id)->with('success', 'Profile updated successfully!');
    }
    public function showConnectionProfile(Request $request, $id)
    {
        // Verify the authenticated company matches the requested profile
        if (auth()->user()->company->id_company != $id) {
            abort(403, 'Unauthorized access');
        }
        $company = Company::with('user')->where('id_user', auth()->user()->id_user)->first();
        // Dapatkan parameter search dari request
        $search = $request->input('search');
        // Get all connections for this company with company data
        $connections = Connection::with(['student', 'student.field'])
            ->where('id_company', $id)
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student', function ($q) use ($search) {
                    $q->where('full_name', 'like', '%'.$search.'%')
                      ->orWhere('university', 'like', '%'.$search.'%')
                      ->orWhere('address', 'like', '%'.$search.'%')
                      ->orWhereHas('field', function ($q2) use ($search) {
                          $q2->where('skill', 'like', '%'.$search.'%')
                             ->orWhere('position', 'like', '%'.$search.'%');
                      });
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('company.profile.connection', [
            'connections' => $connections,
            'company' => Auth::user()->company
        ]);
    }
    public function acceptConnectionProfile($id, $connection)
    {
        // Validasi kepemilikan company
        $company = Auth::user()->company;
        if (!$company || $company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }

        // Temukan koneksi yang dimaksud
        $connection = Connection::where('id_connection', $connection)
                        ->where('id_company', $id)
                        ->firstOrFail();

        // Validasi status harus pending
        if ($connection->status != 'pending') {
            return back()->with('error', 'Hanya koneksi dengan status pending yang bisa diterima.');
        }

        // Update status
        $connection->update(['status' => 'connected']);

        return back()->with('success', 'Koneksi berhasil diterima.');
    }
    public function destroyConnectionProfile($id, $connection)
    {
        // Validasi kepemilikan company
        $company = Auth::user()->company;
        if (!$company || $company->id_company != $id) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $connection = Connection::where('id_connection', $connection)
                ->where('id_company', $id)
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
    public function createConnection(Request $request, $id, $studentId)
    {
        // Verify the authenticated company matches the requested profile
        if (Auth::user()->company->id_company != $id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }

        try {
            // Check if connection already exists
            $existing = Connection::where('id_company', $id)
                ->where('id_student', $studentId)
                ->exists();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Connection request already exists'
                ], 400);
            }

            // Create new connection
            Connection::create([
                'id_student' => $studentId,
                'id_company' => $id,
                'status' => 'pending',
                'requested_by' => 'company',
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