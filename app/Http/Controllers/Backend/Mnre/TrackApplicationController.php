<?php

namespace App\Http\Controllers\Backend\Mnre;

use App\Utils\EmailSmsNotifications;
use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\District;
use App\Models\Beneficiary;
use App\Traits\General;
use App\Models\SubDistrict;
use App\Models\Block;
use App\Models\Village;
use App\Models\Panchayat;
use App\Models\Ward;
use App\Utils\Dashboard;
use App\Models\Consumer;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Models\MediumPlantBelowLog;
use Illuminate\Http\Request;
use App\Models\Installer;
use App\Models\ConsumerLog;
use Auth,Storage;

class TrackApplicationController extends Controller
{
     use General;
    public function __construct()
    {
        $this->emailSmsNotifications = new EmailSmsNotifications();
    }

    public function trackApplicationSmall($id){
         $id = base64_decode($id);
        $data=Consumer::where('id',$id)->where('final_submission',1)->first();
        $arr=[];
        $arr['application_submitted']=''; 
        $arr['installer_assigned']='';
        $arr['installer_application_cancelled']='';
        $arr['installer_verification']='';
        $arr['installer_submitted']='';
        $arr['inspector_assigned']='';
        $arr['inspector_submitted']='';
        $arr['to_be_verified']='';
        $arr['verified']='';
        $arr['rejected']='';
        $arr['subsidy']='';
        if($data)
        {
        $arr['application_submitted']=date('d-m-Y',strtotime($data->created_at));
        $user=Beneficiary::where('id',$data->beneficiary_id)->first();

        $arr['application_no']=$data->consumer_id??'';       
        $arr['submitted_application']=$data->created_at??'';
        $arr['consumer_name']=$user->name??$data->name;
        $arr['mobile_number']=$user->contact_number??$data->phone;
        $arr['email_id']=$user->email??$data->email;

        $datalogs=ConsumerLog::select('action','action_date')->where('application_id',$data->id)->get(); 
        $data1=$date2=$date3=$date4=$date5=$date6='';
        foreach($datalogs as $datalog) 
        {
           if($datalog->action==1) 
           {
             $arr['installer_assigned']=date('d-m-Y',strtotime($datalog->action_date));
            $data1=$datalog->action_date;
           }
           if($datalog->action==2) 
           {
               $arr['installer_application_cancelled']=date('d-m-Y',strtotime($datalog->action_date));
           }
           if($datalog->action==3) 
           {
             $arr['installer_verification']=date('d-m-Y',strtotime($datalog->action_date));
           }
           if($datalog->action==6) 
           {
           $arr['installer_submitted']=date('d-m-Y',strtotime($datalog->action_date));
           }
           if($datalog->action==7) 
           {
            $arr['inspector_assigned']=date('d-m-Y',strtotime($datalog->action_date));
           }
           if($datalog->action==10) 
           {
            $arr['inspector_submitted']=date('d-m-Y',strtotime($datalog->action_date));
           }
            if($datalog->action==11) 
           {
            $arr['to_be_verified']=date('d-m-Y',strtotime($datalog->action_date));
           }
            if($datalog->action==12) 
           {
            $arr['verified']=date('d-m-Y',strtotime($datalog->action_date));
           }
            if($datalog->action==13) 
           {
            $arr['rejected']=date('d-m-Y',strtotime($datalog->action_date));
           }
            if($datalog->action==16) 
           {
            $arr['subsidy']=date('d-m-Y',strtotime($datalog->action_date));
           }
        } 
    } 
    /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'User View Track Application','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
        return view('backend.common.track_application_small',compact('arr'));
    }
}
