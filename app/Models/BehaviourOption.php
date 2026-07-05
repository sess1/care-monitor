<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviourOption extends Model
{
    protected $table = 'behaviour_options';
    
    protected $fillable = [
        'behaviourType',
        'severityLevel',
        'special_need_type_id',
        'isActive',
    ];
    
    protected $casts = [
        'isActive' => 'boolean',
    ];
    
    public function specialNeedType()
    {
        return $this->belongsTo(SpecialNeedType::class, 'special_need_type_id');
    }
}