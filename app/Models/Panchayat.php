<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panchayat extends Model
{
    //
    protected $table = 'localbodies';
    public static function getPanchayatsBystates($panchayat_id,$state_id,$district_id,$sub_district_id)
	{
		
		return self::select('code','localbody_name')->where('state_code', $state_id)->where('district_code', $district_id)->where('sub_district_code', $sub_district_id)->where('localbody_type',$panchayat_id)->orderby('localbody_name')->distinct()->get();
	}
}