<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        // Load profile based on role
        switch ($user->role) {
            case 'admin':
                $profile = $user->admin;
                break;
            case 'student':
                $profile = $user->student;
                break;
            case 'mentor':
                $profile = $user->mentor;
                break;
            case 'company':
                $profile = $user->company;
                break;
            default:
                $profile = null;
        }

        return $this->sendResponse([
            'user' => $user,
            'profile' => $profile
        ], 'Profile retrieved successfully.');
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        // Update user data
        $userData = $request->only(['email', 'password']);
        if (!empty($userData['password'])) {
            $userData['password'] = Hash::make($userData['password']);
        }
        $user->update($userData);
        
        // Update profile data based on role
        switch ($user->role) {
            case 'admin':
                $user->admin->update($request->except(['email', 'password']));
                break;
            case 'student':
                $user->student->update($request->except(['email', 'password']));
                break;
            case 'mentor':
                $user->mentor->update($request->except(['email', 'password']));
                break;
            case 'company':
                $user->company->update($request->except(['email', 'password']));
                break;
        }

        return $this->sendResponse([], 'Profile updated successfully.');
    }
}