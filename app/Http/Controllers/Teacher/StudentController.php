<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::where('teacherID', session('user_id'))->get();
        $teachers = Teacher::all();
        return view('teacher.students', compact('students', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'required|integer|min:1|max:18',
            'dateOfBirth' => 'nullable|date',
            'specialNeedType' => 'required|string',
            'severityLevel' => 'required|string',
            'teacherID' => 'required|string',
            'parentName' => 'nullable|string',
            'parentPhone' => 'nullable|string',
        ]);

        // Generate Student ID
        $lastStudent = Student::orderBy('id', 'desc')->first();
        $lastId = $lastStudent ? intval(substr($lastStudent->studentID, 1)) : 0;
        $newId = str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        $studentID = 'S' . $newId;

        Student::create([
            'studentID' => $studentID,
            'name' => $request->name,
            'age' => $request->age,
            'dateOfBirth' => $request->dateOfBirth,
            'specialNeedType' => $request->specialNeedType,
            'severityLevel' => $request->severityLevel,
            'teacherID' => $request->teacherID,
            'parentName' => $request->parentName,
            'parentPhone' => $request->parentPhone,
            'enrollmentDate' => now(),
        ]);

        return redirect('/teacher/students')->with('success', 'Student added successfully! Student ID: ' . $studentID);
    }

    public function update(Request $request, $studentID)
    {
        $student = Student::where('studentID', $studentID)->firstOrFail();
        
        $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'required|integer|min:1|max:18',
            'dateOfBirth' => 'nullable|date',
            'specialNeedType' => 'required|string',
            'severityLevel' => 'required|string',
            'teacherID' => 'required|string',
            'parentName' => 'nullable|string',
            'parentPhone' => 'nullable|string',
        ]);

        $student->update([
            'name' => $request->name,
            'age' => $request->age,
            'dateOfBirth' => $request->dateOfBirth,
            'specialNeedType' => $request->specialNeedType,
            'severityLevel' => $request->severityLevel,
            'teacherID' => $request->teacherID,
            'parentName' => $request->parentName,
            'parentPhone' => $request->parentPhone,
        ]);

        return redirect('/teacher/students')->with('success', 'Student updated successfully!');
    }

    public function destroy($studentID)
    {
        $student = Student::where('studentID', $studentID)->firstOrFail();
        $student->delete();
        
        return redirect('/teacher/students')->with('success', 'Student deleted successfully!');
    }

    public function exportPdf()
    {
        $students = Student::all();
        $pdf = Pdf::loadView('teacher.students_pdf', compact('students'));
        return $pdf->download('students_list.pdf');
    }

    public function destroyMultiple(Request $request)
    {
        $studentIDs = $request->input('student_ids');
        
        // If it's a string with commas, explode it
        if (is_string($studentIDs) && str_contains($studentIDs, ',')) {
            $studentIDs = explode(',', $studentIDs);
        }
        
        // If it's still a string, make it an array with one element
        if (is_string($studentIDs)) {
            $studentIDs = [$studentIDs];
        }
        
        if (is_array($studentIDs) && count($studentIDs) > 0) {
            Student::whereIn('studentID', $studentIDs)->delete();
            return redirect('/teacher/students')->with('success', count($studentIDs) . ' student(s) deleted successfully!');
        }
        
        return redirect('/teacher/students')->with('error', 'No students selected for deletion.');
    }
}