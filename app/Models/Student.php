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
}