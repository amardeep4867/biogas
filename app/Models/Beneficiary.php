<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use DB,Auth;

class Beneficiary extends Authenticatable
{
    //
    protected $table = 'beneficiary';
    public $timestamps = false;
    protected $fillable = [
        'contact_number',
        'email',
        'name',
    ];
    public static function getAll($state = null, $status = null)
    {
        $user_state_id = Auth::user()->state_id;
        $query = self::join('states', 'states.code', 'beneficiary.state_id')
                        ->leftjoin('districts', 'beneficiary.district_id', 'districts.code')
                        ->select('beneficiary.*', 'states.name as state', 'districts.name as district');
        if($user_state_id != '')
        { 
          $query->where('beneficiary.state_id', $user_state_id);
       }
        

        // switch($status){ 
        //     case 'ASSO':
        //         $query->where('sia_inspectors_association.inspector_id', '!=', NULL);
        //     break;
        //     case 'PEND':
        //         $query->where('sia_inspectors_association.inspector_id', NULL);
        //     break;
        // }
        if($state == 'All');
        elseif($state !== null){
            $query->where('beneficiary.state_id', $state);
        }
        $query->orderby('beneficiary.id','DESC');
        return $query->get();
    }
}
