<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'studentID',
        'generatedBy',
        'startDate',
        'endDate',
        'generatedDate',
        'status',
        'content',
        'pdfFile',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'generatedBy', 'teacherID');
    }
}