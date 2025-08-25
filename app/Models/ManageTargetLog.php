<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManageTargetLog extends Model
{
    public $table="manage_target_log";
   // public $timestamps = false;
    protected $fillable = [
        'manage_target_id',
        'state_id',
        'state_pia',
        'consumer_interest_type',
        'general',
        'sc',
        'st',
        'total',
        'bgp_sanitary_toilet',
        'mnre_user_id',
        'updated_date',
    ];
}
