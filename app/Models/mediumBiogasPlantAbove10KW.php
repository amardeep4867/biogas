<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB,Auth;

class mediumBiogasPlantAbove10KW extends Model
{
    public $table="medium_plant_above10";
    public $timestamps = false;
    public static function getById($id)
    {
        $query = self::select(
            'medium_plant_above10.*','states.name as state_name','districts.name as district_name','sub_districts.name as sub_district_name')
            ->leftjoin('states','states.code','=','medium_plant_above10.state_id')
            ->leftjoin('districts','districts.code','=','medium_plant_above10.district_id')
            ->leftjoin('sub_districts','sub_districts.code','=','medium_plant_above10.sub_district_id')
            ->where('medium_plant_above10.id', $id);
            return $query->first();
    }
    public static function getMediumAboveBiogasDataReport($state = null, $status = null, $customer_type = null){
        $user_state_id = Auth::user()->state_id;
        $query = self::select('medium_plant_above10.*','installers.name as installer_name')->whereIn('medium_plant_above10.status',[1,4]);
        $query->where('medium_plant_above10.state_id',$user_state_id);
        $query->leftjoin('installers','installers.id','medium_plant_above10.installer_id');
        $query->where('medium_plant_above10.state_id',$user_state_id);
        switch($status){
            case '1': $query->where('medium_plant_above10.status', 1); break;
            case '4': $query->where('medium_plant_above10.status', 4); break;
        }
        $query->orderby('medium_plant_above10.updated_at', 'DESC');
         return $query->get();
    }
    public static function getMediumAboveBiogasDataReportMNRE($state = null, $status = null, $customer_type = null){
        $user_state_id = Auth::user()->state_id;
        $query = self::select('medium_plant_above10.*')->whereIn('medium_plant_above10.status',[4]);
        switch($status){
            case '1': $query->where('medium_plant_above10.status', 1); break;
            case '4': $query->where('medium_plant_above10.status', 4); break;
        }
       $query->orderby('medium_plant_above10.updated_at', 'DESC');
         return $query->get();
    }
    public static function getMediumAboveReportPrivew($ids){
         $ids=explode(',',$ids);
      $data=self::select('medium_plant_above10.*','states.name as state_name','districts.name as district_name','sub_districts.name as sub_district_name')
      ->leftjoin('states','states.code','=','medium_plant_above10.state_id')
      ->leftjoin('districts','districts.code','=','medium_plant_above10.district_id')
      ->leftjoin('sub_districts','sub_districts.code','=','medium_plant_above10.sub_district_id')
      ->whereIn('medium_plant_above10.id',$ids);
        return $data->get()->toArray();
    }
}