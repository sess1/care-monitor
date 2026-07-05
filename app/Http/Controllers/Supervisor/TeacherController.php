<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('supervisor.teachers', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:100',
            'email' => 'required|email|unique:teachers,email',
            'phoneNumber' => 'required|string',
            'department' => 'required|string',
        ]);

        // Generate Teacher ID
        $lastTeacher = Teacher::orderBy('id', 'desc')->first();
        $lastId = $lastTeacher ? intval(substr($lastTeacher->teacherID, 1)) : 0;
        $newId = str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        $teacherID = 'T' . $newId;

        Teacher::create([
            'teacherID' => $teacherID,
            'username' => $request->email,
            'password' => Hash::make('password123'),
            'fullName' => $request->fullName,
            'email' => $request->email,
            'phoneNumber' => $request->phoneNumber,
            'department' => $request->department,
        ]);

        return redirect()->back()->with('success', 'Teacher added successfully! Teacher ID: ' . $teacherID);
    }

    public function update(Request $request, $teacherID)
    {
        $teacher = Teacher::where('teacherID', $teacherID)->firstOrFail();
        
        $request->validate([
            'fullName' => 'required|string|max:100',
            'email' => 'required|email',
            'phoneNumber' => 'required|string',
            'department' => 'required|string',
        ]);

        $teacher->update([
            'fullName' => $request->fullName,
            'email' => $request->email,
            'phoneNumber' => $request->phoneNumber,
            'department' => $request->department,
        ]);

        return redirect()->back()->with('success', 'Teacher updated successfully!');
    }

    public function destroy($teacherID)
    {
        $teacher = Teacher::where('teacherID', $teacherID)->firstOrFail();
        $teacher->delete();
        
        return redirect()->back()->with('success', 'Teacher deleted successfully!');
    }

    public function destroyMultiple(Request $request)
    {
        $teacherIDs = explode(',', $request->teacher_ids);
        Teacher::whereIn('teacherID', $teacherIDs)->delete();
        
        return redirect()->back()->with('success', count($teacherIDs) . ' teacher(s) deleted successfully!');
    }

    public function exportPdf()
    {
        $teachers = Teacher::all();
        $pdf = Pdf::loadView('supervisor.teachers_pdf', compact('teachers'));
        return $pdf->download('teachers_list.pdf');
    }
}