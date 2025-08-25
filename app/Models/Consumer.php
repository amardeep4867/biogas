<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\StateImplementingAgencyUser;
use DB,Auth;
class Consumer extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
                    'installer_id',
                    'consumer_id',
                    'consumer_old_id',
                    'customer_type',
                    'beneficiary_id',
                    'name',
                    'email',
                    'house_no',
                    'village',
                    'post',
                    'block',
                    'panchayat',
                    'localbody_type',
                    'ward_no',
                    'sub_district_id',
                    'district_id',
                    'state_id',
                    'type',
                    'phone',
                    'aadhar_no',
                    'category',
                    'slurry_filter_unit',
                    'cattle_available',
                    'number_of_cattle',
                    'toilet_linked',
                    'existing_biogas_plant',
                    'subsidy_availed',
                    'bank_loan',
                    'lpg_connection',
                    'purpose_biogas',
                    'feedback_code',
                    'feedback_remarks',
                    'comment',
                    'date_of_reg',
                    'picture',
                    'is_approved',
                    'final_submission',
                    'authorized',
                    'status',
                    'sna_remarks',
                    'mnre_remarks_by_sna',
                    'status_by_mnre',
                    'upload_file_by_mnre_report',
                    'remarks_by_mnre_report',
                    'created_at',
                    'updated_at',
                ];

                 public function __construct() {
       
    }

    public static function getAll($state = null, $status = null, $priority = null)
    {
        $query = self::select('consumers.*', 'states.name as state', 'installers.name as installer', 'installations.priority', 'installations.id as installationId')
                        ->join('states', 'states.code', 'consumers.state_id')            
                        ->leftjoin('installers', 'installers.id', 'consumers.installer_id')
                        ->leftjoin('installations', 'installations.consumer_id', 'consumers.id');
            //  dd($query);
        switch($status){
            case 'approved': $query->where('consumers.is_approved', 1); break;
            case 'rejected': $query->where('consumers.is_approved', 0); break;
            case 'pending': $query->whereNull('consumers.is_approved'); break;
        }
        

        if($priority)
            $query->where('installations.priority', $priority);

        if($state !== null)
            $query->where('consumers.state_id', $state);


        $query->orderby('consumers.updated_at', 'DESC');

        return $query->get();
        
    }

    public static function getById($state = null, $status = null, $id)
    {

        $query = self::select(
                        'consumers.*',
                        'sub_districts.name as sub_district',
                        'districts.name as district',
                        'states.name as state',
                        'blocks.name as block',
                        'villages.name as village',
                        'localbodies.localbody_name as panchayat',
                        'wards.ward_name as ward',
                        'installers.name as installer',
                        'installations.installer_id as installerId',
                        'installations.priority',
                        'installations.id as installationId'
                    )
                    ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                    ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                    ->leftjoin('states', 'states.code', 'consumers.state_id')
                    ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                    ->leftjoin('villages', 'villages.code', 'consumers.village')
                    ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                    ->leftjoin('wards','wards.code','consumers.ward_no')
                    ->leftjoin('installers', 'installers.id', 'consumers.installer_id')
                    ->leftjoin('installations', 'installations.consumer_id', 'consumers.id')
                    ->where('consumers.id', $id);
        if($status == 'approved'){
            $query->where('consumers.is_approved', 1);
        }

        if($state !== null){
            $query->where('consumers.state_id', $state);
        }
       
        return $query->first();
    }
    static function getSmallBiogasData($state = null,$month=null,$year=null,$status=null,$customer_type=null){

        $query = self::select('consumers.*','states.name as state_name')
                    ->join('states','states.code','consumers.state_id')
                    ->leftjoin('consumer_log','consumer_log.application_id','consumers.id');

        if($state!='')
            {
            $query->where('consumers.state_id',$state);
            } 
        switch($status){
            case 'No Action': $query->where('consumers.status', '0')->$query->orWhere('consumers.status', '')->where('consumers.inspector_status',''); break;
            case 'Installer Assigned': $query->where('consumers.status', '1')->where('consumers.inspector_status',''); break;
            case 'Cancelled by Installer': $query->where('consumers.status', '2')->where('consumers.inspector_status', ''); break;
            case 'Installation': $query->where('consumers.status','5')->where('consumers.inspector_status',''); break;
            case 'Assign Inspector': $query->where('consumers.status', '6')->where('consumers.inspector_status',''); break;
            case 'Inspector Assigned': $query->where('consumers.status', '6')->where('consumers.inspector_status', '7'); break;
            case 'Cancelled by Inspector': $query->where('consumers.status', '6')->where('consumers.inspector_status', '8'); break;
            case 'Installed and Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('customer_type','new')->where('consumers.is_verified','0'); break;
            // case 'To be Verified': $query->where('consumers.status', '6')->orwhere(function ($query){ $query->where('consumers.inspector_status',7);}); break;
            case 'To be Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','7')->where('customer_type','new'); break;
            // case 'Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2'); break;
            case 'Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2')->where('consumers.is_subsidy','0'); break;
            case 'Rejected': $query->where('consumers.status', '2')->orwhere('consumers.inspector_status','12')->where('customer_type','new'); break;
            case 'Rejected SNA': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','3'); break;
             case 'Subsidy Pending': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2')->where('consumers.is_subsidy','0'); break;
            case 'Subsidy Disbursed': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2')->where('consumers.is_subsidy','1'); break;
        } 
        $query->where('consumers.final_submission', '1');
        if($customer_type)
        {
            $query->where('consumers.customer_type', $customer_type);
        }  
        if($month!='' && $year!='')
        { 
            $query->whereYear('consumers.created_at', $year);
            $query->whereMonth('consumers.created_at', $month);
        } 
        $query->orderby('consumers.updated_at','DESC');
         $query->groupBy('consumers.id');
       return $query->get();  
    }
    static function getSmallBiogasDataSNA($month=null,$year=null,$status=null,$customer_type=null,$siaState=null){
        $user_state_id = $siaState;
        $user_id=Auth::user()->id;
        $query = self::select('consumers.*','states.name as state_name')
                    ->join('states','states.code','consumers.state_id')
                    ->leftjoin('consumer_log','consumer_log.application_id','consumers.id');

        switch($status){
            case 'No Action': $query->where('consumers.status', '0')->$query->orWhere('consumers.status', '')->where('consumers.inspector_status',''); break;
            case 'Installer Assigned': $query->where('consumers.status', '1')->where('consumers.inspector_status',''); break;
            case 'Cancelled by Installer': $query->where('consumers.status', '2')->where('consumers.inspector_status', ''); break;
            case 'Installation': $query->where('consumers.status','5')->where('consumers.inspector_status',''); break;
            case 'Assign Inspector': $query->where('consumers.status', '6')->where('consumers.inspector_status',''); break;
            case 'Inspector Assigned': $query->where('consumers.status', '6')->where('consumers.inspector_status', '7'); break;
            case 'Cancelled by Inspector': $query->where('consumers.status', '6')->where('consumers.inspector_status', '8'); break;
             case 'Installed and Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','0')->where('customer_type','new')->where('consumers.is_verified','0'); break;
            case 'To be Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','7'); break;
             case 'Verified': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2')->where('consumers.is_subsidy','0'); break;
             case 'Rejected': $query->where('consumers.status', '2')->orwhere('consumers.inspector_status','12')->where('customer_type','new'); break;
            case 'Rejected SNA': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','3'); break;
            case 'Subsidy Pending': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2')->where('consumers.is_subsidy','0'); break;
            case 'Subsidy Disbursed': $query->where('consumers.status', '6')->where('consumers.inspector_status','10')->where('consumers.is_verified','2')->where('consumers.is_subsidy','1'); break;
        } 
        $query->where('consumers.final_submission', '1');
        if($customer_type)
        {
            $query->where('consumers.customer_type', $customer_type);
        }  
        if($month!='' && $year!='')
        {
            $query->whereYear('consumers.created_at', $year);
            $query->whereMonth('consumers.created_at', $month);
        }      
        if(is_array($user_state_id))
            {
            $query->whereIn('consumers.state_id',$user_state_id);
            } 
        $query->orderby('consumers.updated_at','DESC');
         $query->groupBy('consumers.id');
       return $query->get(); 
    }
    static function getSmallBiogasDataOld($state = null, $status = null, $customer_type = null){
        $user_state_id = Auth::user()->state_id;
        $query = self::select('consumers.*','states.name as state_name')
                    ->leftjoin('states','states.code','consumers.state_id');
        switch($status){
            case '1': $query->where('consumers.status', 1); break;
            case '2': $query->where('consumers.status', 2); break;
            case '3': $query->where('consumers.status', 3); break;
            case '4': $query->where('consumers.status', 4); break;
            case '0': $query->where('consumers.status', 0); break;
        }
            $query->where('customer_type', 'old');
        if($state != '')
            { 
            $query->where('consumers.state_id', $state);
        }        
        if($user_state_id != '')
            { 
            $query->where('consumers.state_id', $user_state_id);
        }
         $query->where('consumers.state_id','!=',0);
        $query->orderby('consumers.updated_at', 'DESC');
        return  $query->get();    
    }
    public static function smallgetById($id){
        
        // $data=self::select('consumers.*','states.name as state_name','districts.name as district_name','sub_districts.name as sub_districts_name','blocks.name as blocks_name','villages.name as village_name'
        // ,'localbodies.localbody_name as localbody_name','wards.ward_name')
        // ->leftjoin('states','states.code','consumers.state_id')
        // ->leftjoin('districts','districts.code','consumers.district_id')
        // ->leftjoin('sub_districts','sub_districts.code','consumers.sub_district_id')
        // ->leftjoin('blocks','blocks.code','consumers.block')
        // ->leftjoin('villages','villages.code','consumers.village')
        // ->leftjoin('localbodies','localbodies.code','consumers.panchayat')
        // ->leftjoin('wards','wards.code','consumers.ward_no')
        // ->where('consumers.id',$id);
        $localbody_type = self::where('id',$id)->value('localbody_type');
        // return $data;

        if($localbody_type == 2){

            $data = self::select(
                'consumers.*',
                'state_dist_subdist_block_villages.state_name as state_name',
                'state_dist_subdist_block_villages.district_name as district_name',
                'state_dist_subdist_block_villages.subdistrict_name as sub_districts_name',
                // 'state_dist_subdist_block_villages.development_block_name as blocks_name',
                // 'state_dist_subdist_block_villages.village_name as village_name',
                'localbody_wards.local_body_name as localbody_name',
                'localbody_wards.ward_name as ward_name'
            )
            // ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.village_code', '=', 'consumers.village')
            ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.subdistrict_code', '=', 'consumers.sub_district_id')
            ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
            ->leftjoin('beneficiary', 'beneficiary.id', '=', 'consumers.beneficiary_id')
            ->where('consumers.id', $id);
        }else{
            $data = self::select(
                'consumers.*',
                'state_dist_subdist_block_villages.state_name as state_name',
                'state_dist_subdist_block_villages.district_name as district_name',
                'state_dist_subdist_block_villages.subdistrict_name as sub_districts_name',
                'state_dist_subdist_block_villages.development_block_name as blocks_name',
                'state_dist_subdist_block_villages.village_name as village_name',
                'state_dist_subdist_block_villages.localbody_name as localbody_name'
            )
            ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.village_code', '=', 'consumers.village')
            // ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.subdistrict_code', '=', 'consumers.sub_district_id')
            // ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
            ->leftjoin('beneficiary', 'beneficiary.id', '=', 'consumers.beneficiary_id')
            ->where('consumers.id', $id);
        }


        return $data->first();
    }
    public static function getBeneficiaryById($id){
          
        $localbody_type = self::where('id',$id)->value('localbody_type');
        // return $data;

        if($localbody_type == 2){

            $data = self::select(
                'consumers.*',
                'state_dist_subdist_block_villages.state_name as state_name',
                'state_dist_subdist_block_villages.district_name as district_name',
                'state_dist_subdist_block_villages.subdistrict_name as sub_districts_name',
                // 'state_dist_subdist_block_villages.development_block_name as blocks_name',
                // 'state_dist_subdist_block_villages.village_name as village_name',
                'localbody_wards.local_body_name as localbody_name',
                'localbody_wards.ward_name as ward_name'
            )
            // ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.village_code', '=', 'consumers.village')
            ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.subdistrict_code', '=', 'consumers.sub_district_id')
            ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
            ->leftjoin('beneficiary', 'beneficiary.id', '=', 'consumers.beneficiary_id')
            ->where('consumers.id', $id);
        }else{
            $data = self::select(
                'consumers.*',
                'state_dist_subdist_block_villages.state_name as state_name',
                'state_dist_subdist_block_villages.district_name as district_name',
                'state_dist_subdist_block_villages.subdistrict_name as sub_districts_name',
                'state_dist_subdist_block_villages.development_block_name as blocks_name',
                'state_dist_subdist_block_villages.village_name as village_name',
                'state_dist_subdist_block_villages.localbody_name as localbody_name'
            )
            ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.village_code', '=', 'consumers.village')
            // ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.subdistrict_code', '=', 'consumers.sub_district_id')
            // ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
            ->leftjoin('beneficiary', 'beneficiary.id', '=', 'consumers.beneficiary_id')
            ->where('consumers.id', $id);
        }

         return $data->first();
    }
    public static function getSmallBiogasDataReport($status = null,$from_date = null,$to_date = null){
       
        $user_state_id = Auth::user()->state_id;
          $user_id = Auth::user()->id;
        $query = self::select('consumers.*','installers.name as installer_name')->whereIn('consumers.status',[1,4]);
        $query->where('consumers.state_id',$user_state_id);
        $query->leftjoin('installers','installers.id','consumers.installer_id');
        switch($status){
            case '1': $query->where('consumers.status', 1); break;
            case '4': $query->where('consumers.status', 4); break;
        }
        if($from_date != '')
            { 
                $from_date =  date('Y-m-d',strtotime($from_date));
                $from_date=$from_date.' 00:00';
        }
     
        if($to_date != '')
            { 
             $to_date =  date('Y-m-d',strtotime($to_date));
             $to_date=$to_date.' 23:00';
             $query->whereBetween('consumers.updated_at',[$from_date,$to_date]);
        }
          $query->where('consumers.sna_id',$user_id);
      //  whereBetween
        $query->orderby('consumers.updated_at', 'DESC');
         return $query->get();
    }
    public static function getSmallBiogasDataReportMNRE($status = null,$from_date = null,$to_date = null){
        $user_state_id = Auth::user()->state_id;
        $query = self::select('consumers.*')->where('consumers.status',4);
        //$query->where('consumers.report_send_mnre',1);
        switch($status){
            case '1': $query->where('consumers.status', 1); break;
            case '4': $query->where('consumers.status', 4); break;
        }
        if($from_date != '')
            { 
                $from_date =  date('Y-m-d',strtotime($from_date));
               $from_date=$from_date.' 00:00';
               // $query->where('consumers.updated_at','>=',$from_date);
        }
        if($to_date != '')
            { 
                $to_date =  date('Y-m-d',strtotime($to_date));
             $to_date=$to_date.' 23:00';
           // $query->where('consumers.updated_at','<=',$to_date);

             $query->whereBetween('consumers.updated_at',[$from_date,$to_date]);
        }
      //  whereBetween
        $query->orderby('consumers.updated_at', 'DESC');
         return $query->get();
    }
    
    public static function getSmallBiogasDataReportPrivew($ids = null){
       $ids=explode(',',$ids);
      $data=self::select('consumers.*','states.name as state_name','districts.name as district_name','sub_districts.name as sub_districts_name','blocks.name as blocks_name','villages.name as village_name'
        ,'localbodies.localbody_name as localbody_name','wards.ward_name')
        ->leftjoin('states','states.code','consumers.state_id')
        ->leftjoin('districts','districts.code','consumers.district_id')
        ->leftjoin('sub_districts','sub_districts.code','consumers.sub_district_id')
        ->leftjoin('blocks','blocks.code','consumers.block')
        ->leftjoin('villages','villages.code','consumers.village')
        ->leftjoin('localbodies','localbodies.code','consumers.panchayat')
        ->leftjoin('wards','wards.code','consumers.ward_no')
        ->whereIn('consumers.id',$ids);
       return $data->get()->toArray();
    }
     public static function getSNAName($id) {
      
      if(Auth::user()->id==$id)   
      {
          return 'Self';
      }else{
  return StateImplementingAgencyUser::where('id',$id)->value('name');
 }
     }
     
}