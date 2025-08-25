<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Utils\Responder;
use App\Models\Installer;
use App\Models\Installation;
use App\Models\Consumer;
use App\Models\Beneficiary;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\BankDetail;
use App\Traits\General;
use App\Models\ConsumerBankDetails;
use App\Http\Resources\InstallationDetailsResource;
use App\Utils\FormValidator;
use App\Models\MaintenanceRegistry;
use App\Models\ConsumerLog;
use App\Models\MediumPlantBelowLog;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Models\Complain;
use App\Policies\ApiPolicy;
use App\Models\SiaStateMapping;
use App\Models\Notification;
use DB,Validator,Auth,Storage;

class BeneficiaryController extends Controller {

    use General;

    private $dir_path;

    public function __construct() {
        $this->responder = new Responder();
        $this->apiPolicy = new ApiPolicy();
    }

    public function addEditSmallBiogasForm(Request $request) {
        $headers = getallheaders();
        // $user_id = $headers['id'];
        $user_id = $request->header('id');

        $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'phone' => 'required|integer',
                    'category' => 'required',
                    'state_id' => 'required|numeric|min:0',
                    'district_id' => 'required|numeric|min:0',
                    'sub_district_id' => 'required|numeric|min:0',
                    'localbody_type' => 'required',
                    'village' => 'required|integer|min:0',                   
                    'post' => 'required|integer|min:0',
                    'house_no' => 'required',
                    'toilet_linked' => 'required|integer|min:0',
                    'bank_loan' => 'required',
                    'existing_biogas_plant' => 'required|integer|min:0',
                    'lpg_connection' => 'required',
                    'purpose_biogas' => 'required',
                    'slurry_filter_unit' => 'required',
                    'cattle_available' => 'required',
                    'BuffaloesBig' => 'required|integer|min:0',
                    'BuffaloesSmall' => 'required|integer|min:0',
                    'CowsBig' => 'required|integer|min:0',
                    'CowsSmall' => 'required|integer|min:0',
                    'application_id' => 'required|integer|min:0',
        ]);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $exists = Consumer::where('beneficiary_id', $user_id)->where('final_submission', 1)->first();

            if ($exists) {
                return $this->responder->makeResult(true, 1045, []);
            }

            if ($request->application_id) {
            $exist = Consumer::where('beneficiary_id',$user_id)->where('id',$request->application_id)->count();
            if ($exist!=1) {
                return $this->responder->makeResult(true, 1067, []);
            }
                $data = Consumer::find($request->application_id);
                $final_submission = Consumer::where('id', $request->application_id)->value('final_submission');
                $data->updated_at = date('y-m-d h:i');
                $massege = 1043;
                if (isset($request->final_submission) && $request->final_submission == 1) {
                    $data->final_submission = 1;
                    $final_submission=1;
                    $massege = 1044;
                     $auditData = array('action_type' => '2', 'description' => 'API: User Submited small plant biogas application','device'=>'Mobile API','user_id'=>$user_id,'user_type' => '6');
                          $this->auditTrail($auditData);
                }
            } else {
                $exists = Consumer::where('beneficiary_id', $user_id)->first();
                if ($exists) {
                    return $this->responder->makeResult(true, 1045, []);
                }
                $data = new Consumer();
                $massege = 1042;
                $final_submission = 0;
            }

            $cattles_details = [];
            $cattles_details['BuffaloesBig'] = $request->input('BuffaloesBig');
            $cattles_details['BuffaloesSmall'] = $request->input('BuffaloesSmall');
            $cattles_details['CowsBig'] = $request->input('CowsBig');
            $cattles_details['CowsSmall'] = $request->input('CowsSmall');

            $data->beneficiary_id = $user_id;
            $data->name = $request->input('name');
            $data->phone = $request->input('phone');
            $data->email = $request->input('email');
            $data->category = $request->input('category');
            $data->state_id = $request->input('state_id');
            $data->district_id = $request->input('district_id');
            $data->sub_district_id = $request->input('sub_district_id');
            $data->block = $request->input('block');
            $data->localbody_type = $request->input('localbody_type');
            $data->village = $request->input('village');
            $data->panchayat = $request->input('panchayat');
            $data->ward_no = $request->input('ward_no');
            $data->post = $request->input('post');
            $data->house_no = $request->input('house_no');
            $data->toilet_linked = $request->input('toilet_linked');
            $data->bank_loan = $request->input('bank_loan');
            $data->existing_biogas_plant = $request->input('existing_biogas_plant');
            $data->lpg_connection = $request->input('lpg_connection');
            $data->purpose_biogas = $request->input('purpose_biogas');
            $data->slurry_filter_unit = $request->input('slurry_filter_unit');
            $data->cattle_available = $request->input('cattle_available');
            $data->number_of_cattle = json_encode($cattles_details);
            $data->comment = $request->input('comment');
            $data->authorized = $request->input('authorized');
 	    $data->created_at = date('y-m-d h:i');
            $data->customer_type = 'new';
            $data->save();


            //notification 
                if($final_submission==1)
                {
                   // customer log
                   $this->ConsumerLog('0',$data->id,$data->beneficiary_id,0,0,0,0);
                   $state_id=$request->input('state_id');
                   $message='New Application No.:'.$data->consumer_id.' Submitted';
                   $siaIds=SiaStateMapping::select('sia_id')->where('state_id',$state_id)->get();
                   foreach($siaIds as $sia)
                   {
                    //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
                    Notification::notifications($message,$user_id,'6',$sia->sia_id,'2','3'); 
                    } 

                    // ---------send sms --------------------------------------
                    $currentDate = date('d/m/Y H:i:s');
                    $template_id = 1107175076047865136;
                    $message= "Your application $data->consumer_id has been successfully submitted to the implementing agency on $currentDate - MNRE-GOI";
                    $resMsg = $this->sms_dlt($request->input('phone'), $message, $template_id);
                }

            if (!$request->application_id) {

                $auditData = array('action_type' => '2', 'description' => 'API: User insert small plant biogas','device'=>'Mobile API','user_id'=>$user_id,'user_type' => '6');
                $this->auditTrail($auditData);
                $application_id = 'SBP/' . ($data->id) . '/' . date('Y');
                Consumer::where('id', $data->id)->update(['consumer_id' => $application_id]);
            }
            $response = ['application_id' => $data->id];
            return $this->responder->makeResult(true, $massege, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }

    function getSmallBiogasData(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validation = Validator::make($request->all(), ['application_id' => 'required']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());
            $id = $request->application_id;
            $localbody_type = Consumer::where('beneficiary_id', $user_id)->value('localbody_type');
            if ($localbody_type == 2) {        // for urban
                $data = Consumer::select(
                    'consumers.id',
                    'consumers.installer_assigned_date',
                    'consumers.consumer_id',
                    'consumers.name',
                    'consumers.email',
                    'consumers.category',
                    'consumers.house_no',
                    'consumers.phone',
                    'consumers.purpose_biogas',
                    'consumers.slurry_filter_unit',
                    'consumers.cattle_available',
                    'consumers.number_of_cattle',
                    'consumers.toilet_linked',
                    'consumers.existing_biogas_plant',
                    'consumers.bank_loan',
                    'consumers.lpg_connection',
                    'consumers.state_id',
                    'consumers.district_id',
                    'consumers.sub_district_id',
                    'consumers.block',
                    'consumers.village',
                    'consumers.localbody_type',
                    'consumers.panchayat',
                    'consumers.ward_no',
                    'consumers.post as post',
                    'consumers.installer_id as installer_id',
                    'consumers.installer_assigned_date as installer_assigned_date',
                    'consumers.beneficiary_id as beneficiary_id',
                    'consumers.comment',
                    'consumers.final_submission',
                    // 'sub_districts.name as sub_district_name',
                    // 'districts.name as district_name',
                    // 'states.name as state_name',
                    // 'blocks.name as block_name',
                    // 'villages.name as village_name',
                    // 'localbodies.localbody_name as panchayat_name',
                    // 'wards.ward_name as ward_name',
                    'state_dist_subdist_block_villages.state_name as state_name',
                    'state_dist_subdist_block_villages.district_name as district_name',
                    'state_dist_subdist_block_villages.subdistrict_name as sub_district_name',
                    // 'state_dist_subdist_block_villages.development_block_name as block_name',
                    // 'state_dist_subdist_block_villages.village_name as village_name',
                    'localbody_wards.local_body_name as panchayat_name',
                    'localbody_wards.ward_name as ward_name',
                    'consumers.post as postoffice',
                )
                // ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                // ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                // ->leftjoin('states', 'states.code', 'consumers.state_id')
                // ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                // ->leftjoin('villages', 'villages.code', 'consumers.village')
                // ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                // ->leftjoin('wards','wards.code','consumers.ward_no')
                ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.subdistrict_code', '=', 'consumers.sub_district_id')
                // ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.district_code', '=', 'consumers.district_id')
                ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
                ->where('consumers.id', $id);
            } else {                               // for rural
                $data = Consumer::select(
                    'consumers.id',
                    'consumers.installer_assigned_date',
                    'consumers.consumer_id',
                    'consumers.name',
                    'consumers.email',
                    'consumers.category',
                    'consumers.house_no',
                    'consumers.phone',
                    'consumers.purpose_biogas',
                    'consumers.slurry_filter_unit',
                    'consumers.cattle_available',
                    'consumers.number_of_cattle',
                    'consumers.toilet_linked',
                    'consumers.existing_biogas_plant',
                    'consumers.bank_loan',
                    'consumers.lpg_connection',
                    'consumers.state_id',
                    'consumers.district_id',
                    'consumers.sub_district_id',
                    'consumers.block',
                    'consumers.village',
                    'consumers.localbody_type',
                    'consumers.panchayat',
                    'consumers.ward_no',
                    'consumers.post as post',
                    'consumers.installer_id as installer_id',
                    'consumers.installer_assigned_date as installer_assigned_date',
                    'consumers.beneficiary_id as beneficiary_id',
                    'consumers.comment',
                    'consumers.final_submission',
                    // 'sub_districts.name as sub_district_name',
                    // 'districts.name as district_name',
                    // 'states.name as state_name',
                    // 'blocks.name as block_name',
                    // 'villages.name as village_name',
                    // 'localbodies.localbody_name as panchayat_name',
                    // 'wards.ward_name as ward_name',
                    'state_dist_subdist_block_villages.state_name as state_name',
                    'state_dist_subdist_block_villages.district_name as district_name',
                    'state_dist_subdist_block_villages.subdistrict_name as sub_district_name',
                    'state_dist_subdist_block_villages.development_block_name as block_name',
                    'state_dist_subdist_block_villages.village_name as village_name',
                    'state_dist_subdist_block_villages.localbody_name as panchayat_name',
                    // 'localbody_wards.ward_name as ward_name',
                    'consumers.post as postoffice',
                )
                // ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                // ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                // ->leftjoin('states', 'states.code', 'consumers.state_id')
                // ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                // ->leftjoin('villages', 'villages.code', 'consumers.village')
                // ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                // ->leftjoin('wards','wards.code','consumers.ward_no')
                ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.village_code', '=', 'consumers.village')
                // ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
                ->where('consumers.id', $id);
            }
        
        $data = $data->first();


            if ($data) {
                $response = [];
                $response['id'] = $data->id;
                $response['application_id'] = $data->consumer_id;
                $response['installer_id'] = $data->installer_id;
                $response['installer_assigned_date'] = $data->installer_assigned_date;
                $response['beneficiary_id'] = $data->beneficiary_id;
                $response['name'] = $data->name;
                $response['email'] = $data->email;
                $response['contact_number'] = $data->phone;
                $response['category'] = $data->category;
                $response['state_id'] = $data->state_id;
                $response['state_name'] = $data->state_name;
                $response['district_id'] = $data->district_id;
                $response['district_name'] = $data->district_name;
                $response['sub_district_id'] = $data->sub_district_id;
                $response['sub_district_name'] = $data->sub_district_name;
                $response['block'] = $data->block;
                 $response['block_name'] = $data->block_name;
                $response['localbody_type'] = $data->localbody_type;
                $response['village'] = $data->village;
                $response['village_name'] = $data->village_name;
                $response['panchayat'] = $data->panchayat;
                $response['panchayat_name'] = $data->panchayat_name;
                $response['ward_no'] = $data->ward_no;
                $response['ward_name'] = $data->ward_name;
                $response['post'] = $data->post;
                $response['house_no'] = $data->house_no;
                $response['toilet_linked'] = $data->toilet_linked;
                $response['existing_biogas_plant'] = $data->existing_biogas_plant;
                $response['bank_loan'] = $data->bank_loan;
                $response['lpg_connection'] = $data->lpg_connection;
                $response['purpose_biogas'] = $data->purpose_biogas;
                $response['slurry_filter_unit'] = $data->slurry_filter_unit;
                $response['cattle_available'] = $data->cattle_available;
                $cattles = json_decode($data->number_of_cattle);
                $response['BuffaloesBig'] = $cattles->BuffaloesBig;
                $response['BuffaloesSmall'] = $cattles->BuffaloesSmall;
                $response['CowsBig'] = $cattles->CowsBig;
                $response['CowsSmall'] = $cattles->CowsSmall;
                $response['comment'] = $data->comment;
                $response['final_submission'] = $data->final_submission;
                return $this->responder->makeResult(true, 1050, $response);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1049, $e->getMessage());
        }
    }

    function addEditMediumBelowForm(Request $request) {

        $headers = getallheaders();
        $user_id = $request->header('id');

        $validator = Validator::make($request->all(), [
                    'organization_name' => 'required',
                    'organization_address' => 'required',
                    'project_name' => 'required',
                    'project_address' => 'required',
                    'applications_details' => 'required',
                    'state_id' => 'required|numeric|min:0',
                    'district_id' => 'required|numeric|min:0',
                    'sub_district_id' => 'required|numeric|min:0',
                    'category' => 'required',
                    'capacity' => 'required|integer|min:0',
                    'project_cost' => 'required|integer|min:0',
                    'manufacturer_name' => 'required',
                    'required_daily_power' => 'required|integer|min:0',
                    'biogas_generation' => 'required|integer|min:0',
                    'no_of_plants' => 'required|integer|min:0',
                    'operational_hours' => 'required|integer|min:0',
                    'actual_cost' => 'required|integer|min:0',
                    'amount_of_cfa' => 'required|integer|min:0',
                    'undertaking' => 'required',
                    'plant_layout' => 'required',
                    'land_document' => 'required',
                    'bank_manadate_form' => 'required',
                    'no_adult' => 'required|integer|min:0',
                    'age' => 'required|integer|min:0',
                    'weight' => 'required|integer|min:0',
                    'authorized' => 'required',
                    'application_id' => 'required|integer|min:0',
        ]);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());
        try {
            $exists = mediumBiogasPlantBelow10KW::where('beneficiary_id', $user_id)->where('final_submission', 1)->first();
            if ($exists) {
                return $this->responder->makeResult(true, 1045, []);
            }
            if ($request->application_id) {
                $data = mediumBiogasPlantBelow10KW::find($request->application_id);
                $final_submission = mediumBiogasPlantBelow10KW::where('id', $request->application_id)->value('final_submission');
                $data->updated_date = date('y-m-d h:i');
                $massege = 1043;
                if (isset($request->final_submission) && $request->final_submission == 1) {
                    $data->final_submission = 1;
                    $massege = 1044;
                }
            } else {
                $exists = mediumBiogasPlantBelow10KW::where('beneficiary_id', $user_id)->first();
                if ($exists) {
                    return $this->responder->makeResult(true, 1045, []);
                }
                $data = new mediumBiogasPlantBelow10KW();
                $data->created_at = date('y-m-d h:i');
                $massege = 1042;
                $final_submission = 0;
            }

            $cattles_details = [];
            $cattles_details['no_adult'] = $request->input('no_adult');
            $cattles_details['age'] = $request->input('age');
            $cattles_details['weight'] = $request->input('weight');

            $data->beneficiary_id = $user_id;
            $data->organization_name = $request->input('organization_name');
            $data->organization_address = $request->input('organization_address');
            $data->project_name = $request->input('project_name');
            $data->project_address = $request->input('project_address');
            $data->applications_details = $request->input('applications_details');
            $data->state_id = $request->input('state_id');
            $data->district_id = $request->input('district_id');
            $data->sub_district_id = $request->input('sub_district_id');
            $data->category = $request->input('category');
            $data->capacity = $request->input('capacity');
            $data->cattles_details = json_encode($cattles_details);
            $data->other_sources = $request->input('other_sources');
            $data->manufacturer_name = $request->input('manufacturer_name');
            $data->required_daily_power = $request->input('required_daily_power');
            $data->biogas_generation = $request->input('biogas_generation');
            $data->no_of_plants = $request->input('no_of_plants');
            $data->operational_hours = $request->input('operational_hours');
            $data->actual_cost = $request->input('actual_cost');
            $data->project_cost = $request->input('project_cost');
            $data->amount_of_cfa = $request->input('amount_of_cfa');
            $data->authorized = $request->input('authorized');
            $data->undertaking = $request->input('undertaking');
            if ($request->input('caste_certificate') == 'sc' || $request->input('caste_certificate') == 'st') {
                $data->caste_certificate = $request->input('caste_certificate');
            } else {
                $data->caste_certificate = '';
            }
            $data->plant_layout = $request->input('plant_layout');
            $data->land_document = $request->input('land_document');
            $data->bank_manadate_form = $request->input('bank_manadate_form');
            $data->save();

            if (!$request->application_id) {
                $application_id = 'MBP/' . ($data->id) . '/' . date('Y');
                mediumBiogasPlantBelow10KW::where('id', $data->id)->update(['application_id' => $application_id]);
            }
            $response = ['application_id' => $data->id];
            return $this->responder->makeResult(true, $massege, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }

    function getMediumBelowBiogasData(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');
        // echo $docBaseUrl =url(Auth::getDefaultDriver().'/preview-docs/BioDocument/');
        // die;
        $path = 'http://10.153.73.99:81/biogas/beneficiary/preview-docs/BioDocument/';
        try {
            $validation = Validator::make($request->all(), ['application_id' => 'required']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());
            $id = $request->application_id;

            $data = mediumBiogasPlantBelow10KW::where('beneficiary_id', $user_id)->where('id', $id)->first();

            if ($data) {
                $response = [];
                $response['id'] = $data->id;
                $response['application_id'] = $data->application_id;
                $response['installer_id'] = $data->installer_id;
                $response['beneficiary_id'] = $data->beneficiary_id;
                $response['organization_name'] = $data->organization_name;
                $response['state_id'] = $data->state_id;
                $response['district_id'] = $data->district_id;
                $response['sub_district_id'] = $data->sub_district_id;
                $response['organization_address'] = $data->organization_address;
                $response['project_name'] = $data->project_name;
                $response['project_address'] = $data->project_address;
                $response['applications_details'] = $data->applications_details;
                $response['capacity'] = $data->capacity;
                $cattles = json_decode($data->cattles_details);
                $response['other_sources'] = $data->other_sources;
                $response['no_adult'] = $cattles->no_adult;
                $response['age'] = $cattles->age;
                $response['weight'] = $cattles->weight;
                $response['manufacturer_name'] = $data->manufacturer_name;
                $response['required_daily_power'] = $data->required_daily_power;
                $response['biogas_generation'] = $data->biogas_generation;
                $response['no_of_plants'] = $data->no_of_plants;
                $response['operational_hours'] = $data->operational_hours;
                $response['actual_cost'] = $data->actual_cost;
                $response['project_cost'] = $data->project_cost;
                $response['amount_of_cfa'] = $data->amount_of_cfa;
                $response['undertaking'] = $path . $data->undertaking;
                $response['category'] = $data->category;
                $response['caste_certificate'] = $path . $data->caste_certificate;
                $response['plant_layout'] = $path . $data->plant_layout;
                $response['land_document'] = $path . $data->land_document;
                $response['bank_manadate_form'] = $path . $data->bank_manadate_form;
                $response['final_submission'] = $data->final_submission;
                return $this->responder->makeResult(true, 1046, $response);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1049, []);
        }
    }

    public function getDashboardData(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');
        $response = [];
        $small_biogas = Consumer::where('beneficiary_id', $user_id)->first();
        $medium_below_biogas = mediumBiogasPlantBelow10KW::where('beneficiary_id', $user_id)->first();
        $medium_above_biogas = mediumBiogasPlantAbove10KW::where('beneficiary_id', $user_id)->first();
        $small_biogas_application_id = $SBP_interests_received = $small_biogas_final_submission = 0;
        $medium_below_application_id = $MBP_below10kw_intrests_received = $medium_below10kw_final_submission = 0;
        $medium_above_application_id = $MBP_above10kw_intrests_received = $medium_above10kw_final_submission = 0;
        
         $small_biogas_sna_review_required = $medium_below10kw_sna_review_required = $medium_above10kw_sna_review_required = 0;

        if ($small_biogas) {
            $small_biogas_application_id = $small_biogas->id;
            $SBP_interests_received = 1;

            if ($small_biogas->final_submission)
                $small_biogas_final_submission = 1;
            
             if ($small_biogas->beneficiary_update)
                $small_biogas_sna_review_required = 1;
        }
        if ($medium_below_biogas) {
            $medium_below_application_id = $medium_below_biogas->id;
            $MBP_below10kw_intrests_received = 1;

            if ($medium_below_biogas->final_submission)
                $medium_below10kw_final_submission = 1;
            
             if ($medium_below_biogas->beneficiary_update)
                $medium_below10kw_sna_review_required = 1;
        }
        if ($medium_above_biogas) {
            $medium_above_application_id = $medium_above_biogas->id;
            $MBP_above10kw_intrests_received = 1;

            if ($medium_above_biogas->final_submission)
                $medium_above10kw_final_submission = 1;
            
            if ($medium_above_biogas->beneficiary_update)
                $medium_above10kw_sna_review_required = 1;
        }

        try {
            if ($user_id) {
                $response = [
                    'SBP_interests_received' => $SBP_interests_received,
                    'MBP_below10kw_intrests_received' => $MBP_below10kw_intrests_received,
                    'MBP_above10kw_intrests_received' => $MBP_above10kw_intrests_received,
                    'small_biogas_application_id' => $small_biogas_application_id,
                    'medium_below_application_id' => $medium_below_application_id,
                    'medium_above_application_id' => $medium_above_application_id,
                    'small_biogas_final_submission' => $small_biogas_final_submission,
                    'medium_below10kw_final_submission' => $medium_below10kw_final_submission,
                    'medium_above10kw_final_submission' => $medium_above10kw_final_submission,                    
                     'small_biogas_sna_review_required' => $small_biogas_sna_review_required,
                     'medium_below10kw_sna_review_required' => $medium_below10kw_sna_review_required,
                     'medium_above10kw_sna_review_required' => $medium_above10kw_sna_review_required,
                ];
            }
            return $this->responder->makeResult(true, 1047, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }

    public function uploadFileww(Request $request) {
        $type = $request->input('type');

        if ($type == 'biogas-small') {
            $dir_path = 'systems\\BioDocument\\';
            Storage::disk('filestore')->makeDirectory($dir_path);
            if ($request->hasFile('filename')) {
                $file = $this->uploadFile($request->file('filename'), $dir_path);
                echo $file = $file['name'];
                die;
            }
        }
        die;
    }

    public function addEditMediumAboveForm(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');

        $validator = Validator::make($request->all(), [
                    'beneficiary_name' => 'required',
                    'beneficiary_address' => 'required',
                    'latitude' => 'required',
                    'longitude' => 'required',
                    'contact_number' => 'required',
                    'state_agency_name' => 'required',
                    'state_id' => 'required|numeric|min:0',
                    'district_id' => 'required|numeric|min:0',
                    'sub_district_id' => 'required|numeric|min:0',
                    'category' => 'required',
                    'generated_power' => 'required',
                    'required_biogas' => 'required',
                    'plant_size' => 'required',
                    'other_sources' => 'required',
                    'agricultural_waste' => 'required|integer|min:0',
                    'latrine_attached_no' => 'required|integer|min:0',
                    'users_no' => 'required|integer|min:0',
                    'land_for_plant' => 'required|integer|min:0',
                    'quantum_power' => 'required',
                    'engine_type' => 'required',
                    'engine_capacity' => 'required',
                    'plant_cost' => 'required',
                    'manure_management' => 'required',
                    'electricity_cost' => 'required',
                    'maintenance_funds' => 'required',
                    'mechanism_to_transfer' => 'required',
                    'project_information' => 'required',
                    'raw_material_file' => 'required',
                    'commissioning_procurement_detail' => 'required',
                    'power_documents' => 'required',
                    'biogas_engine_file' => 'required',
                    'project_funding' => 'required',
                    'undertaking_nodal_ajency' => 'required',
                    'undertaking' => 'required',
                    'caste_certificate' => 'required',
                    'plant_layout' => 'required',
                    'land_document' => 'required',
                    'bank_manadate_form' => 'required',
                    'adults' => 'required|integer|min:0',
                    'small' => 'required|integer|min:0',
                    'dug_in_kg' => 'required|integer|min:0',
                    'application_id' => 'required|integer|min:0',
                    'final_submission' => 'required|integer|min:0',
        ]);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $exists = mediumBiogasPlantAbove10KW::where('beneficiary_id', $user_id)->where('final_submission', 1)->first();

            if ($exists) {
                return $this->responder->makeResult(true, 1045, []);
            }

            if ($request->application_id) {
                $data = mediumBiogasPlantAbove10KW::find($request->application_id);
                $final_submission = mediumBiogasPlantAbove10KW::where('id', $request->application_id)->value('final_submission');
                $data->updated_at = date('y-m-d h:i');
                $massege = 1043;
                if (isset($request->final_submission) && $request->final_submission == 1) {
                    $data->final_submission = 1;
                    $massege = 1044;
                }
            } else {
                $exists = mediumBiogasPlantAbove10KW::where('beneficiary_id', $user_id)->first();
                if ($exists) {
                    return $this->responder->makeResult(true, 1045, []);
                }
                $data = new mediumBiogasPlantAbove10KW();
                $data->created_at = date('y-m-d h:i');
                $massege = 1042;
                $final_submission = 0;
            }
            $cattles_details = [];
            $cattles_details['adults'] = $request->input('adults');
            $cattles_details['small'] = $request->input('small');
            $cattles_details['dug_in_kg'] = $request->input('dug_in_kg');
            $data->beneficiary_id = $user_id;
            $data->beneficiary_name = $request->input('beneficiary_name');
            $data->beneficiary_address = $request->input('beneficiary_address');
            $data->latitude = $request->input('latitude');
            $data->longitude = $request->input('longitude');
            $data->contact_number = $request->input('contact_number');
            $data->state_agency_name = $request->input('state_agency_name');
            $data->state_id = $request->input('state_id');
            $data->district_id = $request->input('district_id');
            $data->sub_district_id = $request->input('sub_district_id');
            $data->category = $request->input('category');
            $data->generated_power = $request->input('generated_power');
            $data->required_biogas = $request->input('required_biogas');
            $data->plant_size = $request->input('plant_size');
            $data->other_sources = $request->input('other_sources');
            $data->agricultural_waste = $request->input('agricultural_waste');
            $data->latrine_attached_no = $request->input('latrine_attached_no');
            $data->users_no = $request->input('users_no');
            $data->land_for_plant = $request->input('land_for_plant');
            $data->quantum_power = $request->input('quantum_power');
            $data->engine_type = $request->input('engine_type');
            $data->engine_capacity = $request->input('engine_capacity');
            $data->plant_cost = $request->input('plant_cost');
            $data->manure_management = $request->input('manure_management');
            $data->electricity_cost = $request->input('electricity_cost');
            $data->cattles = json_encode($cattles_details);
            $data->maintenance_funds = $request->input('maintenance_funds');
            $data->mechanism_to_transfer = $request->input('mechanism_to_transfer');
            $data->project_information = $request->input('project_information');
            $data->authorize = 1;
            $data->raw_material_file = $request->input('raw_material_file');
            $data->commissioning_procurement_detail = $request->input('commissioning_procurement_detail');
            $data->power_documents = $request->input('power_documents');
            $data->biogas_engine_file = $request->input('biogas_engine_file');
            $data->project_funding = $request->input('project_funding');
            $data->undertaking_nodal_ajency = $request->input('undertaking_nodal_ajency');
            $data->undertaking = $request->input('undertaking');
            $data->caste_certificate = $request->input('caste_certificate');
            $data->plant_layout = $request->input('plant_layout');
            $data->land_document = $request->input('land_document');
            $data->bank_manadate_form = $request->input('bank_manadate_form');
            $data->save();

            if (!$request->application_id) {
                $application_id = 'MBP/' . ($data->id) . '/' . date('Y');
                mediumBiogasPlantAbove10KW::where('id', $data->id)->update(['application_id' => $application_id]);
            }
            $response = ['application_id' => $data->id];
            return $this->responder->makeResult(true, $massege, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }

    public function getMediumAboveBiogasData(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');
        $path = url('beneficiary/preview-docs/BiogasAbove10KW/');

        try {
            $validation = Validator::make($request->all(), ['application_id' => 'required|integer']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());
            $id = $request->application_id;

            $data = mediumBiogasPlantAbove10KW::where('beneficiary_id', $user_id)->where('id', $id)->first();

            if ($data) {
                $response = [];
                $response['id'] = $data->id;
                $response['application_id'] = $data->application_id;
                $response['installer_id'] = $data->installer_id;
                $response['beneficiary_id'] = $data->beneficiary_id;
                $response['beneficiary_name'] = $data->beneficiary_name;
                $response['beneficiary_address'] = $data->beneficiary_address;
                $response['latitude'] = $data->latitude;
                $response['longitude'] = $data->longitude;
                $response['contact_number'] = $data->contact_number;
                $response['state_agency_name'] = $data->state_agency_name;
                $response['state_id'] = $data->state_id;
                $response['district_id'] = $data->district_id;
                $response['sub_district_id'] = $data->sub_district_id;
                $response['category'] = $data->category;
                $response['required_biogas'] = $data->required_biogas;
                $response['generated_power'] = $data->generated_power;
                $response['plant_size'] = $data->plant_size;
                $cattles = json_decode($data->cattles);
                $response['other_sources'] = $data->other_sources;
                $response['adults'] = $cattles->adults;
                $response['small'] = $cattles->small;
                $response['dug_in_kg'] = $cattles->dug_in_kg;
                $response['agricultural_waste'] = $data->agricultural_waste;
                $response['latrine_attached_no'] = $data->latrine_attached_no;
                $response['users_no'] = $data->users_no;
                $response['quantum_power'] = $data->quantum_power;
                $response['engine_type'] = $data->engine_type;
                $response['engine_capacity'] = $data->engine_capacity;
                $response['plant_cost'] = $data->plant_cost;
                $response['manure_management'] = $data->manure_management;
                $response['electricity_cost'] = $data->electricity_cost;
                $response['maintenance_funds'] = $data->maintenance_funds;
                $response['mechanism_to_transfer'] = $data->mechanism_to_transfer;
                $response['project_information'] = $data->project_information;
                $response['raw_material_file'] = $path . '/' . $data->raw_material_file;
                $response['commissioning_procurement_detail'] = $path . '/' . $data->commissioning_procurement_detail;
                $response['power_documents'] = $path . '/' . $data->power_documents;
                $response['biogas_engine_file'] = $path . '/' . $data->biogas_engine_file;
                $response['project_funding'] = $path . '/' . $data->project_funding;
                $response['undertaking_nodal_ajency'] = $path . $data->undertaking_nodal_ajency;
                $response['undertaking'] = $path . '/' . $data->undertaking;
                $response['caste_certificate'] = $path . '/' . $data->caste_certificate;
                $response['plant_layout'] = $path . '/' . $data->plant_layout;
                $response['land_document'] = $path . '/' . $data->land_document;
                $response['bank_manadate_form'] = $path . '/' . $data->bank_manadate_form;
                $response['final_submission'] = $data->final_submission;
                return $this->responder->makeResult(true, 1046, $response);
            } else {
                return $this->responder->makeResult(false, 1049, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1049, []);
        }
    }

    // public function getTrackApplication(Request $request) {
    //     $headers = getallheaders();
    //     $user_id = $request->header('id');
    //     $biogas_type = $request->input('biogas_type');
    //     $arr = [];
    //     $arr['application_no'] = '';
    //     $arr['submitted_application'] = '';
    //     $arr['sna_review'] = '';
    //     $arr['inprincipal_approval'] = '';
    //     $arr['sna_remarks'] = '';
    //     $arr['inprincipal_remarks'] = '';
    //     $arr['installer_assigned_date'] = '';
    //     try {
    //         $validation = Validator::make($request->all(), ['biogas_type' => 'required|in:smallBiogas,mediumBelowBiogas,mediumAboveBiogas']);
    //         if ($validation->fails())
    //             return $this->responder->makeResult(true, 1007, $validation->errors());

    //         if ($biogas_type == 'smallBiogas') {
    //             $data = Consumer::where('beneficiary_id', $user_id)->where('final_submission', 1)->first();

    //             if ($data) {
    //                 $datalogSNA = ConsumerLog::where('application_id', $data->id)->where('status', 1)->latest('updated_at')->first();
    //                 $datalogMNRE = ConsumerLog::where('application_id', $data->id)->where('status_by_mnre', 1)->latest('updated_at')->first();
    //                 $arr['application_no'] = $data->consumer_id ?? '';
    //                 $arr['submitted_application'] = $data->created_at ?? '';
    //                 $arr['sna_review'] = $datalogSNA->updated_at ?? '';
    //                 $arr['inprincipal_approval'] = $datalogMNRE->updated_at ?? '';
    //                 $arr['sna_remarks'] = $datalogSNA->sna_remarks ?? '';
    //                 $arr['inprincipal_remarks'] = $datalogMNRE->remarks_by_mnre_report ?? '';
    //                 $arr['installer_assigned_date'] = $data->installer_assigned_date ?? '';
    //             }
    //         }
    //         if ($biogas_type == 'mediumBelowBiogas') {
    //             $data = mediumBiogasPlantBelow10KW::where('beneficiary_id', $user_id)->where('final_submission', 1)->first();

    //             if ($data) {
    //                 $datalogSNA = MediumPlantBelowLog::where('application_id', $data->id)->where('status', 1)->latest('updated_at')->first();
    //                 $datalogMNRE = MediumPlantBelowLog::where('application_id', $data->id)->where('status_by_mnre', 1)->latest('updated_at')->first();
    //                 $arr['application_no'] = $data->application_id ?? '';
    //                 $arr['submitted_application'] = $data->created_at ?? '';
    //                 $arr['sna_review'] = $datalogSNA->updated_at ?? '';
    //                 $arr['inprincipal_approval'] = $datalogMNRE->updated_at ?? '';
    //                 $arr['sna_remarks'] = $datalogSNA->sna_remarks ?? '';
    //                 $arr['inprincipal_remarks'] = $datalogMNRE->remarks_by_mnre_report ?? '';
    //                 $arr['installer_assigned_date'] = $data->installer_assigned_date ?? '';
    //             }
    //         }

    //         if ($biogas_type == 'mediumAboveBiogas') {
    //             $data = mediumBiogasPlantAbove10KW::where('beneficiary_id', $user_id)->where('final_submission', 1)->first();

    //             if ($data) {
    //                 $datalogSNA = MediumBiogasPlantAbove10KWLog::where('application_id', $data->id)->where('status', 1)->latest('updated_at')->first();
    //                 $datalogMNRE = MediumBiogasPlantAbove10KWLog::where('application_id', $data->id)->where('status_by_mnre', 1)->latest('updated_at')->first();
    //                 $arr['application_no'] = $data->application_id ?? '';
    //                 $arr['submitted_application'] = $data->created_at ?? '';
    //                 $arr['sna_review'] = $datalogSNA->updated_at ?? '';
    //                 $arr['inprincipal_approval'] = $datalogMNRE->updated_at ?? '';
    //                 $arr['sna_remarks'] = $datalogSNA->sna_remarks ?? '';
    //                 $arr['inprincipal_remarks'] = $datalogMNRE->remarks_by_mnre_report ?? '';
    //                 $arr['installer_assigned_date'] = $data->installer_assigned_date ?? '';
    //             }
    //         }
    //         return $this->responder->makeResult(true, 1051, $arr);
    //     } catch (\Exception $e) {
    //         return $this->responder->makeResult(false, 1001, []);
    //     }
    // }
public function getTrackApplication(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');
        $biogas_type = $request->input('biogas_type');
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

        try {
            $validation = Validator::make($request->all(), ['biogas_type' => 'required|in:smallBiogas,mediumBelowBiogas,mediumAboveBiogas']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());

            if ($biogas_type == 'smallBiogas') {
            $data=Consumer::where('beneficiary_id',$user_id)->where('final_submission',1)->first();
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
       
       
        foreach($datalogs as $datalog) 
        {
           if($datalog->action==1) 
           {
             $arr['installer_assigned']=date('d-m-Y',strtotime($datalog->action_date));
          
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
                }
            return $this->responder->makeResult(true, 1051, $arr);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function getPartialApprovedSmallBiogasSNA(Request $request) {
        $headers = getallheaders();
        $user_id = $request->header('id');

        $application_id = $request->input('application_id');
        $response = [];
        try {
            $request['user_id'] = $user_id;
            $validation = Validator::make($request->all(), ['application_id' => 'required|integer|exists:consumers,id', 'user_id' => 'required|integer|exists:consumers,beneficiary_id']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());
            ///////////////////////////
            $data = Consumer::where('beneficiary_id', $user_id)->where('id', $application_id)->first();
            if ($data) {
                $response['smalldata']['id'] = $data->id;
                $response['smalldata']['application_id'] = $data->consumer_id;
                $response['smalldata']['installer_id'] = $data->installer_id;
                $response['smalldata']['installer_assigned_date'] = $data->installer_assigned_date;
                $response['smalldata']['beneficiary_id'] = $data->beneficiary_id;
                $response['smalldata']['name'] = $data->name;
                $response['smalldata']['email'] = $data->email;
                $response['smalldata']['contact_number'] = $data->phone;
                $response['smalldata']['category'] = $data->category;
                $response['smalldata']['state_id'] = $data->state_id;
                $response['smalldata']['district_id'] = $data->district_id;
                $response['smalldata']['sub_district_id'] = $data->sub_district_id;
                $response['smalldata']['block'] = $data->block;
                $response['smalldata']['localbody_type'] = $data->localbody_type;
                $response['smalldata']['village'] = $data->village;
                $response['smalldata']['panchayat'] = $data->panchayat;
                $response['smalldata']['ward_no'] = $data->ward_no;
                $response['smalldata']['post'] = $data->post;
                $response['smalldata']['house_no'] = $data->house_no;
                $response['smalldata']['toilet_linked'] = $data->toilet_linked;
                $response['smalldata']['existing_biogas_plant'] = $data->existing_biogas_plant;
                $response['smalldata']['bank_loan'] = $data->bank_loan;
                $response['smalldata']['lpg_connection'] = $data->lpg_connection;
                $response['smalldata']['purpose_biogas'] = $data->purpose_biogas;
                $response['smalldata']['slurry_filter_unit'] = $data->slurry_filter_unit;
                $response['smalldata']['cattle_available'] = $data->cattle_available;
                $cattles = json_decode($data->number_of_cattle);
                $response['smalldata']['BuffaloesBig'] = $cattles->BuffaloesBig;
                $response['smalldata']['BuffaloesSmall'] = $cattles->BuffaloesSmall;
                $response['smalldata']['CowsBig'] = $cattles->CowsBig;
                $response['smalldata']['CowsSmall'] = $cattles->CowsSmall;
                $response['smalldata']['comment'] = $data->comment;
                $response['smalldata']['final_submission'] = $data->final_submission;

                if ($data->beneficiary_update == 0) {
                    $logdata = ConsumerLog::select('*')->where('application_id', $application_id)->where('status', 2)->latest()->first();
                    if ($logdata) {
                        $response['logdata']['name'] = $logdata->name;
                        $response['logdata']['phone'] = $logdata->phone;
                        $response['logdata']['email'] = $logdata->email;
                        $response['logdata']['category'] = $logdata->category;
                        $response['logdata']['state_id'] = $logdata->state_id;
                        $response['logdata']['district_id'] = $logdata->district_id;
                        $response['logdata']['sub_district_id'] = $logdata->sub_district_id;
                        $response['logdata']['block'] = $logdata->block;
                        $response['logdata']['village'] = $logdata->village;
                        $response['logdata']['localbody_type'] = $logdata->localbody_type;
                        $response['logdata']['panchayat'] = $logdata->panchayat;
                        $response['logdata']['ward_no'] = $logdata->ward_no;
                        $response['logdata']['house_no'] = $logdata->house_no;
                        $response['logdata']['post'] = $logdata->post;
                        $response['logdata']['toilet_linked'] = $logdata->toilet_linked;
                        $response['logdata']['existing_biogas_plant'] = $logdata->existing_biogas_plant;
                        $response['logdata']['bank_loan'] = $logdata->bank_loan;
                        $response['logdata']['slurry_filter_unit'] = $logdata->slurry_filter_unit; 
                        $response['logdata']['cattle_available'] = $logdata->cattle_available;
                        $response['logdata']['number_of_cattles'] = $logdata->number_of_cattles;

                        return $this->responder->makeResult(true, 1053, $response);
                    } else {
                        return $this->responder->makeResult(true, 1054, []);
                    }
                } else {
                    return $this->responder->makeResult(false, 1054, []);
                }
            } else {
                return $this->responder->makeResult(false, 1001, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
public function addEditBankDetail(Request $request){

   $headers = getallheaders();
   $user_id = $request->header('id'); 
   try {
    $validator = Validator::make($request->all(), [
        'full_name' => 'nullable|max:50|regex:/^[a-zA-Z ]+$/u',
        'bank_name' => 'nullable|max:50|regex:/^[a-zA-Z ]+$/u',
        'branch_address' => 'nullable',
        'bank_account_no' => 'nullable|integer',
        'account_seeded_to_aadhar' => 'nullable|in:Yes,No',
        'ifsc_code' => 'nullable',
    ]);

    if ($validator->fails())
        return $this->responder->makeResult(true, 1007, $validator->errors());


    $bankDetails=BankDetail::where('beneficiary_id',$user_id)->first();

    if($bankDetails) {
        $bank = BankDetail::find($bankDetails->id);
    }
    else {
        $bank = new BankDetail();
        $bank->beneficiary_id=$user_id;
        $bank->user_type='beneficiary';
    }
    $bank->bank_user_name=$request->input('full_name');
    $bank->bank_name=$request->input('bank_name');
    $bank->branch_address=$request->input('branch_address');
    $bank->bank_account_no=$request->input('bank_account_no');
    $bank->account_seeded_to_aadhar=$request->input('account_seeded_to_aadhar');
    $bank->ifsc_code=$request->input('ifsc_code');
    $bank->save();
    return $this->responder->makeResult(true,1064,[]);
} catch (\Exception $e) {
    return $this->responder->makeResult(false, 1001, $e->getMessage());
}
}
public function getBankDetail(Request $request){
   $headers = getallheaders();
   $user_id = $request->header('id'); 
   try {
       $bankDetails=BankDetail::where('beneficiary_id',$user_id)->first();
       if($bankDetails) {
        $response=[];
        $response['full_name']=$bankDetails->bank_user_name;
        $response['bank_name']=$bankDetails->bank_name;
        $response['branch_address']=$bankDetails->branch_address;
        $response['bank_account_no']=$bankDetails->bank_account_no;
        $response['account_seeded_to_aadhar']=$bankDetails->account_seeded_to_aadhar;
        $response['ifsc_code']=$bankDetails->ifsc_code;
        return $this->responder->makeResult(true,1065,$response);
    }
    else {
       return $this->responder->makeResult(true,1054,[]);
   }
} catch (\Exception $e) {
    return $this->responder->makeResult(false, 1001, $e->getMessage());
}
}
public function getComplainList(Request $request){
  $headers = getallheaders();
  $user_id = $request->header('id'); 
   try {
    $response=[];
       $complains=Complain::where('beneficiary_id',$user_id)->get();
       foreach($complains as $key=>$complain)
       {
        $response[$key]['complain_id']=$complain->id;
        $response[$key]['application_id']=$complain->application_id;
        $response[$key]['application_no']=$complain->application_no;
        //$response[$key]['biogas_type']=$complain->biogas_type;
        // $response[$key]['beneficiary_id']=$complain->beneficiary_id;
        // $response[$key]['installer_id']=$complain->installer_id;
        // $response[$key]['complain_date']=$complain->complain_date;
        // $response[$key]['working_status']=$complain->working_status;
        // $response[$key]['complain_reasons']=$complain->complain_reasons;
        //$response[$key]['issue_comment']=$complain->issue_comment;
       // $response[$key]['complain_type']=$complain->complain_type;
        $response[$key]['site_visit_date_time']=$complain->site_visit_date_time;
        //$response[$key]['contact_number']=$complain->contact_number;
        //$response[$key]['comments']=$complain->comments;
       }
        return $this->responder->makeResult(true,1086,$response);
      
} catch (\Exception $e) {
    return $this->responder->makeResult(false, 1001, $e->getMessage());
} 
}
public function addComplain(Request $request){
    $headers = getallheaders();
     $user_id = $request->header('id');


   try{ 
  $validator = Validator::make($request->all(), [
                'working_status' => 'required|in:1,2',
                'complain_reasons' => 'required|in:1,2,3,4',
                "issue_comment" => 'required_if:complain_reasons,==,4',
                'complain_type' => 'required|in:1,2',
                'site_visit_date' => 'required|date',
                'site_visit_time' => 'required|date_format:H:i:s',
                'contact_number' => 'required|digits:10',
                    ],
                    ['working_status.in'=>'please choose working status: Working,Non Working',
                    'complain_reasons.in'=>'please choose Complain Reason: Burner related,PIPE related,Digestor related,Other',
                    'complain_type.in'=>'please choose Complain Type: Urgent,Normal',
                    'issue_comment.required_if'=>'please enter complain reasons other comment',
                    ]);
   if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

   $consumer=Consumer::select('id as application_id','consumer_id as application_no','installer_id')->where('beneficiary_id',$user_id)->first();
            if($consumer)
            {
            $complain=new Complain();
            $complain->application_id=$consumer->application_id;
            $complain->application_no=$consumer->application_no;
            $complain->installer_id=$consumer->installer_id;
            $complain->biogas_type='1';
            $complain->beneficiary_id=$user_id;
            $complain->complain_date=date('Y-m-d');
            $complain->working_status=$request->input('working_status');
            $complain->complain_reasons=$request->input('complain_reasons');
            if($request->input('complain_reasons')==4)
            {
            $complain->issue_comment=$request->input('issue_comment');
            }
            $complain->complain_type=$request->input('complain_type');
            $complain->site_visit_date_time=$request->input('site_visit_date').' '.$request->input('site_visit_time');
            $complain->contact_number=$request->input('contact_number');
            $complain->comments=$request->input('comments');
            $complain->save(); 
             return $this->responder->makeResult(true, 1083,[]);
         }else{
            return $this->responder->makeResult(true, 1084,[]);
         }
            }
    catch(\Exception $e){
        return $this->responder->makeResult(false, 1001, $e->getMessage());
    } 
}
public function getComplainDetail(Request $request){
  $headers = getallheaders();
  $user_id = $request->header('id'); 
   try {

 $validation = Validator::make($request->all(), ['complain_id' => 'required|integer|exists:complains,id']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());
        $response=[];
       $complain=Complain::where('id',$request->complain_id)->where('beneficiary_id',$user_id)->first();
      
      if(!$complain)
      {
        return $this->responder->makeResult(true,1067,$response);
      }
        $workingStatus=Config::get('constants.working_status');
        $complainReasons=Config::get('constants.complain_reasons');
        $complainType=Config::get('constants.complain_type');
        $response['complain_id']=$complain->id;
        $response['application_id']=$complain->application_id;
        $response['application_no']=$complain->application_no;
        $response['biogas_type']=$complain->biogas_type;
        $response['beneficiary_id']=$complain->beneficiary_id;
        $response['installer_id']=$complain->installer_id;
        $response['complain_date']=$complain->complain_date;
        $response['working_status']=$workingStatus[$complain->working_status];
        $response['complain_reasons']=$complainReasons[$complain->complain_reasons];
        if($complain->complain_reasons==4)
        {
        $response['issue_comment']=$complain->issue_comment;
        }
       $response['complain_type']=$complainType[$complain->complain_type];
        $response['site_visit_date_time']=$complain->site_visit_date_time;
        $response['contact_number']=$complain->contact_number;
        $response['comments']=$complain->comments;
        return $this->responder->makeResult(true,1087,$response);
} catch (\Exception $e) {
    return $this->responder->makeResult(false, 1001, $e->getMessage());
} 
}
}
