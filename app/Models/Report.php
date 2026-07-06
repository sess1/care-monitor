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
        'approvedBy',
        'startDate',
        'endDate',
        'generatedDate',
        'status',
        'content',
        'pdfFile',
    ];

    protected $casts = [
        'startDate' => 'date',
        'endDate' => 'date',
        'generatedDate' => 'datetime',
    ];

    // =============================================
    // ADD THESE RELATIONSHIPS
    // =============================================

    /**
     * A report belongs to a student
     */
    public function student()
    {
        return $this->belongsTo(Student::class, 'studentID', 'studentID');
    }

    /**
     * A report belongs to a teacher (who generated it)
     */
    public function generator()
    {
        return $this->belongsTo(Teacher::class, 'generatedBy', 'teacherID');
    }

    /**
     * A report belongs to a supervisor (who approved it)
     */
    public function approver()
    {
        return $this->belongsTo(Supervisor::class, 'approvedBy', 'supervisorID');
    }
}