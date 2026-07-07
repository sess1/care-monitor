<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\BehaviourRecord;
use App\Models\SpecialNeedType;
use App\Models\BehaviourOption;
use App\Models\Supervisor;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BehaviourController extends Controller
{
    public function create()
    {
        $students = Student::where('teacherID', session('user_id'))->get();
        return view('teacher.record_behaviour', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'studentID' => 'required|string',
            'date' => 'required|date',
            'behaviourType' => 'required|string',
            'severity' => 'required|string',
            'description' => 'nullable|string',
            'isUnusual' => 'nullable|boolean',
        ]);

        BehaviourRecord::create([
            'studentID' => $request->studentID,
            'teacherID' => Session::get('user_id'),
            'behaviourType' => $request->behaviourType,
            'severity' => $request->severity,
            'description' => $request->description,
            'date' => $request->date,
            'isUnusual' => $request->has('isUnusual') ? 1 : 0,
            'status' => 'PENDING',
        ]);

        // Get student info for notification
        $student = Student::where('studentID', $request->studentID)->first();

        // Notify all supervisors about new PENDING behaviour
        $supervisors = Supervisor::all();
        
        foreach ($supervisors as $supervisor) {
            Notification::create([
                'teacher_id' => null,  
                'supervisor_id' => $supervisor->supervisorID, 
                'student_id' => $request->studentID,
                'student_name' => $student->name ?? $request->studentID,
                'message' => 'New behaviour recorded - pending approval',
                'changes' => "Student: " . ($student->name ?? $request->studentID) . "\nBehaviour: {$request->behaviourType}\nSeverity: {$request->severity}\nDate: {$request->date}",
                'type' => Notification::TYPE_PENDING_APPROVAL,
                'color' => Notification::COLOR_INFO,
                'is_read' => false,
                'created_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Behaviour recorded successfully! Status: PENDING');
    }

    public function getBehaviourOptions($studentID)
    {
        $student = Student::where('studentID', $studentID)->first();
        
        if (!$student) {
            return response()->json([]);
        }
        
        // Get the special need type of the student
        $specialNeedName = $student->specialNeedType;
        
        // Find the special_need_type_id
        $specialNeedType = SpecialNeedType::where('name', $specialNeedName)->first();
        
        // If no special need type found, try case-insensitive search
        if (!$specialNeedType && $specialNeedName) {
            $specialNeedType = SpecialNeedType::whereRaw('LOWER(name) = ?', [strtolower($specialNeedName)])->first();
        }
        
        // Get 'All' special need type
        $allType = SpecialNeedType::where('name', 'All')->first();
        
        // If "All" doesn't exist, create it
        if (!$allType) {
            $allType = SpecialNeedType::create([
                'name' => 'All',
                'isActive' => true,
            ]);
        }
        
        // Get behaviour options that apply to this student's special need OR 'All'
        $options = BehaviourOption::where('isActive', true)
            ->where(function($query) use ($specialNeedType, $allType) {
                if ($specialNeedType) {
                    $query->where('special_need_type_id', $specialNeedType->id);
                }
                if ($allType) {
                    $query->orWhere('special_need_type_id', $allType->id);
                }
                // Also include behaviours with null special_need_type_id (for backward compatibility)
                $query->orWhereNull('special_need_type_id');
            })
            ->get();
        
        // If still no options, get all active behaviours as fallback
        if ($options->isEmpty()) {
            $options = BehaviourOption::where('isActive', true)->get();
        }
        
        return response()->json($options);
    }
}