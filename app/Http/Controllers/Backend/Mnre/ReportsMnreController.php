<?php

namespace App\Http\Controllers\Backend\Mnre;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\District;
use App\Traits\General;
use App\Models\AuditTrail;
use App\Models\Consumer;
use App\Models\ConsumerLog;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\MediumPlantBelowLog;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Models\ManageTarget;
use App\Models\ManageTargetLog;
use App\Models\MonthlyReportSNA;
use App\Models\MonthlyReportSNALog;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\FormValidator;
use App\Models\StateImplementingAgencyUser;
use App\Utils\EmailSmsNotifications;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\YearllyReportExport;
use DB, URL, Auth, Hash, Storage, Validator, Config;
use PDF;
class ReportsMnreController extends Controller
{
  use General;

  public function __construct()
  {
    $this->emailSmsNotifications = new EmailSmsNotifications();
 }
 function monthlyReportSmallBiogas(Request $request){
   ////////////////////AUDIT LOG/////////////////////////////////////
     $auditData = array('action_type'=>'1','description'=>'MNRE: View monthly progress report ','user_type'=>'1');
    $this->auditTrail($auditData);
    ///////////////////////AUDIT LOG END////////////////////////////////////////////////

    $states = State::orderBy('name')->get();
    return view('backend.mnre.monthlyReportSmallBiogas',compact('states'));
 }
 function ajaxMonthlyReportSmallBiogas(Request $request){

    $state=$request->get('state');
    $month=$request->get('month');
    $year=$request->get('year');
    $current_date=date('Y-m-d');

    if($year == 2025){
            $currentYear = 1;
         }elseif($year == 2026){
            $currentYear = 2;
         }elseif($year == 2027){
            $currentYear = 3;
         }elseif($year == 2028){
            $currentYear = 4;
         };

      $state = State::where('code', $state)->value('short_name');
      $sna_ids = StateImplementingAgencyUser::where('state_implementing_agency_id','Like','%-'.$state.'%')->pluck('id');

      

      $MonthlyReportSNA = MonthlyReportSNA::whereIn('sna_id', $sna_ids)->where('month', $month)->where('year', $currentYear)->get();

        //before where('inspector_status','10')
        //No of Biogas plants installed
    if($state!='all')
    {
       $biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('state_id',$state)->groupBy('category')->get()->toArray();
       
        //Cumulative biogas plant installed upto this reported month
       $upto_biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereDate('application_completed_date', '<=',$current_date)->where('state_id',$state)->groupBy('category')->get()->toArray();


          //Nos. of Biogas plants connected with sanitary toilets
       $biogas_sanitary_toilet=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('toilet_linked','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('state_id',$state)->groupBy('category')->get()->toArray();

          //No of plant connected with biogas slurry filter unit
       $biogas_slurry_filter_unit=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('slurry_filter_unit','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('state_id',$state)->groupBy('category')->get()->toArray();

       $annualTarget = ManageTarget::whereIn('state_pia', $sna_ids)->where('year_id',$currentYear)->get();
    }else{
      $biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->groupBy('category')->get()->toArray();

        //Cumulative biogas plant installed upto this reported month
      $upto_biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereDate('application_completed_date', '<=',$current_date)->groupBy('category')->get()->toArray();


          //Nos. of Biogas plants connected with sanitary toilets
      $biogas_sanitary_toilet=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('toilet_linked','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->groupBy('category')->get()->toArray();

          //No of plant connected with biogas slurry filter unit
      $biogas_slurry_filter_unit=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('slurry_filter_unit','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->groupBy('category')->get()->toArray();

       $annualTarget = ManageTarget::where('year_id',$currentYear)->get();
   }

   // return $biogas_plant_installed;

          //// 1
   $general_biogas_plant_installed=0;
   $sc_biogas_plant_installed=0;
   $st_biogas_plant_installed=0;

   foreach($biogas_plant_installed as $biogas)
   {
     if($biogas['category']=='gen')
     {
        $general_biogas_plant_installed=$biogas['total']; 
     }
     if($biogas['category']=='sc')
     {
        $sc_biogas_plant_installed=$biogas['total']; 
     }
     if($biogas['category']=='st')
     {
        $st_biogas_plant_installed=$biogas['total']; 
     }
  }

            ///// 2
  $general_upto_biogas_plant_installed=0;
  $sc_upto_biogas_plant_installed=0;
  $st_upto_biogas_plant_installed=0;
  foreach($upto_biogas_plant_installed as $biogas)
  {
     if($biogas['category']=='gen')
     {
        $general_bupto_biogas_plant_installed=$biogas['total']; 
     }
     if($biogas['category']=='sc')
     {
        $sc_upto_biogas_plant_installed=$biogas['total']; 
     }
     if($biogas['category']=='st')
     {
        $st_upto_biogas_plant_installed=$biogas['total']; 
     }
  }
            ///// 3 
  $general_biogas_sanitary_toilet=0;
  $sc_biogas_sanitary_toilet=0;
  $st_biogas_sanitary_toilet=0;
  foreach($biogas_sanitary_toilet as $biogas)
  {
     if($biogas['category']=='gen')
     {
        $general_biogas_sanitary_toilet=$biogas['total']; 
     }
     if($biogas['category']=='sc')
     {
        $sc_biogas_sanitary_toilet=$biogas['total']; 
     }
     if($biogas['category']=='st')
     {
        $st_biogas_sanitary_toilet=$biogas['total']; 
     }
  }

            ///// 4 
  $general_biogas_slurry_filter_unit=0;
  $sc_biogas_slurry_filter_unit=0;
  $st_biogas_slurry_filter_unit=0;

  foreach($biogas_slurry_filter_unit as $biogas)
  {
     if($biogas['category']=='gen')
     {
        $general_biogas_slurry_filter_unit=$biogas['total']; 
     }
     if($biogas['category']=='sc')
     {
        $sc_biogas_slurry_filter_unit=$biogas['total']; 
     }
     if($biogas['category']=='st')
     {
        $st_biogas_slurry_filter_unit=$biogas['total']; 
     }
  }
  $data=[];
  $data['general_biogas_plant_installed']= $general_biogas_plant_installed;
  $data['sc_biogas_plant_installed']=$sc_biogas_plant_installed;
  $data['st_biogas_plant_installed']=$st_biogas_plant_installed;
  $data['total_1']=$general_biogas_plant_installed+$sc_biogas_plant_installed+$st_biogas_plant_installed;

  $data['general_upto_biogas_plant_installed']=$general_upto_biogas_plant_installed;
  $data['sc_upto_biogas_plant_installed']=$sc_upto_biogas_plant_installed;
  $data['st_upto_biogas_plant_installed']=$st_upto_biogas_plant_installed;
  $data['total_2']=$general_upto_biogas_plant_installed+$sc_upto_biogas_plant_installed+$st_upto_biogas_plant_installed;

  $data['general_biogas_sanitary_toilet']=$general_biogas_sanitary_toilet;
  $data['sc_biogas_sanitary_toilet']=$sc_biogas_sanitary_toilet;
  $data['st_biogas_sanitary_toilet']=$st_biogas_sanitary_toilet;
  $data['total_3']=$general_biogas_sanitary_toilet+$sc_biogas_sanitary_toilet+$st_biogas_sanitary_toilet;

  $data['general_biogas_slurry_filter_unit']=$general_biogas_slurry_filter_unit;
  $data['sc_biogas_slurry_filter_unit']=$sc_biogas_slurry_filter_unit;
  $data['st_biogas_slurry_filter_unit']=$st_biogas_slurry_filter_unit;
  $data['total_4']=$general_biogas_slurry_filter_unit+$sc_biogas_slurry_filter_unit+$st_biogas_slurry_filter_unit;

  if(!isset($monthlyReportSNA) && ($MonthlyReportSNA == '')){
            // return 'HEllo';
         $data['no_of_beneficiary_cfa_disbursed'] = 0;
        $data['cumulative_total_villages'] =0;
        $data['amount_disbursed_to_users'] = 0;
        $data['trainings_biogas_plant_installed'] = 0;
       
   }else{
         $data['no_of_beneficiary_cfa_disbursed']=$MonthlyReportSNA->sum('no_of_beneficiary_cfa_disbursed');
        $data['cumulative_total_villages']=$MonthlyReportSNA->sum('cumulative_total_villages');
        $data['amount_disbursed_to_users']=$MonthlyReportSNA->sum('amount_disbursed_to_users');
        $data['trainings_biogas_plant_installed']=$MonthlyReportSNA->sum('trainings_biogas_plant_installed');
        
   }
   if(!isset($annualTarget) && ($annualTarget == '')){
       $data['annualTarget'] = 0;
   }else{
      $data['annualTarget']=$annualTarget->sum('total');
      // return $data['annualTarget'];
   }




  return response()->json(['month'=>$month,'year'=>$year,'data'=>$data], 200);
}
function ajaxMonthlyReportSmallBiogasDownload(Request $request){

 $state=$request->get('state');
 $month=$request->get('month');
 $year=$request->get('year');
 $current_date=date('Y-m-d');

    if($year == 2025){
            $currentYear = 1;
         }elseif($year == 2026){
            $currentYear = 2;
         }elseif($year == 2027){
            $currentYear = 3;
         }elseif($year == 2028){
            $currentYear = 4;
         };

      $state = State::where('code', $state)->value('short_name');
      $sna_ids = StateImplementingAgencyUser::where('state_implementing_agency_id','Like','%-'.$state.'%')->pluck('id');

      

      $MonthlyReportSNA = MonthlyReportSNA::whereIn('sna_id', $sna_ids)->where('month', $month)->where('year', $currentYear)->get();

 if($state!='all')
 {
        //No of Biogas plants installed
    $biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('state_id',$state)->groupBy('category')->get()->toArray();

        //Cumulative biogas plant installed upto this reported month
    $upto_biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereDate('application_completed_date', '<=',$current_date)->where('state_id',$state)->groupBy('category')->get()->toArray();


          //Nos. of Biogas plants connected with sanitary toilets
    $biogas_sanitary_toilet=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('toilet_linked','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('state_id',$state)->groupBy('category')->get()->toArray();

          //No of plant connected with biogas slurry filter unit
    $biogas_slurry_filter_unit=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('slurry_filter_unit','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('state_id',$state)->groupBy('category')->get()->toArray();

    $annualTarget = ManageTarget::whereIn('state_pia', $sna_ids)->where('year_id',$currentYear)->get();
 }else{
         //No of Biogas plants installed
    $biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year) ->groupBy('category')->get()->toArray();

        //Cumulative biogas plant installed upto this reported month
    $upto_biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereDate('application_completed_date', '<=',$current_date)->groupBy('category')->get()->toArray();


          //Nos. of Biogas plants connected with sanitary toilets
    $biogas_sanitary_toilet=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('toilet_linked','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->groupBy('category')->get()->toArray();

          //No of plant connected with biogas slurry filter unit
    $biogas_slurry_filter_unit=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('slurry_filter_unit','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->groupBy('category')->get()->toArray();

     $annualTarget = ManageTarget::where('year_id',$currentYear)->get();

 }


          //// 1
 $general_biogas_plant_installed=0;
 $sc_biogas_plant_installed=0;
 $st_biogas_plant_installed=0;

 foreach($biogas_plant_installed as $biogas)
 {
  if($biogas['category']=='gen')
  {
     $general_biogas_plant_installed=$biogas['total']; 
  }
  if($biogas['category']=='sc')
  {
     $sc_biogas_plant_installed=$biogas['total']; 
  }
  if($biogas['category']=='st')
  {
     $st_biogas_plant_installed=$biogas['total']; 
  }
}

            ///// 2
$general_upto_biogas_plant_installed=0;
$sc_upto_biogas_plant_installed=0;
$st_upto_biogas_plant_installed=0;
foreach($upto_biogas_plant_installed as $biogas)
{
  if($biogas['category']=='gen')
  {
     $general_bupto_biogas_plant_installed=$biogas['total']; 
  }
  if($biogas['category']=='sc')
  {
     $sc_upto_biogas_plant_installed=$biogas['total']; 
  }
  if($biogas['category']=='st')
  {
     $st_upto_biogas_plant_installed=$biogas['total']; 
  }
}
            ///// 3 
$general_biogas_sanitary_toilet=0;
$sc_biogas_sanitary_toilet=0;
$st_biogas_sanitary_toilet=0;
foreach($biogas_sanitary_toilet as $biogas)
{
  if($biogas['category']=='gen')
  {
     $general_biogas_sanitary_toilet=$biogas['total']; 
  }
  if($biogas['category']=='sc')
  {
     $sc_biogas_sanitary_toilet=$biogas['total']; 
  }
  if($biogas['category']=='st')
  {
     $st_biogas_sanitary_toilet=$biogas['total']; 
  }
}

            ///// 4 
$general_biogas_slurry_filter_unit=0;
$sc_biogas_slurry_filter_unit=0;
$st_biogas_slurry_filter_unit=0;

foreach($biogas_slurry_filter_unit as $biogas)
{
  if($biogas['category']=='gen')
  {
     $general_biogas_slurry_filter_unit=$biogas['total']; 
  }
  if($biogas['category']=='sc')
  {
     $sc_biogas_slurry_filter_unit=$biogas['total']; 
  }
  if($biogas['category']=='st')
  {
     $st_biogas_slurry_filter_unit=$biogas['total']; 
  }
}
$data=[];
$data['general_biogas_plant_installed']= $general_biogas_plant_installed;
$data['sc_biogas_plant_installed']=$sc_biogas_plant_installed;
$data['st_biogas_plant_installed']=$st_biogas_plant_installed;
$data['total_1']=$general_biogas_plant_installed+$sc_biogas_plant_installed+$st_biogas_plant_installed;

$data['general_upto_biogas_plant_installed']=$general_upto_biogas_plant_installed;
$data['sc_upto_biogas_plant_installed']=$sc_upto_biogas_plant_installed;
$data['st_upto_biogas_plant_installed']=$st_upto_biogas_plant_installed;
$data['total_2']=$general_upto_biogas_plant_installed+$sc_upto_biogas_plant_installed+$st_upto_biogas_plant_installed;

$data['general_biogas_sanitary_toilet']=$general_biogas_sanitary_toilet;
$data['sc_biogas_sanitary_toilet']=$sc_biogas_sanitary_toilet;
$data['st_biogas_sanitary_toilet']=$st_biogas_sanitary_toilet;
$data['total_3']=$general_biogas_sanitary_toilet+$sc_biogas_sanitary_toilet+$st_biogas_sanitary_toilet;

$data['general_biogas_slurry_filter_unit']=$general_biogas_slurry_filter_unit;
$data['sc_biogas_slurry_filter_unit']=$sc_biogas_slurry_filter_unit;
$data['st_biogas_slurry_filter_unit']=$st_biogas_slurry_filter_unit;
$data['total_4']=$general_biogas_slurry_filter_unit+$sc_biogas_slurry_filter_unit+$st_biogas_slurry_filter_unit;


if(!isset($monthlyReportSNA) && ($MonthlyReportSNA == '')){
            // return 'HEllo';
         $data['no_of_beneficiary_cfa_disbursed'] = 0;
        $data['cumulative_total_villages'] =0;
        $data['amount_disbursed_to_users'] = 0;
        $data['trainings_biogas_plant_installed'] = 0;
       
   }else{
         $data['no_of_beneficiary_cfa_disbursed']=$MonthlyReportSNA->sum('no_of_beneficiary_cfa_disbursed');
        $data['cumulative_total_villages']=$MonthlyReportSNA->sum('cumulative_total_villages');
        $data['amount_disbursed_to_users']=$MonthlyReportSNA->sum('amount_disbursed_to_users');
        $data['trainings_biogas_plant_installed']=$MonthlyReportSNA->sum('trainings_biogas_plant_installed');
        
   }
   if(!isset($annualTarget) && ($annualTarget == '')){
       $data['annualTarget'] = 0;
   }else{
      $data['annualTarget']=$annualTarget->sum('total');
      // return $data['annualTarget'];
   }

$months=Config::get('constants.months');

if($state!='all')
{
   $state_name=State::where('code',$state)->value('name');
   $data['title']='State: '.$state_name.' '.'Montly Report '.$months[$month].','.$year;
}
else{
  $data['title']='Montly Report '.$months[$month].','.$year;
}
view()->share(compact('data'));
$headers = header("Content-Type: application/pdf");

$pdf = PDF::loadView('backend.mnre.pdf.monthlyReportSmallBiogasPlantPDF')->setPaper('a4', 'landscape');
           //Storage::put('public/targets.pdf', $pdf->output());

$pdf_name='Montly-Report-'.$months[$month].'-'.$year.'.pdf';
return $pdf->download($pdf_name,$headers);

}
public function getApplicationActiondata(Request $request){
   $from_date_action=$request->get('from_date_action');
   if($from_date_action=='')
   {
      $from_date_action='2024-01-01';
   }else{
      $from_date_action=date('Y-m-d',strtotime($request->get('from_date_action')));
   }
   $to_date_action=$request->get('to_date_action');
   if($to_date_action=='')
   {
      $to_date_action=date('Y-m-d');
   }else{
      $to_date_action=date('Y-m-d',strtotime($request->get('to_date_action')));
   }

   $state_id=$request->get('state_id');
   $district_id=$request->get('district_id');
   $dashboard = new Dashboard();
   $data = $dashboard->getApplicationActionReportData($from_date_action,$to_date_action,$state_id,$district_id);

   return response()->json(['total_application'=>$data['total_application'],'instalation'=>$data['instalation'],'inspection'=>$data['inspection'],'to_be_verified'=>$data['to_be_verified'],'subsidy'=>$data['subsidy']], 200);
}
public function downloadApplicationActiondata(Request $request){

$from_date_action=$request->get('from_date_action');
  if($from_date_action=='')
  {
   $from_date_action='2024-01-01';
}else{
   $from_date_action=date('Y-m-d',strtotime($request->get('from_date_action')));
}
$to_date_action=$request->get('to_date_action');
if($to_date_action=='')
{
   $to_date_action=date('Y-m-d');
}else{
   $to_date_action=date('Y-m-d',strtotime($request->get('to_date_action')));
}
   $state_id=$request->get('state_id');
   $district_id=$request->get('district_id');
   $where='1=1 AND date(c.updated_at) BETWEEN "'.$from_date_action.'" AND "'.$to_date_action.'"';
    if($state_id!='all')
        {
            $where.=' AND state_id='.$state_id;
        }
        if($district_id!='')
        {
            $where.=' AND district_id='.$district_id;
        }





//inner join consumer_log as log on log.application_id = c.id
$total_application=DB::select("select c.id,c.consumer_id from consumers c where c.sna_id!='' AND $where ");
$app=[];
foreach($total_application as $key=>$application)
{
   $logs=DB::select("select t.*,c.application_id,c.action_date,c.action from (SELECT max(id) as id FROM consumer_log GROUP by application_id,action) as t join consumer_log as c on t.id=c.id where c.application_id=$application->id");
   
   foreach($logs as $log)
   {
      $ar=[];
      $ar['installer_assign_date']='';
      $ar['installation']='';
      $ar['inspection']='';
      $ar['verify']='';
      $ar['subsidy']='';
      if($log->action==1)
      {
         $app[$key]['installer_assign_date']=date('d-m-Y',strtotime($log->action_date));
      }
      if($log->action==6)
      {
          $app[$key]['installation']=date('d-m-Y',strtotime($log->action_date));
      }
      if($log->action==10)
      {
         $app[$key]['inspection']=date('d-m-Y',strtotime($log->action_date));
      }
      if($log->action==12)
      {
         $app[$key]['verify']=date('d-m-Y',strtotime($log->action_date));
      }
      if($log->action==12)
      {
         $app[$key]['subsidy']=date('d-m-Y',strtotime($log->action_date));
      }
   }
   $app[$key]['application_id']=$application->consumer_id;
}
  view()->share('app',$app);
        $headers = header("Content-Type: application/pdf");
            $pdf = PDF::loadView('backend.mnre.pdf.applicationStatusPDF')->setPaper('a4', 'landscape');
           Storage::put('public/rajeshwar.pdf', $pdf->output());
            return $pdf->download('applciation_status.pdf',$headers);
}
 function yearlyReportSmallBiogas(Request $request){

      $sna='all'; $year="2024";$state='';$district_id='';$filters=[];$states=[];$districts=[];
     if($request->isMethod('post')){
      
            if(!empty($request->filter['sna'])) $sna = $request->filter['sna'];
            if(!empty($request->filter['state'])) $state = $request->filter['state'];
            if(!empty($request->filter['district_id'])) $district_id = $request->filter['district_id'];
            if(!empty($request->filter['year'])) $year = $request->filter['year'];
            $filters = $request->filter;

            $states=DB::select("select states.code,states.name from `states` right join `sia_state_mapping` on `sia_state_mapping`.`state_id` = `states`.`code` where `sia_state_mapping`.`sia_id` = ".$sna." order by `states`.`name` asc");
            $districts=District::where("state_code",$state)->get();
        }

    $snas = StateImplementingAgencyUser::select('id','name','username')->orderBy('name')->get();

    $where='1=1';
    if($sna!='all')
    {
       $where.=" AND  c.sna_id='".$sna."' AND YEAR(c.updated_at)='".$year."' AND state_id='".$state."' AND district_id='".$district_id."'";
    }
      else
    {
      $where.=" AND  c.sna_id!=''  AND YEAR(c.updated_at)='".$year."'";
    }
    
    $applications=DB::select("SELECT c.*,s.name as state_name,d.name as district_name FROM consumers c INNER JOIN states s ON s.code=c.state_id INNER JOIN districts d ON d.code=c.district_id where $where ");

     ////////////////////AUDIT LOG/////////////////////////////////////
     $auditData = array('action_type'=>'1','description'=>'MNRE: View yearly progress report ','user_type'=>'1');
    $this->auditTrail($auditData);
    ///////////////////////AUDIT LOG END////////////////////////////////////////////////

    return view('backend.mnre.yearlyReportSmallBiogas',compact('snas','applications','filters','states','districts'));
 }
 public function ajaxYearlyReportSmallBiogas(Request $request){
   $sna=$request->get('sna');
   $year=$request->get('year');
   $state_id=$request->get('state_id');
   $district_id=$request->get('district_id');

   $state_name=State::where('code',$state_id)->value('name');
   $district_name=District::where('code',$district_id)->value('name');
   $sna_name=StateImplementingAgencyUser::where('id',$sna)->value('name');

 
    $where='1=1';
    $where.=" AND  c.sna_id='".$sna."' AND YEAR(c.updated_at)='".$year."' AND c.state_id='".$state_id."' AND c.district_id='".$district_id."'";
    
    $applications=DB::select("SELECT c.name,c.house_no,c.number_of_cattle,c.category,concat(i.name,' (',c.phone,')') as installer_name,s.name as state_name,concat(c.plant_lat,'-',c.plant_long) as lat_long,s.name as state_name,d.name as district_name,v.name as village_name,l.localbody_name FROM consumers c LEFT JOIN states s ON s.code=c.state_id LEFT JOIN districts d ON d.code=c.district_id LEFT JOIN installers i ON i.id=c.installer_id LEFT JOIN villages v ON v.code=c.village LEFT JOIN localbodies l ON l.code=c.panchayat where $where ");
   $total_application = count($applications);

    // return Excel::download(new YearllyReportExport($applications,$state_name,$district_name,$year,$sna_name,$total_application), 'applications.xlsx');


    $returnHTML = view('backend.mnre.pdf.yearlyReportPdf',compact('applications','state_name','district_name','year','sna_name','total_application'))->render();
    return response()->json(['status' => 'success','result'=>$returnHTML]);
 }
 public function ajaxGetStatesBySna(Request $request){
   $sna=$request->get('sna');
   $states=DB::select("select states.code,states.name from `states` right join `sia_state_mapping` on `sia_state_mapping`.`state_id` = `states`.`code` where `sia_state_mapping`.`sia_id` = ".$sna." order by `states`.`name` asc");
   return response()->json(['status' => 'success','result'=>$states]);
 }
}
