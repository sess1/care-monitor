<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Supervisor;
use App\Models\Parents;
use App\Models\Student;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'id' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:teacher,supervisor,parent',
        ]);

        $user = null;
        $userType = $request->role;

        if ($request->role === 'teacher') {
            $user = Teacher::where('teacherID', $request->id)->first();
        } elseif ($request->role === 'supervisor') {
            $user = Supervisor::where('supervisorID', $request->id)->first();
        } elseif ($request->role === 'parent') {
            $user = Parents::where('parentID', $request->id)->first();
            
            // ===== FIXED: Check if student exists using parentID =====
            if ($user) {
                // Check if any student has this parentID
                $child = Student::where('parentID', $request->id)->first();
                
                if (!$child) {
                    return back()->withErrors([
                        'id' => 'No child assigned to your account. Please contact your teacher.',
                    ]);
                }
            }
        }

        if ($user && password_verify($request->password, $user->password)) {
            // Store user info in session
            Session::put('user_id', $request->id);
            Session::put('user_type', $userType);
            Session::put('user_name', $user->fullName);

            // Redirect based on role
            if ($request->role === 'teacher') {
                return redirect('/teacher/dashboard');
            } elseif ($request->role === 'supervisor') {
                return redirect('/supervisor/dashboard');
            } else {
                return redirect('/parent/dashboard');
            }
        }

        return back()->withErrors([
            'id' => 'The provided ID or password is incorrect.',
        ]);
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}