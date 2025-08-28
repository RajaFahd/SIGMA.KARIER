<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use App\Models\Mentorship;
use App\Models\Honor;
use App\Models\User;
use App\Models\Calendar;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class MentorController extends Controller
{
    public function showHome($id)
    {
        // Cek apakah pengguna saat ini memiliki izin untuk melihat profil ini
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        return view('mentor.home', compact('mentor'));
    }
    public function showMentorship(Request $request, $id)
    {
        // Cek apakah pengguna saat ini memiliki izin untuk melihat profil ini
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();

        $mentorships = $mentor->mentorship()
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->get();
        return view('mentor.mentorship', compact('mentor', 'mentorships'));
    }
    /**
     * Menampilkan form untuk membuat mentorship baru
     */
    public function createMentorship($id)
    {
        // Pastikan mentor yang login hanya bisa akses miliknya
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();

        return view('mentor.mentorship.create', compact('mentor'));
    }

    /**
     * Menyimpan mentorship baru
     */
    public function storeMentorship(Request $request, $id)
    {
        // Pastikan mentor yang login hanya bisa akses miliknya
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        
        // Validasi
        $validator = Validator::make($request->all(), [
            'topic' => 'required|string|max:255',
            'date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Buat mentorship
        $mentorship = Mentorship::create([
            'topic' => $request->topic,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price' => $request->price,
            'status' => 'pending', // Default status
        ]);
        // Update title dengan kode yang benar setelah dapat ID
        $mentorship->topic = 'MNT#' . $mentorship->id_mentorship . '-' . $request->topic;
        $mentorship->save();
        // Attach ke mentor
        $mentor->mentorship()->attach($mentorship->id_mentorship);

        return redirect()->route('mentors.showMentorship', ['id' => $mentor->id_mentor])
               ->with('success', 'Mentorship berhasil dibuat!');
    }

    /**
     * Menampilkan form edit mentorship
     */
    public function editMentorship($id, $id_mentorship)
    {
        // Pastikan mentor yang login hanya bisa akses miliknya
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        $mentorship = Mentorship::findOrFail($id_mentorship);

        return view('mentor.mentorship.update', compact('mentor', 'mentorship'));
    }

    /**
     * Update data mentorship
     */
    public function updateMentorship(Request $request, $id, $id_mentorship)
    {
        // Pastikan mentor yang login hanya bisa akses miliknya
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        $mentorship = Mentorship::findOrFail($id_mentorship);
        
        // Validasi
        $validator = Validator::make($request->all(), [
            'topic' => 'required|string|max:255',
            'date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $formattedTopic = 'MNT#' . $mentorship->id_mentorship . '-' . $request->topic;
        // Update mentorship
        $mentorship->update([
            'topic' => $formattedTopic,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'price' => $request->price,
            'status' => 'pending',

        ]);

        return redirect()->route('mentors.showMentorship', ['id' => $mentor->id_mentor])
               ->with('success', 'Mentorship berhasil diperbarui!');
    }

    /**
     * Hapus mentorship
     */
    public function destroyMentorship($id, $id_mentorship)
    {
        // Pastikan mentor yang login hanya bisa akses miliknya
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        $mentorship = Mentorship::findOrFail($id_mentorship);
        // Pastikan mentorship ini milik mentor yang bersangkutan
        if (!$mentor->mentorship()->where('mentorships.id_mentorship', $id_mentorship)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Mentorship not found'
            ], 404);
        }
        // Detach dulu dari pivot table
        $mentor->mentorship()->detach($id_mentorship);
        
        // Hapus mentorship
        $mentorship->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mentorship berhasil dihapus'
        ]);
    }
    public function showDetailMentorship($id, $id_mentorship)
    {
        // Verify the authenticated admin matches the requested profile
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        $mentorship = Mentorship::with(['mentor', 'student'])->findOrFail($id_mentorship);
        return view('mentor.mentorship.detail', compact('mentorship', 'mentor'));
    }
    public function showClass($id)
    {
        // Cek apakah pengguna saat ini memiliki izin untuk melihat profil ini
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        $classes = ClassModel::paginate(9);
        return view('mentor.class', compact('mentor', 'classes'));
    }
    public function showHonor($id)
    {
        // Cek apakah pengguna saat ini memiliki izin untuk melihat profil ini
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        $honors = Honor::with('mentor')
            ->where('id_mentor', $mentor->id_mentor)
            ->orderBy('date_awarded', 'desc')
            ->get();

        return view('mentor.honor', compact('mentor', 'honors'));
    }
    public function showProfile($id)
    {
        // Cek apakah pengguna saat ini memiliki izin untuk melihat profil ini
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        return view('mentor.profile', compact('mentor'));
    }
    public function createMentorProfile($id)
    {
        $mentor = Mentor::where('id_user', $id)->first() ?? null;

        if ($mentor) {
            // Jika sudah ada data student, langsung redirect ke profile
            return redirect()->route('mentors.showHome', ['id' => $id]);
        }

        return view('mentor.profile.create', compact('id', 'mentor'));
    }
    public function storeMentorProfile(Request $request, $id_user)
    {
        $existing = Mentor::where('id_user', $id_user)->first();
        if ($existing) {
            return redirect()->route('mentors.showProfile', ['id' => $existing->id_mentor]);
        }

        $request->validate([
            'full_name' => 'required|string|max:100',
            'expertise' => 'required|string',
            'bio' => 'required|string',
            'phone' => 'required|string|max:20|regex:/^8[1-9][0-9]{6,11}$/',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imgPath = $request->hasFile('img')  ? $request->file('img')->store('profile_images', 'public') : null;

        $mentor = Mentor::create([
            'id_user' => $id_user,
            'full_name' => $request->full_name,
            'expertise' => $request->expertise,
            'bio' => $request->bio,
            'phone' => $request->phone,
            'no_certificate' => $request->no_certificate ?? 'N/A',
            'img' => $imgPath,
            'status' => 'pending',
        ]);

        // Logout the user
        Auth::logout();

        // Redirect to signin page with success message
        return redirect('/signin')
            ->with('success', 'Profile berhasil dibuat! Segera hubungi admin untuk aktifkan akun.');
    }
    public function editMentorProfile($id)
    {
        if (auth()->user()->mentor->id_mentor != $id) {
            abort(403, 'Unauthorized access');
        }
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();
        return view('mentor.profile.update', compact('mentor'));
    }

    public function updateMentorProfile(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'expertise' => 'required|string',
            'bio' => 'required|string',
            'phone' => 'required|string|max:20|regex:/^8[1-9][0-9]{6,11}$/',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $mentor = Mentor::with('user')->where('id_user', auth()->user()->id_user)->first();

        if ($request->hasFile('img')) {
            if ($mentor->img) {
                Storage::delete('public/profile_images/' . $mentor->img);
            }
            $imgPath = $request->hasFile('img')  ? $request->file('img')->store('profile_images', 'public') : null;
            $mentor->img = str_replace('public/profile_images/', '', $imgPath);
        }

        // Update data
        $mentor->full_name = $request->full_name;
        $mentor->expertise = $request->expertise;
        $mentor->bio = $request->bio;
        $mentor->phone = $request->phone;
        $mentor->save();

        return redirect()->route('mentors.showProfile', $id)->with('success', 'Profile updated successfully!');
    }
}