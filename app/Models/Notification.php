<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // Notification Types
    const TYPE_PARENT_UPDATE = 'parent_update';
    const TYPE_APPROVED = 'approved';
    const TYPE_REJECTED = 'rejected';
    const TYPE_SYSTEM = 'system';
    const TYPE_PENDING_APPROVAL = 'pending_approval';
    const TYPE_REPORT_READY = 'report_ready';

    // Notification Colors
    const COLOR_WARNING = 'warning';
    const COLOR_SUCCESS = 'success';
    const COLOR_DANGER = 'danger';
    const COLOR_INFO = 'info';

    protected $table = 'notifications';
    public $timestamps = false;

    protected $fillable = [
        'teacher_id',
        'supervisor_id', 
        'parent_id',
        'student_id',
        'student_name',
        'message',
        'changes',
        'type',
        'color',
        'is_read',
        'created_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
    ];

    // =============================================
    // RELATIONSHIPS
    // =============================================

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'teacherID');
    }

    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class, 'supervisor_id', 'supervisorID');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'studentID');
    }

    public function parent()
    {
        return $this->belongsTo(Parents::class, 'parent_id', 'parentID');
    }
}