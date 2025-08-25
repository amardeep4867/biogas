<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use App\Models\SubDistrict;
use App\Traits\General;
use App\Utils\Responder;
use App\Models\BiogasModel;
use App\Models\InstallationCapacity;
use App\Models\InstallationStatus;
use App\Models\State;
use App\Models\District;
use App\Models\Block;
use App\Models\Ward;
use App\Models\Village;
use App\Models\Panchayat;
use App\Models\Feedback;
use App\Policies\ApiPolicy;
use App\Http\Resources\InspectionDetailsResource;
use Illuminate\Support\Facades\Validator;
use Config,DB,Auth,Storage;

class GeneralController extends Controller
{
    use General;    
    private $dir_path;
    public function __construct(){
        $this->responder = new Responder();
        $this->apiPolicy = new ApiPolicy();
    }

    public function getMetaData(Request $request)
    {
        try{
            $biogasModel = new BiogasModel();
            $models = $biogasModel->getAllBiogasModels();
            $installationCapacity = new InstallationCapacity();
            $capacities = $installationCapacity->getAllInstallationCapacities();
            $installationStatus = new InstallationStatus();
            $statuses = $installationStatus->getAllStatuses();

            $result = [
                'biogas_models' => $models,
                'installation_capacities' => $capacities,
                'categories' => Config::get('constants.categories'),
                'priorities' => Config::get('constants.priority'),
                'slurries' => Config::get('constants.slurries'),
                'bank_account_types' => Config::get('constants.bank_account_types'),
                'statuses' => $statuses
            ];
            return $this->responder->makeResult(true, 1015, $result);
        }
        catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getDocument($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
        $dir_path = 'systems/'.base64_decode($consumerId).'/'.base64_decode($folder);
        $dir_path = empty($maintenanceRegistryCode) ? $dir_path.'/'.base64_decode($file) : $dir_path.'/'.base64_decode($maintenanceRegistryCode).'/'.base64_decode($file);
        return Storage::disk('filestore')->download($dir_path);
    }
    public function getImages($imagePath)
    {
        $dir_path = base64_decode($imagePath);
        return Response::download($dir_path);
    }
     public function getStates()
    {
        try {
            // $states = state::select('code as state_id', 'name as state_name')->get();
            $states = DB::table('state_dist_sub_dist_vill_local_body')->select('state_code as state_id','state_name as state_name')
        ->groupBy('state_id')->get();
            if ($states)
                return $this->responder->makeResult(true, 1027, $states);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getDistricts(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), ['state_id' => 'required']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, []);
            // $states = District::select('code as district_id', 'state_code as state_id', 'name as district_name')->where('state_code', $request->state_id)->get();
            $states = DB::table('state_dist_sub_dist_vill_local_body')->select('district_code as district_id','state_code as state_id','district_name as district_name')
            ->where('state_code', $request->state_id)->groupBy('district_id')->get();
            if ($states)
                return $this->responder->makeResult(true, 1028, $states);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getSubDistricts(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), ['district_id' => 'required']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, []);
            // $subdistricts = SubDistrict::select('code as id', 'name')->where('district_code', $request->district_id)->get();
            $subdistricts = DB::table('state_dist_sub_dist_vill_local_body')->select('sub_district_code as id','sub_district_name as name')
            ->where('district_code', $request->district_id)->groupBy('sub_district_code')->get();
            if ($subdistricts)
                return $this->responder->makeResult(true, 1033, $subdistricts);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getBlocks(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), ['district_id' => 'required']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, []);
            // $blocks = Block::select('code as id', 'name')->where('district_code', $request->district_id)->get();
            $blocks = DB::table('state_dist_subdist_block_villages')->select('development_block_code as id','development_block_name as name')
            ->where('district_code', $request->district_id)->groupBy('development_block_code')->orderBy('name')->get();
            if ($blocks)
                return $this->responder->makeResult(true, 1034, $blocks);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getVillages(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), ['panchayat_id' => 'required']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, []);
            // $villages = Village::select('code as id', 'name')->where('sub_district_code', $request->sub_district_id)->get();
            $villages = DB::table('state_dist_subdist_block_villages')->select('village_code as id','village_name as name')
            ->where('localbody_code', $request->panchayat_id)->groupBy('village_code')->orderBy('name')->get();
            if ($villages)
                return $this->responder->makeResult(true, 1035, $villages);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getLocalbodyType(Request $request){
      try{         
            $localbodies=[['id'=>'1','name'=>'RURAL'],['id'=>'2','name'=>'URBAN']];
            if($localbodies)
                return $this->responder->makeResult(true, 1036, $localbodies);
        }
        catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }  
    }
     public function getCategories(Request $request){
      try{      
         $categories=Config::get('constants.categories');         
            if($categories)
                return $this->responder->makeResult(true, 1037, $categories);
        }
        catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }  
    }
    public function getPanchayat(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), ['state_id' => 'required', 'block_id' => 'required', 'localbody_type_id' => 'required']);

            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());

            // $panchayat = Panchayat::select('code as id', 'localbody_name as name')->where('state_code', $request->state_id)->where('district_code', $request->sub_district_id)->where('localbody_type', $request->localbody_type_id)->get();
            if($request->localbody_type_id == 2){
                // return 1;
                $panchayat = DB::table('urban_localbodies')->select('ulb_code as id','ulb_name as name')
                ->where('district_code', $request->district_id)->where('id','!=', 0)->groupBy('ulb_code')->orderBy('name')->get();
            }else{
                // return 1;
                $panchayat = DB::table('state_dist_subdist_block_villages')->select('localbody_code as id','localbody_name as name')
                ->where('development_block_code', $request->block_id)->where('localbody_code','!=', 0)->groupBy('localbody_code')->orderBy('name')->get();
            }
            
            if ($panchayat)
                return $this->responder->makeResult(true, 1038, $panchayat);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getWard(Request $request)
    {
        try {
            $validation = Validator::make($request->all(), ['localbody_id' => 'required']);

            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());

            // $ward = Ward::select('code as id', 'ward_name as name')->where('localbody_code', $request->localbody_type_id)->orderby('ward_name')->get();
            $ward = DB::table('localbody_wards')->select('ward_code as id','ward_name as name')
                ->where('local_body_code', $request->localbody_id)->groupBy('ward_code')->get();
            if ($ward)
                return $this->responder->makeResult(true, 1040, $ward);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getPurpose(Request $request){
      try{      
         $purpose=Config::get('constants.biogas_purpose');         
            if($purpose)
                return $this->responder->makeResult(true, 1039, $purpose);
        }
        catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }  
    }
    public function uploadFileBiogas(Request $request){

    $validation = Validator::make($request->all(), ['filename' => 'required','folder_name' => 'required']);

            if($validation->fails())
                return $this->responder->makeResult(true, 1007,$validation->errors());  
                       
         
         $folder_name=$request->input('folder_name'); 
         $old_file=$request->input('old_file');  
         try{
            $destinationPath = storage_path('documents/systems/'.$folder_name.'/');
                if(file_exists($destinationPath.$old_file)){
                    @unlink($destinationPath.$old_file);
                }
           $dir_path = 'systems\\'.$folder_name.'\\';   
                Storage::disk('filestore')->makeDirectory($dir_path);
                if($request->hasFile('filename')){
                    $file= $this->uploadFile($request->file('filename'), $dir_path);
                   $response['file_name']=$file['name'];
                    return $this->responder->makeResult(true, 1048, $response);                   
                }
       }
        catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function feedback(Request $request){
       {               
                $validator = Validator::make($request->all(), [                   
                'name'=>'required|regex:/^[a-zA-Z ]+$/u',
                'contact_no'=>'required|max:10|min:10',
                'email'=>'required|email',
                'type'=>'required|integer|gt:0|lt:4',
                'message'=>'required|regex:/^[a-zA-Z.,_ ]+$/u',
    ], [
              'type.gt'=>'Please Select Valid Type',  
              'type.lt'=>'Please Select Valid Type', 
              'message.regex'=>'Please character use only captial letter,small letter,comma,space,underscore and dot',   
            ]);
    
    if($validator->fails())
        return $this->responder->makeResult(true, 1007, $validator->errors()); 
        
            try {
                $data = new Feedback();
                $data->name = $request->input('name');
                $data->contact_no =$request->input('contact_no'); 
                $data->email =$request->input('email'); 
                $data->type = $request->input('type');
                $data->message =trim($request->input('message'));
                $data->create_by = 1;
                $isSaved = $data->save();
                if($isSaved){
                  return $this->responder->makeResult(true, 1052,[]);
                }
            } catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }
        }  
    }
    public function getBiogasCompletionForm(Request $request){
      try{ 
          $biogas_completion_form=url('public/downloadables/biogas_completion_form.pdf');
               
            if($biogas_completion_form)
                return $this->responder->makeResult(true, 1078, $biogas_completion_form);
        }
        catch(\Exception $e){
            return $this->responder->makeResult(false, 1001, []);
        }  
    }
    public function workingStatus(Request $request)
{
    try{      
       $working_status=Config::get('constants.working_status');         
       if($working_status)
        return $this->responder->makeResult(true, 1079, $working_status);
}
catch(\Exception $e){
    return $this->responder->makeResult(false, 1001, []);
}  
}
 public function complainReasons(Request $request)
{
    try{      
       $complain_reasons=Config::get('constants.complain_reasons');         
       if($complain_reasons)
        return $this->responder->makeResult(true, 1080, $complain_reasons);
}
catch(\Exception $e){
    return $this->responder->makeResult(false, 1001, []);
}  
}
public function complainType(Request $request)
{
    try{      
       

       if($complain_type)
        return $this->responder->makeResult(true, 1081, $complain_type);
}
catch(\Exception $e){
    return $this->responder->makeResult(false, 1001, []);
}  
}
public function biogasType(Request $request)
{
    try{      
       $biogas_type=Config::get('constants.biogas_type');         
       if($biogas_type)
        return $this->responder->makeResult(true, 1082, $biogas_type);
}
catch(\Exception $e){
    return $this->responder->makeResult(false, 1001, []);
}  
}
public function getPrerequisitesComplainModules(Request $request){
     try{      
       $complain_modules_type=Config::get('constants.complain_modules_type'); 
       if($complain_modules_type)
        return $this->responder->makeResult(true, 1085, $complain_modules_type);
}
catch(\Exception $e){
    return $this->responder->makeResult(false, 1001, []);
}  
}
}
