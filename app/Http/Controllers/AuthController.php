<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:student,mentor,company',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        $input['is_active'] = true;
        $input['created_at'] = now();

        $user = User::create($input);

        // Create the specific profile based on role
        switch ($user->role) {
            case 'student':
                $student = Student::create([
                    'id_user' => $user->id_user,
                    'full_name' => $request->full_name,
                    // other student fields
                ]);
                break;
            case 'mentor':
                $mentor = Mentor::create([
                    'id_user' => $user->id_user,
                    'full_name' => $request->full_name,
                    // other mentor fields
                    'status' => 'pending',
                ]);
                break;
            case 'company':
                $company = Company::create([
                    'id_user' => $user->id_user,
                    'name' => $request->name,
                    // other company fields
                    'status' => 'pending',
                ]);
                break;
        }

        $token = $user->createToken('authToken')->plainTextToken;

        return $this->sendResponse([
            'user' => $user,
            'token' => $token
        ], 'User registered successfully.', 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 422);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $token = $user->createToken('authToken')->plainTextToken;

            return $this->sendResponse([
                'user' => $user,
                'token' => $token
            ], 'User logged in successfully.');
        } else {
            return $this->sendError('Unauthorized.', ['error' => 'Invalid credentials'], 401);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->sendResponse([], 'User logged out successfully.');
    }
}