<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';
    protected $primaryKey = 'teacherID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'teacherID',
        'username',
        'password',
        'fullName',
        'email',
        'phoneNumber',
        'department',
        'profilePicture',
        'createdAt',
    ];

    protected $hidden = [
        'password',
    ];

    // =============================================
    // ADD THESE RELATIONSHIPS
    // =============================================

    /**
     * A teacher can manage many students
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'teacherID', 'teacherID');
    }

    /**
     * A teacher can record many behaviour records
     */
    public function behaviourRecords()
    {
        return $this->hasMany(BehaviourRecord::class, 'teacherID', 'teacherID');
    }

    /**
     * A teacher can generate many reports
     */
    public function reports()
    {
        return $this->hasMany(Report::class, 'generatedBy', 'teacherID');
    }

    /**
     * A teacher can receive many notifications
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'teacher_id', 'teacherID');
    }
}