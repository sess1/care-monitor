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

    // =============================================
    // ADD THESE RELATIONSHIPS
    // =============================================

    /**
     * A supervisor can approve many behaviour records
     */
    public function approvedBehaviourRecords()
    {
        return $this->hasMany(BehaviourRecord::class, 'approvedBy', 'supervisorID');
    }

    /**
     * A supervisor can approve many reports
     */
    public function approvedReports()
    {
        return $this->hasMany(Report::class, 'approvedBy', 'supervisorID');
    }
}