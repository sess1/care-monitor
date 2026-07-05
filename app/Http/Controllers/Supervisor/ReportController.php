<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = BehaviourRecord::query();
        
        // Apply filters
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        
        if ($request->teacher_id) {
            $query->where('teacherID', $request->teacher_id);
        }
        
        if ($request->student_id) {
            $query->where('studentID', $request->student_id);
        }
        
        $records = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get data for filters
        $teachers = Teacher::all();
        $students = Student::all();
        
        return view('supervisor.all_reports', compact('records', 'teachers', 'students'));
    }
    
    public function exportPdf(Request $request)
    {
        $query = BehaviourRecord::query();
        
        if ($request->status && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        
        if ($request->teacher_id) {
            $query->where('teacherID', $request->teacher_id);
        }
        
        if ($request->student_id) {
            $query->where('studentID', $request->student_id);
        }
        
        $records = $query->orderBy('created_at', 'desc')->get();
        
        $pdf = Pdf::loadView('supervisor.reports_pdf', compact('records'));
        return $pdf->download('all_behaviour_reports.pdf');
    }
}