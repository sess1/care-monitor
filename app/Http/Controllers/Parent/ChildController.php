<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Notification;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ChildController extends Controller
{
    public function index()
    {
        $parentID = Session::get('user_id');
        $child = Student::where('parentID', $parentID)->first();
        
        if (!$child) {
            return redirect()->back()->with('error', 'No child found.');
        }
        
        return view('parent.manage_child', compact('child'));
    }
    
    public function update(Request $request)
    {
        $parentID = Session::get('user_id');
        $child = Student::where('parentID', $parentID)->first();
        
        if (!$child) {
            return redirect()->back()->with('error', 'No child found.');
        }
        
        $request->validate([
            'child_name' => 'required|string|max:100',
            'child_age' => 'required|integer|min:1|max:18',
            'child_dob' => 'nullable|date',
            'parent_name' => 'nullable|string|max:100',
            'parent_phone' => 'nullable|string|max:15',
            'parent_email' => 'nullable|email|max:100',
        ]);
        
        // Track changes for notification
        $changes = [];
        
        if ($request->child_name != $child->name) {
            $changes[] = "Child Name: '{$child->name}' → '{$request->child_name}'";
            $child->name = $request->child_name;
        }
        
        if ($request->child_age != $child->age) {
            $changes[] = "Age: {$child->age} → {$request->child_age}";
            $child->age = $request->child_age;
        }
        
        if ($request->child_dob != $child->dateOfBirth) {
            $oldDob = $child->dateOfBirth ?? 'Not set';
            $newDob = $request->child_dob ?? 'Not set';
            $changes[] = "Date of Birth: {$oldDob} → {$newDob}";
            $child->dateOfBirth = $request->child_dob;
        }
        
        if ($request->parent_name != $child->parentName) {
            $oldName = $child->parentName ?? 'Not set';
            $newName = $request->parent_name ?? 'Not set';
            $changes[] = "Parent Name: {$oldName} → {$newName}";
            $child->parentName = $request->parent_name;
        }
        
        if ($request->parent_phone != $child->parentPhone) {
            $oldPhone = $child->parentPhone ?? 'Not set';
            $newPhone = $request->parent_phone ?? 'Not set';
            $changes[] = "Parent Phone: {$oldPhone} → {$newPhone}";
            $child->parentPhone = $request->parent_phone;
        }
        
        if ($request->parent_email != $child->parentEmail) {
            $oldEmail = $child->parentEmail ?? 'Not set';
            $newEmail = $request->parent_email ?? 'Not set';
            $changes[] = "Parent Email: {$oldEmail} → {$newEmail}";
            $child->parentEmail = $request->parent_email;
        }
        
        // Save changes if any
        if (!empty($changes)) {
            $child->save();
            
            // Get the teacher assigned to this student
            $teacher = Teacher::where('teacherID', $child->teacherID)->first();
            
            if ($teacher) {
                Notification::create([
                    'teacher_id' => $teacher->teacherID,
                    'student_id' => $child->studentID,
                    'student_name' => $child->name,
                    'message' => 'Parent updated child information',
                    'changes' => implode("\n", $changes),
                    'type' => Notification::TYPE_PARENT_UPDATE,
                    'color' => Notification::COLOR_WARNING,
                    'is_read' => false,
                    'created_at' => now(),
                ]);
            }
            
            return redirect()->back()->with('success', 'Information updated successfully! Teacher has been notified.');
        }
        
        return redirect()->back()->with('info', 'No changes were made.');
    }
}