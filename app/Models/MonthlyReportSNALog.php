<?php

namespace App\Models;
use DB, URL, Auth, Hash, Storage, Validator, Config;
use Illuminate\Database\Eloquent\Model;

class MonthlyReportSNALog extends Model
{
    public $table="sna_monthly_progress_report_log";
   public $timestamps = false;

   public static function createLog($request,$id=null)
   {
      if($request->isMethod('post')){
        
    $data=New MonthlyReportSNALog();
    $data->month=$request->input('addMonth')??0;
    $data->year=$request->input('addYear')??0;
    $data->sna_monthly_progress_report_id=$id??0;
    $data->user_type=Auth::getDefaultDriver();
    $data->user_id=Auth::user()->id;
    $data->general_biogas_plant_installed=$request->input('general_biogas_plant_installed')??0;
    $data->sc_biogas_plant_installed=$request->input('sc_biogas_plant_installed')??0;
    $data->st_biogas_plant_installed=$request->input('st_biogas_plant_installed')??0;
    $data->trainings_biogas_plant_installed=$request->input('trainings_biogas_plant_installed')??0;
    $data->total_biogas_plant_installed=$data->general_biogas_plant_installed+$data->sc_biogas_plant_installed+$data->trainings_biogas_plant_installed+$data->total_biogas_plant_installed;


    $data->general_cumulative_biogas_installed=$request->input('general_cumulative_biogas_installed')??0;
    $data->sc_cumulative_biogas_installed=$request->input('sc_cumulative_biogas_installed')??0;
    $data->st_cumulative_biogas_installed=$request->input('st_cumulative_biogas_installed')??0;
    $data->trainings_cumulative_biogas_installed=$request->input('trainings_cumulative_biogas_installed')??0;
    $data->total_cumulative_biogas_installed=$data->general_cumulative_biogas_installed+$data->sc_cumulative_biogas_installed+$data->st_cumulative_biogas_installed+$data->trainings_cumulative_biogas_installed;


    $data->general_biogas_plant_connected_sanitary=$request->input('general_biogas_plant_connected_sanitary')??0;
    $data->sc_biogas_plant_connected_sanitary=$request->input('sc_biogas_plant_connected_sanitary')??0;
    $data->st_biogas_plant_connected_sanitary=$request->input('st_biogas_plant_connected_sanitary')??0;
    $data->trainings_biogas_plant_connected_sanitary=$request->input('trainings_biogas_plant_connected_sanitary')??0;
    $data->total_biogas_plant_connected_sanitary=$data->general_biogas_plant_connected_sanitary+$data->sc_biogas_plant_connected_sanitary+$data->st_biogas_plant_connected_sanitary+$data->trainings_biogas_plant_connected_sanitary;


    $data->general_plant_connected_biogas_slurry=$request->input('general_plant_connected_biogas_slurry')??0;
    $data->sc_plant_connected_biogas_slurry=$request->input('sc_plant_connected_biogas_slurry')??0;
    $data->st_plant_connected_biogas_slurry=$request->input('st_plant_connected_biogas_slurry')??0;
    $data->trainings_plant_connected_biogas_slurry=$request->input('trainings_plant_connected_biogas_slurry')??0;
    $data->total_plant_connected_biogas_slurry=$data->general_plant_connected_biogas_slurry+$data->sc_plant_connected_biogas_slurry+$data->st_plant_connected_biogas_slurry+$data->trainings_plant_connected_biogas_slurry;


    $data->cumulative_total_villages=$request->input('cumulative_total_villages')??0;

    $data->mnre_status=$request->input('mnre_status')??0;
    $data->mnre_remarks=$request->input('mnre_remarks')??'';
    $data->cumulative_total_villages=$request->input('cumulative_total_villages')??0;
    $data->cumulative_total_villages=$request->input('cumulative_total_villages')??0;

    $message="Monthly Progess report saved successfully";
        if($request->input('Submit')=='Submit')
        {
            $data->final_submission=1;
            $data->submitted_on=date('Y-m-d h:i');
            $message="Monthly Progess report submitted successfully";
        }  
    $data->save();
      
   }
}
}
