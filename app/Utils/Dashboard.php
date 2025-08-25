<?php

namespace App\Utils;

use App\Traits\General;
use App\Models\Consumer;
use App\Models\Inspector;
use App\Models\Installer;
use App\Models\Installation;
use App\Models\Beneficiary;
use App\Models\Inspection;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\SmallBiogasPlant;
use App\Models\MaintenanceRegistry;
use App\Models\ManageTarget;
use Auth,DB;

class Dashboard
{
    use General;
    public function __construct(){}

    public function getMNREDashboardData($from_date,$to_date)
    {

        $response = [
            'consumer_interests_old' => Consumer::where('customer_type','old')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'consumer_interests_new' => Consumer::where('customer_type','new')->where('final_submission','1')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'medium_above_interests_new' => mediumBiogasPlantAbove10KW::where('final_submission','1')->count(),
            'medium_below_interests_new' => mediumBiogasPlantBelow10KW::where('final_submission','1')->count(),
          
            'total_target' => ManageTarget::sum('total'),
            'total_achived_new' => 0,
            'total_achived_old' => 0, 
            'total_installation_new' => Consumer::where('status','5')->where('inspector_status','')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'total_inspection_new' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','0')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'to_be_verified_new' => Consumer::where('status','6')->where('inspector_status','7')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'verified_new' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('consumers.is_subsidy','0')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'subsidy_pending_new' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','0')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
                'subsidy_done_new' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','1')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
                
            'verified_new_below' => mediumBiogasPlantBelow10KW::where('status',1)->count(),
            'partial_verified_new_below' => mediumBiogasPlantBelow10KW::where('status',2)->count(),
            'rejected_new_below' => mediumBiogasPlantBelow10KW::where('status',3)->count(),
            'forword_new_below' => mediumBiogasPlantBelow10KW::where('status',4)->count(),
            'verified_new_above' => mediumBiogasPlantAbove10KW::where('status',1)->count(),
            'partial_verified_new_above' => mediumBiogasPlantAbove10KW::where('status',2)->count(),
            'rejected_new_above' => mediumBiogasPlantAbove10KW::where('status',3)->count(),
            'forword_new_above' => mediumBiogasPlantAbove10KW::where('status',4)->count(),
            'total_beneficiary' => Beneficiary::whereBetween('created_date',[$from_date,$to_date])->count(),

            'mnre_small_biogas_action_verified_old' => Consumer::where('status_by_mnre',1)->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'mnre_small_biogas_action_partial_verified_old' => Consumer::where('status_by_mnre',2)->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
             'mnre_small_biogas_action_rejected_old' => Consumer::where('status_by_mnre',3)->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
              'mnre_small_biogas_action_forward_old' => Consumer::where('status_by_mnre',1)->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),

               'mnre_small_biogas_action_verified_new' => Consumer::where('status_by_mnre',1)->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'mnre_small_biogas_action_partial_verified_new' => Consumer::where('status_by_mnre',2)->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
             'mnre_small_biogas_action_rejected_new' => Consumer::where('status','2')->orwhere('inspector_status','12')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
              'mnre_small_biogas_action_forward_new' => Consumer::where('status_by_mnre',1)->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),

               'mnre_medium_below_action_verified_new' => mediumBiogasPlantBelow10KW::where('status_by_mnre',1)->count(),
            'mnre_medium_below_action_partial_verified_new' => mediumBiogasPlantBelow10KW::where('status_by_mnre',2)->count(),
             'mnre_medium_below_action_rejected_new' => mediumBiogasPlantBelow10KW::where('status_by_mnre',3)->count(),
              'mnre_medium_below_action_forward_new' => mediumBiogasPlantBelow10KW::where('status_by_mnre',1)->count(),

         'mnre_medium_above_action_verified_new' => mediumBiogasPlantAbove10KW::where('status_by_mnre',1)->count(),
            'mnre_medium_above_action_partial_verified_new' => mediumBiogasPlantAbove10KW::where('status_by_mnre',2)->count(),
             'mnre_medium_above_action_rejected_new' => mediumBiogasPlantAbove10KW::where('status_by_mnre',3)->count(),
              'mnre_medium_above_action_action_forward_new' => mediumBiogasPlantAbove10KW::where('status_by_mnre',1)->count(),


              'total_installation_old' => Consumer::where('status','6')->where('inspector_status', '<>', '10')->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'total_inspection_old' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','0')->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'to_be_verified_old' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','1')->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'verified_old' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'subsidy_pending_old' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','0')->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
                'subsidy_done_old' => Consumer::where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','1')->where('customer_type','old')->whereBetween('updated_at',[$from_date,$to_date])->count(),
        ];
        return $response;
    }
    public function getSIADashboardData($from_date,$to_date)
    {
        $state=$this->getSiaState();
       
        $sna_id=Auth::id();
        
        $response = [
            'manage_targets' => ManageTarget::whereIn('state_id',$state)->value('total'),
            'bgp_sanitary_toilet' => ManageTarget::whereIn('state_id',$state)->value('bgp_sanitary_toilet'),
            'consumer_interests' => Consumer::whereIn('state_id',$state)->whereBetween('created_at',[$from_date,$to_date])->count(),
            'verified_old' => Consumer::where('status',1)->whereIn('state_id',$state)->where('customer_type','old')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'partial_verified_old' => Consumer::where('status',2)->whereIn('state_id',$state)->where('customer_type','old')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'rejected_old' => Consumer::where('status',3)->whereIn('state_id',$state)->where('customer_type','old')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'forword_old' => Consumer::where('status',4)->whereIn('state_id',$state)->where('customer_type','old')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'verified_new' => Consumer::where('status',6)->whereIn('state_id',$state)->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','0')->where('customer_type','new')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'partial_verified_new' => Consumer::where('status',2)->whereIn('state_id',$state)->where('customer_type','new')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'rejected_new' => Consumer::where('status','2')->orWhere('inspector_status','12')->whereIn('state_id',$state)->where('customer_type','new')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'forword_new' => Consumer::where('status',4)->whereIn('state_id',$state)->where('customer_type','new')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'verified_new_below' => mediumBiogasPlantBelow10KW::where('status',1)->whereIn('state_id',$state)->count(),
            'partial_verified_new_below' => mediumBiogasPlantBelow10KW::where('status',2)->whereIn('state_id',$state)->count(),
            'rejected_new_below' => mediumBiogasPlantBelow10KW::where('status',3)->whereIn('state_id',$state)->count(),
            'forword_new_below' => mediumBiogasPlantBelow10KW::where('status',4)->whereIn('state_id',$state)->count(),
            'verified_new_above' => mediumBiogasPlantAbove10KW::where('status',1)->whereIn('state_id',$state)->count(),
            'partial_verified_new_above' => mediumBiogasPlantAbove10KW::where('status',2)->whereIn('state_id',$state)->count(),
            'rejected_new_above' => mediumBiogasPlantAbove10KW::where('status',3)->whereIn('state_id',$state)->count(),
            'forword_new_above' => mediumBiogasPlantAbove10KW::where('status',4)->whereIn('state_id',$state)->count(),
            'consumer_interests_old' => Consumer::where('customer_type','old')->whereIn('state_id',$state)->where('final_submission','1')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'consumer_interests_new' => Consumer::where('customer_type','new')->whereIn('state_id',$state)->where('final_submission','1')->whereBetween('created_at',[$from_date,$to_date])->count(),
            'medium_below_interests_new' => mediumBiogasPlantBelow10KW::whereIn('state_id',$state)->where('final_submission','1')->count(),
            'medium_above_interests_new' => mediumBiogasPlantAbove10KW::whereIn('state_id',$state)->where('final_submission','1')->count(),
            'medium_above_interests_new' => mediumBiogasPlantAbove10KW::whereIn('state_id',$state)->where('final_submission','1')->count(),
            ///////////new
            'small_total_application' => Consumer::whereIn('state_id',$state)->whereBetween('created_at',[$from_date,$to_date])->count(),
            'small_completed_application' => Consumer::where('final_submission','1')->whereIn('state_id',$state)->whereBetween('created_at',[$from_date,$to_date])->count(),
            'small_installation_completed_application' => Consumer::where('status','6')->where('inspector_status','')->whereIn('state_id',$state)->whereBetween('created_at',[$from_date,$to_date])->count(),
            'small_rejected_application' => Consumer::where('status',2)->orWhere('inspector_status','8')->whereIn('state_id',$state)->whereBetween('created_at',[$from_date,$to_date])->count(),

            'total_installation_new' => Consumer::where('status','5')->where('inspector_status', '')->whereIn('state_id',$state)->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'total_inspection_new' => Consumer::where('status','6')->whereIn('state_id',$state)->where('inspector_status','10')->where('consumers.is_verified','0')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'to_be_verified_new' => Consumer::where('status','6')->whereIn('state_id',$state)->where('inspector_status','7')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'verified_new' => Consumer::where('status','6')->whereIn('state_id',$state)->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','0')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
            'subsidy_pending_new' => Consumer::where('status','6')->whereIn('state_id',$state)->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','0')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
                'subsidy_done_new' => Consumer::where('status','6')->whereIn('state_id',$state)->where('inspector_status','10')->where('is_verified','2')->where('is_subsidy','1')->where('customer_type','new')->whereBetween('updated_at',[$from_date,$to_date])->count(),
        ];
      return $response;
    }
    
    
    
    public function getBeneficiaryDashboardData()
    {
        $response = [
            'SBP_interests_received'=>Consumer::where('beneficiary_id',Auth::id())->count(),
            'small_biogas_status'=>Consumer::where('beneficiary_id',Auth::id())->value('status_by_mnre'),
            'small_installer'=>Consumer::where('beneficiary_id',Auth::id())->value('installer_id'),
            'small_application_exist'=>Consumer::where('beneficiary_id',Auth::id())->first(),
            'MBP_upto10kw_intrests_received'=>mediumBiogasPlantBelow10KW::where('beneficiary_id',Auth::id())->count(),
            'below_biogas_status'=>mediumBiogasPlantBelow10KW::where('beneficiary_id',Auth::id())->value('status_by_mnre'),
              'below_installer'=>mediumBiogasPlantBelow10KW::where('beneficiary_id',Auth::id())->value('installer_id'),
            //'MBP_above10kw_intrests_received'=>mediumBiogasPlantAbove10KW::where('beneficiary_id',Auth::id())->count(),
            'MBP_above10kw_intrests_received'=>mediumBiogasPlantAbove10KW::where('beneficiary_id',Auth::id())->count(),
             'above_biogas_status'=>mediumBiogasPlantBelow10KW::where('beneficiary_id',Auth::id())->value('status_by_mnre'),
               'above_installer'=>mediumBiogasPlantAbove10KW::where('beneficiary_id',Auth::id())->value('installer_id'),
        ];

        return $response;
    }

    public function getApplicationActionReportData($from_date_action,$to_date_action,$state_id,$district_id)
    {
        $where='1=1 AND date(updated_at) BETWEEN "'.$from_date_action.'" AND "'.$to_date_action.'"';
        if($state_id!='all')
        {
            $where.=' AND state_id='.$state_id;
        }
        if($district_id!='')
        {
            $where.=' AND district_id='.$district_id;
        }
//where('status','6')->where('inspector_status', '<>', '10')
        $total_application=DB::select("select count(*) as count from consumers where sna_id!='' AND $where ");
        $installation=DB::select("select count(*) as count from consumers where status='6' AND inspector_status!='10' AND $where ");
        $inspection=DB::select("select count(*) as count from consumers where status='6' AND inspector_status='10' AND is_verified='0'AND $where ");
        $to_be_verified=DB::select("select count(*) as count from consumers where status='6' AND inspector_status='10' AND is_verified='1'AND $where ");
         $verified=DB::select("select count(*) as count from consumers where status='6' AND inspector_status='10' AND is_verified='2' AND $where ");
        $subsidy=DB::select("select count(*) as count from consumers where status='6' AND inspector_status='10' AND is_verified='2'AND $where ");

        $response = [
            'total_application'=>$total_application[0]->count,
            'instalation'=>$installation[0]->count,
            'inspection'=>$inspection[0]->count,
            'to_be_verified'=>$to_be_verified[0]->count,
            'verified'=>$verified[0]->count,
            'subsidy'=>$subsidy[0]->count,
        ];
        return $response;
    }
}