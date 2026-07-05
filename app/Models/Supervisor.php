<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supervisor extends Model
{
    protected $table = 'supervisors';
    protected $primaryKey = 'supervisorID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'supervisorID',
        'username',
        'password',
        'fullName',
        'email',
        'phoneNumber',
        'position',
        'profilePicture',
        'createdAt',
    ];

    protected $hidden = [
        'password',
    ];
}