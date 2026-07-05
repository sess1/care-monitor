<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\BehaviourRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Notification;

class ApproveController extends Controller
{
    public function approve(Request $request)
    {
        $recordIDs = explode(',', $request->record_ids);
        $approvedCount = 0;

        foreach ($recordIDs as $id) {
            $record = BehaviourRecord::find($id);
            if ($record && $record->status == 'PENDING') {
                $record->status = 'APPROVED';
                $record->approvedBy = Session::get('user_id');
                $record->save();
                $approvedCount++;

                $teacher = Teacher::where('teacherID', $record->teacherID)->first();
                $student = Student::where('studentID', $record->studentID)->first();

                if ($teacher) {
                    Notification::create([
                        'teacher_id' => $teacher->teacherID,
                        'student_id' => $record->studentID,
                        'student_name' => $student->name ?? $record->studentID,
                        'message' => 'Behaviour record approved',
                        'changes' => "Behaviour: {$record->behaviourType}\nSeverity: {$record->severity}\nDate: {$record->date}",
                        'type' => Notification::TYPE_APPROVED,
                        'color' => Notification::COLOR_SUCCESS,
                        'is_read' => false,
                        'created_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', $approvedCount . ' record(s) approved successfully!');
    }

    public function reject(Request $request)
    {
        $recordIDs = explode(',', $request->record_ids);
        $rejectedCount = 0;

        foreach ($recordIDs as $id) {
            $record = BehaviourRecord::find($id);
            if ($record && $record->status == 'PENDING') {
                $record->status = 'REJECTED';
                $record->approvedBy = Session::get('user_id');
                $record->save();
                $rejectedCount++;

                $teacher = Teacher::where('teacherID', $record->teacherID)->first();
                $student = Student::where('studentID', $record->studentID)->first();

                if ($teacher) {
                    Notification::create([
                        'teacher_id' => $teacher->teacherID,
                        'student_id' => $record->studentID,
                        'student_name' => $student->name ?? $record->studentID,
                        'message' => 'Behaviour record rejected',
                        'changes' => "Behaviour: {$record->behaviourType}\nSeverity: {$record->severity}\nDate: {$record->date}",
                        'type' => Notification::TYPE_REJECTED,
                        'color' => Notification::COLOR_DANGER,
                        'is_read' => false,
                        'created_at' => now(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', $rejectedCount . ' record(s) rejected successfully!');
    }
}