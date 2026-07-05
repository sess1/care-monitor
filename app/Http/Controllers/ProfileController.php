<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {

        $userType = Session::get('user_type');
        $userId = Session::get('user_id');
        
        // Get user based on type
        if ($userType == 'teacher') {
            $user = \App\Models\Teacher::where('teacherID', $userId)->first();
        } elseif ($userType == 'supervisor') {
            $user = \App\Models\Supervisor::where('supervisorID', $userId)->first();
        } elseif ($userType == 'parent') {
            $user = \App\Models\Parents::where('parentID', $userId)->first();
        } else {
            return redirect('/login')->withErrors('Session expired. Please login again.');
        }
        
        if (!$user) {
            return redirect('/login')->withErrors('User not found. Please login again.');
        }
        
        return view('profile', compact('user', 'userType'));
    }

    public function update(Request $request)
    {
        $userType = Session::get('user_type');
        $userId = Session::get('user_id');
        
        $request->validate([
            'fullName' => 'required|string|max:255',
            'email' => 'required|email',
            'phoneNumber' => 'nullable|string',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // ADD THIS
        ]);
        
        if ($userType == 'teacher') {
            $user = \App\Models\Teacher::where('teacherID', $userId)->first();
        } elseif ($userType == 'supervisor') {
            $user = \App\Models\Supervisor::where('supervisorID', $userId)->first();
        } else {
            $user = \App\Models\Parents::where('parentID', $userId)->first();
        }
        
        if ($user) {
            $user->fullName = $request->fullName;
            $user->email = $request->email;
            $user->phoneNumber = $request->phoneNumber;
            
            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                $filename = time() . '_' . $userId . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('profile_pictures', $filename, 'public');
                $user->profilePicture = '/storage/' . $path;
            }
            
            $user->save();
            
            // Update session
            Session::put('user_name', $request->fullName);
        }
        
        return redirect('/profile')->with('success', 'Profile updated successfully!');
    }
    
    public function changePassword(Request $request)
    {
        $userType = Session::get('user_type');
        $userId = Session::get('user_id');
        
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);
        
        if ($userType == 'teacher') {
            $user = \App\Models\Teacher::where('teacherID', $userId)->first();
        } elseif ($userType == 'supervisor') {
            $user = \App\Models\Supervisor::where('supervisorID', $userId)->first();
        } else {
            $user = \App\Models\Parents::where('parentID', $userId)->first();
        }
        
        if (!$user) {
            return redirect('/profile')->withErrors('User not found.');
        }
        
        if (Hash::check($request->current_password, $user->password)) {
            $user->password = Hash::make($request->new_password);
            $user->save();
            return redirect('/profile')->with('success', 'Password changed successfully!');
        }
        
        return redirect('/profile')->withErrors(['current_password' => 'Current password is incorrect.']);
    }
}