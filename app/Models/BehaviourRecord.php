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
}