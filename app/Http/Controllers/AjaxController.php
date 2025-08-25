<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Traits\General;
use App\Models\District;
use App\Models\SubDistrict;
use App\Models\Installation;
use App\Models\Consumer;
use App\Models\Block;
use App\Models\Village;
use App\Models\Panchayat;
use App\Models\Ward;
use App\Models\ConsumerBankDetails;
use Illuminate\Http\Request;
use Hash;

use Session, DB, Storage;

class AjaxController extends Controller
{
    use General;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if(Session::token() !== $request->header('X-CSRF-TOKEN'))
                abort(419);
            return $next($request);
        });
    }

    public function getDistrictsByState($state)
    {
        //echo $state;die;
        // $districts = District::getDistictByState($state);
        $districts = DB::table('state_dist_sub_dist_vill_local_body')->select('district_code','district_name')
        ->where('state_code', $state)->where('district_code','!=',0)->groupBy('district_code')->orderBy('district_name')->get();
        return $districts;
    }

    public function getSubDistrictsByDistrict($district)
    {
        // $subdistricts = SubDistrict::getSubDistictByDistrict($district);
        $subdistricts = DB::table('state_dist_sub_dist_vill_local_body')->select('sub_district_code as code','sub_district_name as name')->where('district_code',$district)
        ->groupBy('sub_district_name')->get();
        return $subdistricts;
    }
//Added By Ekta
public function getBlockByDistricts($district)
    {
        // $block = Block::getBlockByDistict($district);
        $block = DB::table('state_dist_subdist_block_villages')->select('development_block_code as code','development_block_name as name')
        ->where('district_code', $district)->where('development_block_code','!=',0)->groupBy('code')->orderBy('name')->get();
        return $block;
    }
    public function getVillageBySubDistict($panchayat_id)
    {
        // $village = Village::getVillagesBySubDisticts($subdistict);
        $village = DB::table('state_dist_subdist_block_villages')->select('village_code as code','village_name as name')
        ->where('localbody_code', $panchayat_id)->groupBy('village_code')->orderBy('name')->get();
        return $village;
    }



    //added by ekta 8/23/2022
    
    public function getpanchayatByState($localbody_id, $distBlock_id )
    {      
        // $panchayat= Panchayat::getPanchayatsBystates($panchayat_id,$state_id,$district_id,$sub_district_id);
        
       
        if($localbody_id == 2){  // for municipality
            $panchayat = DB::table('urban_localbodies')->select('ulb_code as code','ulb_name as localbody_name')
            ->where('district_code', $distBlock_id)->groupBy('code')->orderBy('localbody_name')->get();
            // $panchayat = $panchayat->where('village_category', 'Urban')->get();
        }else{  // for panchayats
            $panchayat = DB::table('state_dist_subdist_block_villages')->select('localbody_code as code','localbody_name as localbody_name')
            ->where('development_block_code', $distBlock_id)->where('localbody_code','!=',0)->groupBy('code')->orderBy('localbody_name')->get();
            // $panchayat = $panchayat->get();
        }

        return $panchayat;
    }
    public function getwardByPanchayat($localbody_code)
    {
        // $ward= Ward::getwardByPanchayats($localbody_code);
        $ward = DB::table('localbody_wards')->select('ward_code as code','ward_name','ward_number')
        ->where('local_body_code', $localbody_code)->groupBy('code')->orderBy('ward_number')->get();
        return $ward;
    }
    
//Added By Ekta
    public function fetchSubDistrictsByVillage($village)
    {
        $subdistricts = SubDistrict::getSubDistictByVillage($village);
        return $subdistricts;
    }

    public function fetchDistrictBySubDiscrict($subDistrict)
    {
        
        $districts = District::getDistictBySubDistrict($subDistrict);
        return $districts;
    }

    public function fetchStateByDiscrict($district)
    {
        $states = State::getStateByDistrict($district);
        return $states;
    }
    
    
    public function setOrEditPriority($systemId, $priority)
    {
        try {
            $isUpdated = Installation::where('id', $systemId)->update(['priority' => $priority]);
            if($isUpdated)
                return 'SUCCESS';
            else
                return 'FAILED';
        } 
        catch (\Throwable $th) {
            return $th;
        }
    }

    public function addEditSystem(Request $request)
    {
        try {
            Installation::where('id', $request->systemId)->update([
                'installation_status' => 3,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'construction_start_date' => date('Y-m-d', strtotime($request->construction_start_date)),
                'completion_date' => date('Y-m-d', strtotime($request->completion_date)),
                'biogas_model' => $request->biogas_model,
                'capacity' => $request->capacity,
                'onm_routines_schedule' => date('Y-m-d', strtotime($request->onm_routines_schedule)),
                'agreement_date' => date('Y-m-d', strtotime($request->agreement_date)),
                'toilet_status' => $request->toilet_status,
            ]);

            $dir_path = 'systems\\'.$request->consumerId.'\\installation\\';
            Storage::disk('filestore')->makeDirectory($dir_path);

            $bankDetails = [
                'bank_name' => $request->bank_name,
                'branch_address' => $request->branch_address,
                'account_no' => $request->account_no,
                'account_type' => $request->account_type,
                'ifsc_code' => $request->ifsc_code,
                'branch_code' => $request->branch_code,
                'micr_code' => $request->micr_code,
            ];

            if($request->hasFile('bank_passbook')){
                $bankDetails['bank_passbook'] = json_encode($this->uploadFile($request->file('bank_passbook'), $dir_path));
            }

            $consumerId = Consumer::where('consumer_id', $request->consumerId)->value('id');
            if(ConsumerBankDetails::where('consumer_id', $consumerId)->first())
                ConsumerBankDetails::where('consumer_id', $consumerId)->update($bankDetails);
            else {
                $bankDetails['consumer_id'] = $consumerId;
                ConsumerBankDetails::create($bankDetails);
            }

            return $request->systemId;
        } 
        catch (\Exception $e) {
            return $e;
        }
    }
   public function cleanTextPassword(Request $request){
    
    $type=$request->get('type');
    if($type=='change_password')
    {        
       $current_password = Hash::make($request->get('current_password')).'UCP'.base64_encode($request->get('current_password'));
      
       $new_password = Hash::make($request->get('new_password')).'UNP'.base64_encode($request->get('new_password'));
       $new_password_confirmation = Hash::make($request->get('new_password_confirmation')).'UNPC'.base64_encode($request->get('new_password_confirmation'));
       return response()->json(['current_password'=>$current_password,'new_password'=>$new_password,'new_password_confirmation'=>$new_password_confirmation], 200);
    }
    elseif($type=='createmnre')
    {  
        $name=$request->get('name');
        $password=$request->get('password'); 
        $valid="";
        if ( (strpos($password,$name) !== false)  ) {
         $valid='Password not match as well as name';
     }
         if(!$this->passwordPolicyTest($password)){
        $valid = 'Failed strong password policy!,Password should be taken atleast 2 uppercase, atleast 1 lowercase,atleast 1 digit,atleast 2 special characters';
        // /*************************Audit Trail Start**********************************/
        // $auditData = array('action_type'=>'1','description'=>' MNRE User Test password Policy  ','user_type'=>'1');
        // $this->auditTrail($auditData);
        // /*************************Audit Trail Start**********************************/
    }
        $enc_password = Hash::make($password);
        return response()->json(['valid'=>$valid,'password'=>$enc_password], 200);
    }
    elseif($type=='installer')
    {  
        $aadhar_no=$request->get('aadhar_no');
        $aadhar_no = $this->generateRandomStringPassword(14).base64_encode($request->get('aadhar_no')).$this->generateRandomStringPassword(5);       
        return response()->json(['aadhar_no'=>$aadhar_no], 200);
    }    
    else{ 
         echo $this->generateRandomStringPassword(14).base64_encode($request->get('password')).$this->generateRandomStringPassword(5); 
       die;
    }
   }
}