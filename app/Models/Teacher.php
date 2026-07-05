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
}