<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\BehaviourRecord;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function view()
    {
        $parentID = Session::get('user_id');
        $student = Student::where('parentID', $parentID)->first();  
        
        if (!$student) {
            return redirect()->back()->with('error', 'No child found.');
        }
        
        $records = BehaviourRecord::where('studentID', $student->studentID)
            ->where('status', 'APPROVED')
            ->orderBy('date', 'desc')
            ->get();

        // ===== GET THE LATEST REPORT FOR TEACHER NOTES =====
        $latestReport = Report::where('studentID', $student->studentID)
            ->orderBy('generatedDate', 'desc')
            ->first();

        $teacher_notes = $latestReport ? $latestReport->content : null;
        
        return view('parent.view_report', compact('student', 'records', 'teacher_notes'));  
    }

    public function generatePdf(Request $request)
    {
        $parentID = Session::get('user_id');
        $student = Student::where('parentID', $parentID)->first();  
        
        $records = BehaviourRecord::where('studentID', $student->studentID)
            ->where('status', 'APPROVED')
            ->orderBy('date', 'desc')
            ->get();

        // ===== GET THE LATEST REPORT FOR TEACHER NOTES =====
        $latestReport = Report::where('studentID', $student->studentID)
            ->orderBy('generatedDate', 'desc')
            ->first();

        $parentName = Session::get('user_name');
        $teacher_notes = $latestReport ? $latestReport->content : null;
        $teacher_name = $latestReport ? $latestReport->generatedBy : 'N/A';
        
        $pdf = Pdf::loadView('parent.report_pdf', compact(
            'student', 
            'records', 
            'parentName',
            'teacher_notes',
            'teacher_name'
        ));  

        return $pdf->download('behaviour_report_' . $student->name . '.pdf');
    }
}