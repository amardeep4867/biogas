<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManageTarget extends Model
{
    public $table="manage_target";
   // public $timestamps = false;
    protected $fillable = [
        'state_id',
        'state_pia',
        'consumer_interest_type',
        'general',
        'sc',
        'st',
        'total',
        'bgp_sanitary_toilet',
        'mnre_user_id',
    ];

    static function getManageTargetData($filters=null){
       
           $query=self::select('states.name as state_name','state_implementing_agency_users.name as state_pia','manage_target.id','manage_target.general','manage_target.sc','manage_target.st','manage_target.bgp_sanitary_toilet')
           ->join('state_implementing_agency_users','state_implementing_agency_users.id','manage_target.state_pia')
           ->join('states','states.code','manage_target.state_id');
           if($filters)
            $query->where('manage_target.state_id', $filters['state']);
           $query->orderBy('manage_target.id', 'desc');
           return $query->get();
    }
}
