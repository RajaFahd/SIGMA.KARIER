<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Company;
use App\Models\Admin;
use GuzzleHttp\Client;
use App\Jobs\SendEmailJob;
use App\Services\GmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function showSignIn()
    {
        return view('log.signin');
    }
    public function showSignUpPrivate()
    {
        return view('log.signup.private');
    }
    public function showSignUp()
    {
        return view('log.signup');
    }
    public function signOut(Request $request)
    {
        Auth::logout(); // Logout user dari sesi
        $request->session()->invalidate(); // Menghapus semua data session
        $request->session()->regenerateToken(); // Regenerasi CSRF token

        return redirect()->route('index')->with('success', 'Berhasil signout!');
    }

    public function createSignIn(Request $request)
    {
        // Jika user sudah login, jangan coba Auth::attempt() lagi
        if (Auth::check()) {
            $user = Auth::user();
        
            return $this->redirectByRole($user);
        }
    
        $credentials = $request->only('email', 'password');
    
        // Validasi input
        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        // Cek kredensial
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
        
            if (!$user->is_active) {
                Auth::logout();
                return redirect('/signin')->with('error', 'Akun tidak aktif.');
            }
        
            return $this->redirectByRole($user);
        }
    
        return redirect('/signin')->with('error', 'Email atau password salah.');
    }
    
    /**
     * Redirect sesuai role user
     */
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

    public function createSignUpPrivate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }

        // Buat user
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
            'created_at' => now(),
        ]);

        // Buat admin
        Admin::create([
            'id_user' => $user->id_user, // Pastikan sesuai nama kolom PK di tabel users
            'full_name' => $request->full_name,
        ]);

        return redirect('/signin')->with('success', 'User created successfully. Please sign in.');
    }
    public function createSignUp(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:users,email', // Validasi utama
                function ($attribute, $value, $fail) {
                    // Validasi case-insensitive
                    $existing = User::where('email', strtolower($value))->first();
                    if ($existing) {
                        $fail('Email sudah terdaftar');
                    }
                }
            ],
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:student,mentor,company',
        ], [
            'email.unique' => 'Email sudah terdaftar',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                   ->withErrors($validator)
                   ->withInput($request->except('password', 'password_confirmation'));
        }
    
        $user = User::create([
            'email' => strtolower($request->email), // Simpan email lowercase
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
            'created_at' => now(),
        ]);
        return redirect('/signin')->with('success', 'User created successfully. Please sign in.');
        // return $this->sendResponse($user, 'User created successfully.', 201);
    }
    public function showForgotPasswordForm()
    {
        return view('log.forgot');
    }
    // Kirim email reset password
    public function sendResetLinkEmail(Request $request, GmailService $gmail)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->firstOrFail();

        // buat token reset password
        $token = Password::createToken($user);

        // generate URL reset password sesuai route
        $resetUrl = route('password.reset', [
            'token' => $token,
            'email' => $request->email
        ]);

        // isi email
        $subject = "Reset Password - SIGMA Karier";
        $bodyHtml = "
            <h2>Halo {$user->name} 👋</h2>
            <p>Kami menerima permintaan untuk reset password akunmu.</p>
            <p>Klik tombol di bawah ini untuk melanjutkan:</p>
            <p>
                <a href='{$resetUrl}' 
                   style='display:inline-block;background:#4CAF50;color:#fff;
                          padding:10px 20px;text-decoration:none;border-radius:5px;'>
                    Reset Password
                </a>
            </p>
            <br>
            <p>Jika kamu tidak meminta reset password, abaikan email ini.</p>
            <p>Terima kasih,<br><b>Tim SIGMA Karier</b></p>
        ";

        // kirim email via Gmail API
        $gmail->sendMail($request->email, $subject, $bodyHtml);

        return redirect()->route('login')
            ->with('success', 'Link reset password berhasil dikirim ke email kamu');
    }


    // Form Reset Password
    public function showResetPasswordForm($token)
    {
        return view('log.reset', ['token' => $token]);
    }

    // Proses Update Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}