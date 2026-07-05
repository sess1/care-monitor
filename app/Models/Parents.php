<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parents extends Model
{
    protected $table = 'parents';
    protected $primaryKey = 'parentID';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'parentID',
        'username',
        'password',
        'fullName',
        'email',
        'phoneNumber',
        'address',
        'profilePicture',
        'createdAt',
    ];

    protected $hidden = [
        'password',
    ];
}