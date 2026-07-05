<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Parents;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        // Get students that have parentName and parentPhone filled, but no parentID yet
        $availableStudents = Student::whereNotNull('parentName')
            ->whereNotNull('parentPhone')
            ->whereNull('parentID')
            ->get();
        
        return view('auth.register', compact('availableStudents'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:parents,email',
            'address' => 'nullable|string',
            'password' => 'required|string|min:6|confirmed',
            'studentID' => 'required|exists:students,studentID',
        ]);

        // Get the selected student
        $student = Student::where('studentID', $request->studentID)->first();

        // Generate Parent ID
        $lastParent = Parents::orderBy('id', 'desc')->first();
        $lastId = $lastParent ? intval(substr($lastParent->parentID, 1)) : 0;
        $newId = str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        $parentID = 'P' . $newId;

        // Create Parent (use student's existing parentName and parentPhone from teacher)
        Parents::create([
            'parentID' => $parentID,
            'username' => $request->email,
            'password' => Hash::make($request->password),
            'fullName' => $student->parentName,
            'email' => $request->email,
            'phoneNumber' => $student->parentPhone,  // From teacher-filled student table
            'address' => $request->address,
        ]);

        // Link parent to student
        $student->update([
            'parentID' => $parentID,
        ]);

        return redirect('/register')->with([
            'success' => true,
            'parent_id' => $parentID,
            'student_name' => $student->name,
        ]);
    }
}