<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB,Auth;

class mediumBiogasPlantBelow10KW extends Model
{
    //
    public $table="medium_plant_upto10";
    public $timestamps = false;
    public static function getById($id){
        $data=self::select('medium_plant_upto10.*','states.name as state_name','districts.name as district_name','sub_districts.name as sub_district_name')
        ->leftjoin('states','states.code','=','medium_plant_upto10.state_id')
        ->leftjoin('districts','districts.code','=','medium_plant_upto10.district_id')
        ->leftjoin('sub_districts','sub_districts.code','=','medium_plant_upto10.sub_district_id')
        ->where('medium_plant_upto10.id',$id);
        return $data->first();
    }
    public static function getMediumBelowBiogasDataReport($state = null, $status = null, $customer_type = null){

        $user_state_id = Auth::user()->state_id;
        $query = self::select('medium_plant_upto10.*','installers.name as installer_name')->whereIn('medium_plant_upto10.status',[1,4]);
        $query->where('medium_plant_upto10.state_id',$user_state_id);
        $query->leftjoin('installers','installers.id','medium_plant_upto10.installer_id');
        switch($status){
            case '1': $query->where('medium_plant_upto10.status', 1); break;
            case '4': $query->where('medium_plant_upto10.status', 4); break;
        }
        // if($user_state_id != '')
        //     { 
        //     $query->where('consumers.state_id', $user_state_id);
        // }
        $query->orderby('medium_plant_upto10.updated_date', 'DESC');
        return $query->get();
    }

public static function getMediumBelowBiogasDataReportMnre($state = null, $status = null, $customer_type = null){
        $user_state_id = Auth::user()->state_id;
        $query = self::select('medium_plant_upto10.*')->whereIn('medium_plant_upto10.status',[4]);
        switch($status){
            case '1': $query->where('medium_plant_upto10.status', 1); break;
            case '4': $query->where('medium_plant_upto10.status', 4); break;
        }
        // if($user_state_id != '')
        //     { 
        //     $query->where('consumers.state_id', $user_state_id);
        // }
        $query->orderby('medium_plant_upto10.updated_date', 'DESC');
        return $query->get();
    }

    public static function getMediumBelowReportPrivew($ids){
         $ids=explode(',',$ids);
     $data=self::select('medium_plant_upto10.*','states.name as state_name','districts.name as district_name','sub_districts.name as sub_district_name')
        ->leftjoin('states','states.code','=','medium_plant_upto10.state_id')
        ->leftjoin('districts','districts.code','=','medium_plant_upto10.district_id')
        ->leftjoin('sub_districts','sub_districts.code','=','medium_plant_upto10.sub_district_id')
        ->whereIn('medium_plant_upto10.id',$ids);
        return $data->get()->toArray();
    }
}