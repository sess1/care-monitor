<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use App\Models\Student;
use App\Models\Report;
use App\Models\Notification;
use App\Models\Parents;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function create()
    {
        $teacherID = Session::get('user_id');
        $students = Student::where('teacherID', $teacherID)->get();
        return view('teacher.generate_report', compact('students'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'studentID' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'teacher_notes' => 'nullable|string',
        ]);

        $student = Student::where('studentID', $request->studentID)->first();
        $records = BehaviourRecord::where('studentID', $request->studentID)
            ->where('status', 'APPROVED')
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->orderBy('date', 'asc')
            ->get();

        $summary = $this->calculateSummary($records);

        return response()->json([
            'records' => $records,
            'summary' => $summary,
        ]);
    }

    public function saveReport(Request $request)
    {
        $student = Student::where('studentID', $request->studentID)->first();
        $teacherID = Session::get('user_id');

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student not found']);
        }

        $records = BehaviourRecord::where('studentID', $request->studentID)
            ->where('status', 'APPROVED')
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->orderBy('date', 'asc')
            ->get();

        if ($records->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No approved records found for this date range']);
        }

        $existingReport = Report::where('studentID', $request->studentID)
            ->where('startDate', $request->start_date)
            ->where('endDate', $request->end_date)
            ->first();

        if ($existingReport) {
            $existingReport->content = $request->teacher_notes ?? 'No additional notes provided.';
            $existingReport->generatedDate = now();
            $existingReport->updated_at = now();
            $existingReport->save();
            $message = 'Behaviour report has been updated with new notes.';
        } else {
            Report::create([
                'studentID' => $request->studentID,
                'generatedBy' => $teacherID,
                'startDate' => $request->start_date,
                'endDate' => $request->end_date,
                'generatedDate' => now(),
                'status' => 'APPROVED',
                'content' => $request->teacher_notes ?? 'No additional notes provided.',
                'pdfFile' => 'reports/behaviour_report_' . ($student->name ?? 'unknown') . '.pdf',
            ]);
            $message = 'Behaviour report has been generated successfully.';
        }

        $teacher = Teacher::where('teacherID', $teacherID)->first();
        
        if ($teacher) {
            Notification::create([
                'teacher_id' => $teacher->teacherID, 
                'student_id' => $request->studentID,
                'student_name' => $student->name ?? 'Unknown',
                'message' => $message,
                'changes' => "Student: " . ($student->name ?? 'Unknown') . 
                            "\nReport Period: {$request->start_date} to {$request->end_date}" .
                            "\nTotal Records: " . $records->count() .
                            "\nNotes: " . ($request->teacher_notes ?? 'No additional notes'),
                'type' => Notification::TYPE_REPORT_READY,
                'color' => Notification::COLOR_SUCCESS,
                'is_read' => false,
                'created_at' => now(),
            ]);
        }

        $parent = Parents::where('parentID', $student->parentID)->first();
        if ($parent) {
            // If you have a parent notification table or separate column
            // For now, we'll skip notifying parent directly to avoid errors
            // Or you can add a 'parent_id' column to notifications table
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function export(Request $request)
    {
        $student = Student::where('studentID', $request->studentID)->first();
        $records = BehaviourRecord::where('studentID', $request->studentID)
            ->where('status', 'APPROVED')
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->orderBy('date', 'asc')
            ->get();

        $summary = $this->calculateSummary($records);
        $teacherName = Session::get('user_name');

        $data = [
            'student' => $student,
            'records' => $records,
            'summary' => $summary,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'teacher_notes' => $request->teacher_notes ?? '',
            'teacher_name' => $teacherName,
            'teacher_email' => Session::get('user_email') ?? 'teacher@caremonitor.edu.my',
            'generated_date' => now()->format('d/m/Y H:i:s'),
        ];

        $pdf = Pdf::loadView('teacher.report_pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('behaviour_report_' . $student->name . '.pdf');
    }

    private function calculateSummary($records)
    {
        $total = $records->count();
        $severityCounts = ['High' => 0, 'Medium' => 0, 'Low' => 0];
        $behaviourCounts = [];

        foreach ($records as $record) {
            if (isset($severityCounts[$record->severity])) {
                $severityCounts[$record->severity]++;
            }

            $key = $record->behaviourType;
            $behaviourCounts[$key] = ($behaviourCounts[$key] ?? 0) + 1;
        }

        $mostCommon = '';
        $maxCount = 0;
        foreach ($behaviourCounts as $behaviour => $count) {
            if ($count > $maxCount) {
                $maxCount = $count;
                $mostCommon = $behaviour;
            }
        }

        return [
            'total' => $total,
            'high' => $severityCounts['High'],
            'medium' => $severityCounts['Medium'],
            'low' => $severityCounts['Low'],
            'mostCommon' => $mostCommon,
            'behaviourCounts' => $behaviourCounts,
        ];
    }
}