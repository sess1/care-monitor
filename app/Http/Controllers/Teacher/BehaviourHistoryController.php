<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BehaviourHistoryController extends Controller
{
    public function index(Request $request)
    {
        $teacherID = Session::get('user_id');
        
        $query = BehaviourRecord::where('teacherID', $teacherID);
        
        // Apply filters
        if ($request->student_id) {
            $query->where('studentID', $request->student_id);
        }
        
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        $records = $query->orderBy('date', 'desc')->paginate(10);
        
        // Get all students for dropdown filter
        $students = Student::where('teacherID', $teacherID)->get();
        
        return view('teacher.behaviour_history', compact('records', 'students'));
    }
}