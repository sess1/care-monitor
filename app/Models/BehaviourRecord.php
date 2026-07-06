<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviourRecord extends Model
{
    protected $table = 'behaviour_records';

    protected $fillable = [
        'studentID',
        'teacherID',
        'behaviourType',
        'severity',
        'description',
        'date',
        'time',
        'isUnusual',
        'status',
        'approvedBy',
    ];

    protected $casts = [
        'isUnusual' => 'boolean',
        'date' => 'date',
    ];

    // =============================================
    // ADD THESE RELATIONSHIPS
    // =============================================

    /**
     * A behaviour record belongs to a student
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }

    /**
     * A behaviour record belongs to a teacher (who recorded it)
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacherID', 'teacherID');
    }

    /**
     * A behaviour record belongs to a supervisor (who approved it)
     */
    public function approver()
    {
        return $this->belongsTo(Supervisor::class, 'approvedBy', 'supervisorID');
    }
}