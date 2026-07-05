<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialNeedType extends Model
{
    protected $table = 'special_needs_types';
    
    protected $fillable = [
        'name',
        'isActive',
    ];
    
    protected $casts = [
        'isActive' => 'boolean',
    ];
}