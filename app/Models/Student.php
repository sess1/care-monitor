<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'studentID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'studentID',
        'name',
        'age',
        'dateOfBirth',
        'specialNeedType',
        'severityLevel',
        'teacherID',
        'parentName',
        'parentPhone',
        'parentID',
        'enrollmentDate',
    ];

    // =============================================
    // ADD THESE RELATIONSHIPS
    // =============================================

    /**
     * A student belongs to a teacher
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacherID', 'teacherID');
    }

    /**
     * A student belongs to a parent
     */
    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parentID', 'parentID');
    }

    /**
     * A student has many behaviour records
     */
    public function behaviourRecords()
    {
        return $this->hasMany(BehaviourRecord::class, 'studentID', 'studentID');
    }

    /**
     * A student has many reports
     */
    public function reports()
    {
        return $this->hasMany(Report::class, 'studentID', 'studentID');
    }

    /**
     * A student has many notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'student_id', 'studentID');
    }
}