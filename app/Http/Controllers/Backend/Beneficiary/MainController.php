<?php

namespace App\Http\Controllers\Backend\Beneficiary;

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
use App\Models\Notification;
use App\Models\StateImplementingAgencyUser;
use App\Models\SiaStateMapping;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Models\MediumPlantBelowLog;
use Illuminate\Http\Request;
use App\Models\Installer;
use App\Models\ConsumerLog;
use App\Models\BankDetail;

use Auth, DB,
    Storage,
    Validator,
    Session;

class MainController extends Controller
{

    //
    use General;

    public function __construct()
    {
        $this->emailSmsNotifications = new EmailSmsNotifications();
    }

    public function index()
    {
        $id = Auth::id();
        Beneficiary::where('id', $id)->update(['otp' => rand(111111, 99999999)]);
        $dashboard = new Dashboard();
        $data = $dashboard->getBeneficiaryDashboardData();
        //Audit Start//
        $massege = 'Beneficiary view dashboard';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '6');
        $this->auditTrail($auditData);
        //Audit End//
        return view('backend.beneficiary.dashboard', compact('data'));
    }

    public function smallBiogasPlants(Request $request)
    {

        if ($request->isMethod('post')) {

            $validatedData = $request->validate([
                'name' => 'required',
                'phone' => 'required|min:10',
                'category' => 'required',
                'state_id' => 'required',
                'district_id' => 'required',
                'sub_district_id' => 'required',
                // 'village' => 'required',
                'localbody_type' => 'required',
                //'panchayat' => 'required',
                // 'post' => 'required',
                'toilet_linked' => 'required',
                'existing_biogas_plant' => 'required',
                'slurry_filter_unit' => 'required',
                'purpose_biogas' => 'required',
                'authorized' => 'required',
                'number_of_cattles.*' => 'required_if:cattle_available,1',
            ], [
                'number_of_cattles.*.required' => 'This fields are required',
            ]);
            try {
                if ($request->editId) {
                    $data = Consumer::find($request->editId);
                } else {
                    $data = new Consumer();
                }
                $final_submission = 0;
                $massege = "Details Saved Successfuly";

                if (isset($request->final_submission) && $request->final_submission == "Final Submission") {
                    $final_submission = 1;

                    $massege = "Application Submitted";
                }
                $data->beneficiary_id = Auth::id();
                $data->name = $request->input('name');
                $data->phone = $request->input('phone');
                $data->email = $request->input('email');
                $data->category = $request->input('category');
                $data->state_id = $request->input('state_id');
                $data->district_id = $request->input('district_id');
                $data->sub_district_id = $request->input('sub_district_id');
                $data->block = $request->input('block');
                $data->village = $request->input('village');
                $data->localbody_type = $request->input('localbody_type');
                if ($request->input('localbody_type') == 1) {
                    $data->panchayat = $request->input('panchayat');
                    $data->post = $request->input('post_rural');
                    $data->house_no = $request->input('house_no_rural');
                } else {
                    $data->panchayat = $request->input('municipality');
                    $data->post = $request->input('post');
                    $data->house_no = $request->input('house_no');
                }
                $data->ward_no = $request->input('ward_no');
                // $data->post = $request->input('post');
                // $data->house_no = $request->input('house_no');
                $data->toilet_linked = $request->input('toilet_linked');
                $data->existing_biogas_plant = $request->input('existing_biogas_plant');
                $data->slurry_filter_unit = $request->input('slurry_filter_unit');
                $data->bank_loan = $request->input('bank_loan');
                $data->lpg_connection = $request->input('lpg_connection');
                $data->purpose_biogas = $request->input('purpose_biogas');
                $data->cattle_available = $request->input('cattle_available');
                $data->number_of_cattle = json_encode($request->input('number_of_cattles'));
                $data->comment = $request->input('comment');
                $data->final_submission = $final_submission;
                $data->customer_type = 'new';
                $data->sna_remarks = 'NA';
                // $data->mnre_remarks_by_sna = 'NA';
                $data->authorized = $request->input('authorized');
                $data->created_at = date('y-m-d h:i');
                $data->save();

                //notification 
                if ($final_submission == 1) {
                    // customer log
                    $this->ConsumerLog('0', $data->id, $data->beneficiary_id, 0, 0, 0, 0);
                    $state_id = $request->input('state_id');
                    $message = 'New Application No.:' . $data->consumer_id . ' Submitted';
                    $siaIds = SiaStateMapping::select('sia_id')->where('state_id', $state_id)->get();
                    foreach ($siaIds as $sia) {
                        //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
                        Notification::notifications($message, Auth::id(), '6', $sia->sia_id, '2', '3');
                    }

                     // ---------send sms --------------------------------------
                    $currentDate = date('d/m/Y H:i:s');
                    $template_id = 1107175076047865136;
                    $message= "Your application $data->consumer_id has been successfully submitted to the implementing agency on $currentDate - MNRE-GOI";
                    $resMsg = $this->sms_dlt($request->input('phone'), $message, $template_id);
                }

                $application_id = 'SBP/' . ($data->id) . '/' . date('Y');
                if (!$request->final_submission) {
                    Consumer::where('id', $data->id)->update(['consumer_id' => $application_id]);
                }
                $auditData = array('action_type' => '2', 'description' => $massege, 'user_type' => '0');
                $this->auditTrail($auditData);
                return redirect()->back()->with("message", $massege);
            } catch (\Throwable $th) {
                dd($th->getMessage());
            }
        }
        $consumer = array();
        $data = Consumer::select('*')->where('beneficiary_id', Auth::id())->first();
        if ($data) {
            if ($data->final_submission == 1) {
                $editable = 'disabled';
                $consumer = Consumer::getBeneficiaryById($data->id);
                $consumer['number_of_cattles'] = json_decode($consumer->number_of_cattle, true);
                $sna_name = Consumer::getSNAName($data->sna_id);
                //Audit Start//
                $auditData = array('action_type' => '1', 'description' => 'Beneficiary Small Application View', 'user_type' => '6');
                $this->auditTrail($auditData);
                //Audit End//
                return view('backend.beneficiary.SBPPreview', compact('consumer', 'sna_name'));
            }
            $consumer = $data;
            $consumer['number_of_cattles'] = json_decode($consumer->number_of_cattle, true);
        }
        //Audit Start//
        $auditData = array('action_type' => '2', 'description' => 'Beneficiary Small Application Submitted', 'user_type' => '6');
        $this->auditTrail($auditData);
        //Audit End//
        // $states = State::orderby("name")->get();
        // $sub_districts = SubDistrict::orderby("name")->get();

        $states = DB::table('state_dist_sub_dist_vill_local_body')->select('state_code as code', 'state_name as name')
            ->groupBy('state_code')->orderBy('state_name')->get();
        // return $states;
        $sub_districts = DB::table('state_dist_subdist_block_villages')->select('subdistrict_code as code', 'subdistrict_name as name')
            ->groupBy('subdistrict_code')->orderBy('name')->get();
        return view('backend.beneficiary.smallBiogasPlants', compact('states', 'sub_districts', 'consumer'));
    }

    public function mediumBiogasPlantsBelow10KW(Request $request)
    {

        if ($request->isMethod('post')) {
            // dd($request);

            $validatedData = $request->validate([
                'organization_name' => 'required|max:50',
                'organization_address' => 'required |regex:/(^[-0-9A-Za-z.,\/ ]+$)/',
                'project_name' => 'required|max:50',
                'project_address' => 'required |regex:/(^[-0-9A-Za-z.,\/ ]+$)/',
                'applications_details' => 'required',
                'state_id' => 'required',
                'district_id' => 'required',
                'sub_district_id' => 'required',
                'capacity' => 'required',
                'category' => 'required',
                //'cattles_details'=>'required',
                'other_sources' => 'required',
                'manufacturer_name' => 'required',
                'required_daily_power' => 'required',
                'biogas_generation' => 'required',
                'no_of_plants' => 'required',
                'operational_hours' => 'required',
                'actual_cost' => 'required|numeric|min:0|digits_between:1,12',
                'project_cost' => 'required|numeric|min:0|digits_between:1,12',
                'amount_of_cfa' => 'required|numeric|min:0|digits_between:1,15',
                'undertaking' => 'required_if:editId,0|mimes:pdf|max:1024',
                'land_document' => 'required_if:editId,0|mimes:pdf|max:1024',
                'plant_layout' => 'required_if:editId,0|mimes:pdf|max:1024',
                'bank_manadate_form' => 'required_if:editId,0|mimes:pdf|max:1024',
                'authorized' => 'required',
                //'cattles_details.*' => 'required',
                'cattles_details.*' => 'required',
            ], [
                'organization_address.regex' => 'Special Character not allowed',
                'project_address.regex' => 'Special Character not allowed',
                'organization_name.max' => 'Organization name must be less then 50 Characters',
                'project_name.max' => 'Organization name must be less then 50 Characters',
                'cattles_details.required' => 'Cattles Details - Adult,Age and Weight',
                'undertaking.mimes' => 'Only PDF format is allowed',
                'land_document.mimes' => 'Only PDF format is allowed',
                'plant_layout.mimes' => 'Only PDF format is allowed',
                'bank_manadate_form.mimes' => 'Only PDF format is allowed',
                'undertaking.required_if' => 'Please upload undertaking',
                'land_document.required_if' => 'Please upload land document',
                'plant_layout.required_if' => 'Please upload plant layout',
                'bank_manadate_form.required_if' => 'Please upload bank manadate form',
                'cattles_details.*.required' => 'This fields are required',
                'other_sources.required' => 'This fields are required'
            ]);

            try {
                if ($request->editId) {
                    $data = mediumBiogasPlantBelow10KW::find($request->editId);
                } else {
                    $data = new mediumBiogasPlantBelow10KW();
                    $data->created_at = date('y-m-d h:i');
                }
                $final_submission = 0;
                $massege = "Details Saved Successfuly";
                if (isset($request->final_submission) && $request->final_submission == "Final Submission") {
                    $final_submission = 1;
                    $massege = "Application Submitted";
                }
                $data->beneficiary_id = Auth::id();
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
                $data->cattles_details = json_encode($request->input('cattles_details'));
                $data->other_sources = $request->input('other_sources');
                $data->manufacturer_name = $request->input('manufacturer_name');
                $data->required_daily_power = $request->input('required_daily_power');
                $data->biogas_generation = $request->input('biogas_generation');
                $data->no_of_plants = $request->input('no_of_plants');
                $data->operational_hours = $request->input('operational_hours');
                $data->actual_cost = $request->input('actual_cost');
                $data->project_cost = $request->input('project_cost');
                $data->amount_of_cfa = $request->input('amount_of_cfa');
                $data->final_submission = $final_submission;
                $data->authorized = $request->input('authorized');
                //dd($data);

                $dir_path = 'systems\\BioDocument\\';
                Storage::disk('filestore')->makeDirectory($dir_path);
                if ($request->hasFile('undertaking')) {
                    $file = $this->uploadFile($request->file('undertaking'), $dir_path);
                    $data->undertaking = $file['name'];
                }

                if ($request->hasFile('caste_certificate')) {
                    $file = $this->uploadFile($request->file('caste_certificate'), $dir_path);
                    $data->caste_certificate = $file['name'];
                }
                if ($request->hasFile('plant_layout')) {
                    $file = $this->uploadFile($request->file('plant_layout'), $dir_path);
                    $data->plant_layout = $file['name'];
                }
                if ($request->hasFile('land_document')) {
                    $file = $this->uploadFile($request->file('land_document'), $dir_path);
                    $data->land_document = $file['name'];
                }
                if ($request->hasFile('bank_manadate_form')) {
                    $file = $this->uploadFile($request->file('bank_manadate_form'), $dir_path);
                    $data->bank_manadate_form = $file['name'];
                }

                $data->save();

                $application_id = 'MBP/' . ($data->id) . '/' . date('Y');
                mediumBiogasPlantBelow10KW::where('id', $data->id)->update(['application_id' => $application_id]);
                $auditData = array('action_type' => '2', 'description' => $massege, 'user_type' => '0');
                $this->auditTrail($auditData);
                // dd($data);
                return redirect()->back()->with("message", $massege);
                // return redirect('/mediumBiogasPlants')->with('message', 'User Details Submitted');
            } catch (\Throwable $th) {

                dd($th->getMessage());
            }
        }
        $consumer = array();
        $data = mediumBiogasPlantBelow10KW::select('*')->where('beneficiary_id', Auth::id())->first();
        if ($data) {
            if ($data->final_submission == 1) {
                $editable = 'disabled';
                $consumer = mediumBiogasPlantBelow10KW::getById($data->id);
                $consumer['cattles_details'] = json_decode($consumer->cattles_details, true);

                //dd($consumer);
                return view('backend.beneficiary.MBPPreviewupto10kw', compact('consumer'));
            }
            $consumer = $data;

            //dd($consumer);
            $consumer['cattles_details'] = json_decode($consumer->cattles_details, true);
        }

        $auditData = array('action_type' => '1', 'description' => 'User Visit mediumBiogasPlants1 form', 'user_type' => '0');
        $this->auditTrail($auditData);
        $states = State::orderby("name")->get();
        $districts = [];
        $subDistrict = [];
        if (isset($consumer->district_id)) {
            $districts = District::where('state_code', $consumer->state_id)->orderby("name")->get();
            $subDistrict = SubDistrict::where('district_code', $consumer->district_id)->orderby("name")->get();
        }
        return view('backend.beneficiary.upto10KWMediumPlant', compact('consumer', 'states', 'districts', 'subDistrict'));
    }

    public function mediumBiogasPlantsAbove10KW(Request $request)
    {
        if ($request->isMethod('post')) {
            //dd($request);
            $validatedData = $request->validate(
                [
                    'beneficiary_name' => 'required|max:50',
                    'beneficiary_address' => 'required |regex:/(^[-0-9A-Za-z.,\/ ]+$)/',
                    'latitude' => 'required',
                    'longitude' => 'required',
                    'contact_number' => 'required',
                    'state_agency_name' => 'required',
                    'state_id' => 'required',
                    'district_id' => 'required',
                    'sub_district_id' => 'required',
                    'category' => 'required',
                    'generated_power' => 'required',
                    'required_biogas' => 'required',
                    'plant_size' => 'required',
                    'cattles' => 'required',
                    'other_sources' => 'required',
                    'agricultural_waste' => 'required',
                    'raw_material_file' => 'required_if:editId,0|mimes:pdf',
                    'latrine_attached_no' => 'required',
                    'users_no' => 'required',
                    'land_for_plant' => 'required',
                    'commissioning_procurement_detail' => 'required_if:editId,0|mimes:pdf',
                    'quantum_power' => 'required',
                    'power_documents' => 'required_if:editId,0|mimes:pdf',
                    'engine_type' => 'required',
                    'engine_capacity' => 'required',
                    'biogas_engine_file' => 'required_if:editId,0|mimes:pdf',
                    'plant_cost' => 'required',
                    'manure_management' => 'required',
                    'electricity_cost' => 'required',
                    'project_funding' => 'required_if:editId,0|mimes:pdf',
                    'maintenance_funds' => 'required',
                    'undertaking_nodal_ajency' => 'required_if:editId,0|mimes:pdf',
                    'mechanism_to_transfer' => 'required',
                    'project_information' => 'required',
                    'undertaking' => 'required_if:editId,0|mimes:pdf',
                    'authorize' => 'required',
                    'cattles.*' => 'required',
                ],
                [
                    'cattles.*.required' => 'This fields are required',
                ]
            );
            try {
                if ($request->editId) {
                    $data = mediumBiogasPlantAbove10KW::find($request->editId);
                } else {
                    $data = new mediumBiogasPlantAbove10KW();
                    $data->created_at = date('y-m-d h:i');
                }
                $final_submission = 0;
                $massege = "Details Saved Successfuly";
                if (isset($request->final_submission) && $request->final_submission == "Final Submission") {
                    $final_submission = 1;
                    $massege = "Application Submitted";
                }


                $data->beneficiary_name = $request->input('beneficiary_name');
                $data->beneficiary_id = Auth::id();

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
                $data->cattles = json_encode($request->input('cattles'));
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
                $data->maintenance_funds = $request->input('maintenance_funds');
                $data->mechanism_to_transfer = $request->input('mechanism_to_transfer');
                $data->project_information = $request->input('project_information');
                $data->final_submission = $final_submission;
                $data->authorize = $request->input('authorize');
                //dd($data);
                $dir_path = 'systems\\BiogasAbove10KW\\';
                Storage::disk('filestore')->makeDirectory($dir_path);
                if ($request->hasFile('raw_material_file')) {
                    $file = $this->uploadFile($request->file('raw_material_file'), $dir_path);
                    $data->raw_material_file = $file['name'];
                }
                if ($request->hasFile('commissioning_procurement_detail')) {
                    $file = $this->uploadFile($request->file('commissioning_procurement_detail'), $dir_path);
                    $data->commissioning_procurement_detail = $file['name'];
                }
                if ($request->hasFile('power_documents')) {
                    $file = $this->uploadFile($request->file('power_documents'), $dir_path);
                    $data->power_documents = $file['name'];
                }
                if ($request->hasFile('biogas_engine_file')) {
                    $file = $this->uploadFile($request->file('biogas_engine_file'), $dir_path);
                    $data->biogas_engine_file = $file['name'];
                }
                if ($request->hasFile('project_funding')) {
                    $file = $this->uploadFile($request->file('project_funding'), $dir_path);
                    $data->project_funding = $file['name'];
                }
                if ($request->hasFile('undertaking_nodal_ajency')) {
                    $file = $this->uploadFile($request->file('undertaking_nodal_ajency'), $dir_path);
                    $data->undertaking_nodal_ajency = $file['name'];
                }
                if ($request->hasFile('undertaking')) {
                    $file = $this->uploadFile($request->file('undertaking'), $dir_path);
                    $data->undertaking = $file['name'];
                }
                if ($request->hasFile('caste_certificate')) {
                    $file = $this->uploadFile($request->file('caste_certificate'), $dir_path);
                    $data->caste_certificate = $file['name'];
                }
                if ($request->hasFile('plant_layout')) {
                    $file = $this->uploadFile($request->file('plant_layout'), $dir_path);
                    $data->plant_layout = $file['name'];
                }
                if ($request->hasFile('land_document')) {
                    $file = $this->uploadFile($request->file('land_document'), $dir_path);
                    $data->land_document = $file['name'];
                }
                if ($request->hasFile('bank_manadate_form')) {
                    $file = $this->uploadFile($request->file('bank_manadate_form'), $dir_path);
                    $data->bank_manadate_form = $file['name'];
                }
                $data->save();

                $application_id = 'MBP/' . ($data->id) . '/' . date('Y');
                mediumBiogasPlantAbove10KW::where('id', $data->id)->update(['application_id' => $application_id]);

                $auditData = array('action_type' => '2', 'description' => $massege, 'user_type' => '0');
                $this->auditTrail($auditData);
                return redirect()->back()->with("message", $massege);
                // return redirect('/mediumBiogasPlantsAbove10KW')->with('message', 'User Details Submitted');
            } catch (\Throwable $th) {

                dd($th->getMessage());
            }
        }
        $consumer = array();
        $data = mediumBiogasPlantAbove10KW::select('*')->where('beneficiary_id', Auth::id())->first();
        if ($data) {

            if ($data->final_submission == 1) {
                $editable = 'disabled';
                $consumer = mediumBiogasPlantAbove10KW::getById($data->id);
                $consumer['cattles'] = json_decode($consumer->cattles, true);

                //dd($consumer);
                return view('backend.beneficiary.MBPPreviewabove10kw', compact('consumer'));
            }
            $consumer = $data;
            $consumer['cattles'] = json_decode($consumer->cattles, true);
        }
        $auditData = array('action_type' => '1', 'description' => 'User Visit mediumBiogasPlants2 form', 'user_type' => '0');
        $this->auditTrail($auditData);
        $states = State::orderby("name")->get();
        $districts = [];
        $subDistrict = [];
        if (isset($consumer->district_id)) {
            $districts = District::where('state_code', $consumer->state_id)->orderby("name")->get();
            $subDistrict = SubDistrict::where('district_code', $consumer->district_id)->orderby("name")->get();
        }

        return view('backend.beneficiary.above10KWMediumPlant', compact('consumer', 'states', 'districts', 'subDistrict'));
    }

    public function previewDocs($folder, $file, $maintenanceRegistryCode = NULL)
    {
        $filePath = 'systems/' . $folder . '/' . $file;
        // $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
        return view('auth.preview', compact('filePath'));
    }

    public function editProfile(Request $request)
    {
        try {
            $user = Auth::user();
            if ($request->isMethod('get')) {
                $stateData = State::orderby("name")->get();
                $districtData = District::where('state_code', $user->state_id)->orderby("name")->get();
                return view('backend.beneficiary.editProfile', compact('user', 'stateData', 'districtData'));
            }
            $isSaved = "";
            if ($request->isMethod('post')) {
                $data = Beneficiary::find($user->id);
                $data->name = $request->input('name');
                $data->email = $request->input('email');
                $data->state_id = $request->input('state_id');
                $data->district_id = $request->input('district_id');
                $isSaved = $data->save();
            }
            if ($isSaved) {
                return redirect()->back()->with("status", "Profile edited successfully !");
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with("error", "Server Error !");
        }
    }

    public function feedbackForm(Request $request)
    {
        if ($request->editId) {

            $data = Consumer::find($request->editId);
            //dd($data);
            $data->feedback_code = $request->input('feedback_code');
            $data->feedback_remarks = $request->input('feedback_remarks');
            $data->final_submission = 1;
            $data->save();
            return redirect()->back()->with("message", "Feedback Submitted!");
        }
    }

    public function downloadFile($folder1 = null, $folder2 = null, $file, $maintenanceRegistryCode = NULL)
    {

        $filePath = 'systems/' . $folder1 . '/' . $folder2 . '/' . $file;
        // $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
        return view('auth.preview', compact('filePath'));
    }

    public function installerDetail(Request $request)
    {
        $id = $request->get('installer_id');
        $installer = Installer::getByIdInstaller($id);

        $html = "";
        $picture = url('public/images/installers/' . $installer->installer_id . '/picture/' . $installer->picture);

        $html .= "<table class='table'>
   <tbody>
   <tr>
   <th>Name of the Installer</th>
   <td>" . $installer->name . "</td>
   </tr>
   <tr>
   <th>Name of Contact Person</th>
   <td>" . $installer->contact_person . "</td>
   </tr>
   <tr>
   <th>Phone Number</th>
   <td>" . $installer->phone . "</td>
   </tr>
   <tr>
   <th>Email</th>
   <td>" . $installer->email . "</td>
   </tr>
   <th>Address</th>
   <td colspan='5'>" . $installer->address . ',' . $installer->district . ',' . $installer->state . ',' . $installer->pincode . "</td>
   </tr>
   </tbody>
   </table>";
        echo $html;
        die;
    }

    public function updateSmallBiogasPlants(Request $request, $application_id)
    {


        if ($request->isMethod('post')) {
            // return 2525;

            $logdata = ConsumerLog::select('*')->where('application_id', $application_id)->latest()->first();

            // $validatedData=$request->validate([
            //     'name'=>'required',
            //     'phone'=>'required|min:10',
            //     'category'=>'required',
            //     'state_id'=>'required',
            //     'district_id'=>'required',
            //     'sub_district_id'=>'required',
            //     'village'=>'required',
            //     'localbody_type'=>'required',
            //     'panchayat'=>'required',
            //     'post'=>'required',
            //     'house_no'=>'required',
            //     'toilet_linked'=>'required',
            //     'existing_biogas_plant'=>'required',
            //     'slurry_filter_unit'=>'required',
            //     'purpose_biogas'=>'required',
            //     'authorized'=>'required',
            //     'number_of_cattles.*'=>'required_if:cattle_available,1',
            // ],[
            //     'number_of_cattles.*.required' => 'This fields are required',
            // ]);
            try {
                $data = Consumer::find($application_id);
                $datalog = new ConsumerLog();
                if ($request->input('email')) {
                    $data->email = $request->input('email');
                    $datalog->email = 1;
                }
                if ($request->input('category')) {
                    $data->category = $request->input('category');
                    $datalog->category = 1;
                }
                if ($request->input('district_id')) {
                    $data->district_id = $request->input('district_id');
                    $datalog->district_id = 1;
                }
                if ($request->input('sub_district_id')) {
                    $data->sub_district_id = $request->input('sub_district_id');
                    $datalog->sub_district_id = 1;
                }
                if ($request->input('block')) {
                    $data->block = $request->input('block');
                    $datalog->block = 1;
                }
                if ($request->input('village')) {
                    $data->village = $request->input('village');
                    $datalog->village = 1;
                }
                if ($request->input('localbody_type')) {
                    $data->localbody_type = $request->input('localbody_type');
                    $datalog->localbody_type = 1;
                }
                if ($request->input('panchayat')) {
                    $data->panchayat = $request->input('panchayat');
                    $datalog->panchayat = 1;
                }
                if ($request->input('ward_no')) {
                    $data->ward_no = $request->input('ward_no');
                    $datalog->ward_no = 1;
                }
                if ($request->input('post')) {
                    $data->post = $request->input('post');
                    $datalog->post = 1;
                }
                if ($request->input('house_no')) {
                    $data->house_no = $request->input('house_no');
                    $datalog->house_no = 1;
                }
                if ($logdata->toilet_linked) {
                    $data->toilet_linked = $request->input('toilet_linked');
                    $datalog->toilet_linked = 1;
                }
                if ($logdata->existing_biogas_plant) {
                    $data->existing_biogas_plant = $request->input('existing_biogas_plant');
                    $datalog->existing_biogas_plant = 1;
                }

                if ($logdata->slurry_filter_unit) {
                    $data->slurry_filter_unit = $request->input('slurry_filter_unit');
                    $datalog->slurry_filter_unit = 1;
                }
                if ($logdata->bank_loan) {
                    $data->bank_loan = $request->input('bank_loan');
                    $datalog->bank_loan = 1;
                }
                if ($logdata->lpg_connection) {
                    $data->lpg_connection = $request->input('lpg_connection');
                    $datalog->lpg_connection = 1;
                }
                if ($request->input('purpose_biogas')) {
                    $data->purpose_biogas = $request->input('purpose_biogas');
                    $datalog->purpose_biogas = 1;
                }
                if ($logdata->cattle_available) {
                    $data->cattle_available = $request->input('cattle_available');
                    $datalog->cattle_available = 1;
                    $data->number_of_cattle = json_encode($request->input('number_of_cattles'));
                    $datalog->number_of_cattles = 1;
                }

                if ($request->input('comment')) {
                    $data->comment = $request->input('comment');
                    $datalog->comment = 1;
                }
                $data->status = 2;
                $datalog->status = 2;
                $data->beneficiary_update = 1;
                $datalog->beneficiary_update = 1;
                $datalog->user_type = 'beneficiary';
                $datalog->application_id = $application_id;
                $data->save();
                $datalog->save();
                // $auditData = array('action_type'=>'2','description'=>$massege,'user_type'=>'0');
                // $this->auditTrail($auditData);
                $massege = "Small Meidum biogas update successfully";
                return redirect('beneficiary/smallBiogasPlants')->with("message", $massege);
            } catch (\Throwable $th) {
                //throw $th;
                dd($th->getMessage());
            }
        }

        $consumer = Consumer::where('id', $application_id)->first();
        $logdata = ConsumerLog::select('*')->where('application_id', $application_id)->latest()->first();
        // $auditData = array('action_type'=>'1','description'=>'User Visit Smallbiogasplants form' ,'user_type'=>'0');
        // $this->auditTrail($auditData);

        $states = State::orderby("name")->get();
        $districts = District::orderby("name")->where('state_code', $consumer->state_id)->get();
        $sub_districts = SubDistrict::orderby("name")->where('district_code', $consumer->district_id)->get();
        $blocks = Block::orderby("name")->where('district_code', $consumer->district_id)->get();
        $villages = Village::orderby("name")->where('sub_district_code', $consumer->sub_district_id)->get();
        $panchayats = Panchayat::orderby("localbody_name")->where('state_code', $consumer->state_id)->get();
        $wards = Ward::orderby("ward_name")->where('localbody_code', $consumer->panchayat)->get();

        $arr = [];
        $arr['state'] = State::where('code', $consumer->state_id)->value('name');
        $arr['district'] = District::where('code', $consumer->district_id)->value('name');
        $arr['sub_district'] = SubDistrict::where('code', $consumer->sub_district_id)->value('name');
        $arr['block'] = Block::where('code', $consumer->block)->value('name');
        $arr['village'] = Village::where('code', $consumer->village)->value('name');
        $arr['panchayat'] = Panchayat::where('code', $consumer->panchayat)->value('localbody_name');
        $arr['ward'] = Ward::where('code', $consumer->ward_no)->value('ward_name');
        //echo "<pre>";print_r($arr); die;
        return view('backend.beneficiary.updateSmallBiogasPlants', compact('states', 'districts', 'sub_districts', 'consumer', 'logdata', 'blocks', 'villages', 'panchayats', 'wards', 'arr'));
    }

    public function updateMediumBiogasPlants(Request $request, $application_id)
    {
        if ($request->isMethod('post')) {
            try {
                $data = mediumBiogasPlantBelow10KW::find($application_id);
                $datalog = new MediumPlantBelowLog();
                if ($request->input('organization_name')) {
                    $data->organization_name = $request->input('organization_name');
                    $datalog->organization_name = 1;
                }
                if ($request->input('organization_address')) {
                    $data->organization_address = $request->input('organization_address');
                    $datalog->organization_address = 1;
                }
                if ($request->input('district_id')) {
                    $data->district_id = $request->input('district_id');
                    $datalog->district_id = 1;
                }
                if ($request->input('sub_district_id')) {
                    $data->sub_district_id = $request->input('sub_district_id');
                    $datalog->sub_district_id = 1;
                }
                if ($request->input('project_name')) {
                    $data->project_name = $request->input('project_name');
                    $datalog->project_name = 1;
                }
                if ($request->input('project_address')) {
                    $data->project_address = $request->input('project_address');
                    $datalog->project_address = 1;
                }
                if ($request->input('applications_details')) {
                    $data->applications_details = $request->input('applications_details');
                    $datalog->applications_details = 1;
                }
                if ($request->input('capacity')) {
                    $data->capacity = $request->input('capacity');
                    $datalog->capacity = 1;
                }
                if ($request->input('manufacturer_name')) {
                    $data->manufacturer_name = $request->input('manufacturer_name');
                    $datalog->manufacturer_name = 1;
                }
                if ($request->input('required_daily_power')) {
                    $data->required_daily_power = $request->input('required_daily_power');
                    $datalog->required_daily_power = 1;
                }
                if ($request->input('biogas_generation')) {
                    $data->biogas_generation = $request->input('biogas_generation');
                    $datalog->biogas_generation = 1;
                }
                if ($request->input('no_of_plants')) {
                    $data->no_of_plants = $request->input('no_of_plants');
                    $datalog->no_of_plants = 1;
                }
                if ($request->input('cattles_details')) {
                    $data->cattles_details = json_encode($request->input('cattles_details'));

                    $datalog->cattles_details = 1;
                }
                if ($request->input('other_sources')) {
                    $data->other_sources = json_encode($request->input('other_sources'));
                    $datalog->other_sources = 1;
                }
                if ($request->input('actual_cost')) {
                    $data->actual_cost = $request->input('actual_cost');
                    $datalog->actual_cost = 1;
                }
                if ($request->input('operational_hours')) {
                    $data->operational_hours = $request->input('operational_hours');
                    $datalog->operational_hours = 1;
                }
                if ($request->input('project_cost')) {
                    $data->project_cost = $request->input('project_cost');
                    $datalog->project_cost = 1;
                }
                if ($request->input('amount_of_cfa')) {
                    $data->amount_of_cfa = $request->input('amount_of_cfa');
                    $datalog->amount_of_cfa = 1;
                }
                $dir_path = 'systems\\BioDocument\\';
                Storage::disk('filestore')->makeDirectory($dir_path);
                if ($request->hasFile('undertaking')) {
                    $file = $this->uploadFile($request->file('undertaking'), $dir_path);
                    $data->undertaking = $file['name'];
                }
                if ($request->hasFile('caste_certificate')) {
                    $file = $this->uploadFile($request->file('caste_certificate'), $dir_path);
                    $data->caste_certificate = $file['name'];
                }
                if ($request->hasFile('plant_layout')) {
                    $file = $this->uploadFile($request->file('plant_layout'), $dir_path);
                    $data->plant_layout = $file['name'];
                }
                if ($request->hasFile('land_document')) {
                    $file = $this->uploadFile($request->file('land_document'), $dir_path);
                    $data->land_document = $file['name'];
                }
                if ($request->hasFile('bank_manadate_form')) {
                    $file = $this->uploadFile($request->file('bank_manadate_form'), $dir_path);
                    $data->bank_manadate_form = $file['name'];
                }
                $data->status = 2;
                $datalog->status = 2;
                $data->beneficiary_update = 1;
                $datalog->beneficiary_update = 1;
                $datalog->user_type = 'beneficiary';
                $datalog->application_id = $application_id;
                $data->save();
                $datalog->save();
                // $auditData = array('action_type'=>'2','description'=>$massege,'user_type'=>'0');
                // $this->auditTrail($auditData);
                $massege = "Medium Biogas Plants data update successfully";
                return redirect('beneficiary/mediumBiogasPlants')->with("message", $massege);
            } catch (\Throwable $th) {
                //throw $th;
                dd($th->getMessage());
            }
        }

        $consumer = mediumBiogasPlantBelow10KW::where('id', $application_id)->first();
        $logdata = MediumPlantBelowLog::select('*')->where('application_id', $application_id)->where('status', 2)->latest()->first();

        // $auditData = array('action_type'=>'1','description'=>'User Visit Smallbiogasplants form' ,'user_type'=>'0');
        // $this->auditTrail($auditData);

        $states = State::orderby("name")->get();
        $districts = District::orderby("name")->where('state_code', $consumer->state_id)->get();
        $sub_districts = SubDistrict::orderby("name")->where('district_code', $consumer->district_id)->get();

        $arr = [];
        $arr['state'] = State::where('code', $consumer->state_id)->value('name');
        $arr['district'] = District::where('code', $consumer->district_id)->value('name');
        $arr['sub_district'] = SubDistrict::where('code', $consumer->sub_district_id)->value('name');

        //echo "<pre>";print_r($arr); die;
        return view('backend.beneficiary.updateUpto10KWMediumPlant', compact('states', 'districts', 'sub_districts', 'consumer', 'logdata', 'arr'));
    }

    public function updateMediumBiogasPlantsAbove10KW(Request $request, $application_id)
    {


        if ($request->isMethod('post')) {

            try {
                $data = mediumBiogasPlantAbove10KW::find($application_id);
                $datalog = new MediumBiogasPlantAbove10KWLog();
                if ($request->input('beneficiary_address')) {
                    $data->beneficiary_address = $request->input('beneficiary_address');
                    $datalog->beneficiary_address = 1;
                }
                if ($request->input('district_id')) {
                    $data->district_id = $request->input('district_id');
                    $datalog->district_id = 1;
                }
                if ($request->input('sub_district_id')) {
                    $data->sub_district_id = $request->input('sub_district_id');
                    $datalog->sub_district_id = 1;
                }
                if ($request->input('gps')) {
                    $data->gps = $request->input('gps');
                    $datalog->gps = 1;
                }
                if ($request->input('contact_number')) {
                    $data->contact_number = $request->input('contact_number');
                    $datalog->contact_number = 1;
                }
                if ($request->input('category')) {
                    $data->category = $request->input('category');
                    $datalog->category = 1;
                }
                if ($request->input('generated_power')) {
                    $data->generated_power = $request->input('generated_power');
                    $datalog->generated_power = 1;
                }
                if ($request->input('required_biogas')) {
                    $data->required_biogas = $request->input('required_biogas');
                    $datalog->required_biogas = 1;
                }
                if ($request->input('plant_size')) {
                    $data->plant_size = $request->input('plant_size');
                    $datalog->plant_size = 1;
                }
                if ($request->input('agricultural_waste')) {
                    $data->agricultural_waste = $request->input('agricultural_waste');
                    $datalog->agricultural_waste = 1;
                }
                if ($request->input('raw_material_file')) {
                    $data->raw_material_file = $request->input('raw_material_file');
                    $datalog->raw_material_file = 1;
                }
                if ($request->input('latrine_attached_no')) {
                    $data->latrine_attached_no = $request->input('latrine_attached_no');
                    $datalog->latrine_attached_no = 1;
                }

                if ($request->input('users_no')) {
                    $data->users_no = json_encode($request->input('users_no'));
                    $datalog->users_no = 1;
                }
                if ($request->input('land_for_plant')) {
                    $data->land_for_plant = $request->input('land_for_plant');
                    $datalog->land_for_plant = 1;
                }

                if ($request->input('quantum_power')) {
                    $data->quantum_power = $request->input('quantum_power');
                    $datalog->quantum_power = 1;
                }
                if ($request->input('engine_type')) {
                    $data->engine_type = $request->input('engine_type');
                    $datalog->engine_type = 1;
                }
                if ($request->input('engine_capacity')) {
                    $data->engine_capacity = $request->input('engine_capacity');
                    $datalog->engine_capacity = 1;
                }
                if ($request->input('plant_cost')) {
                    $data->plant_cost = $request->input('plant_cost');
                    $datalog->plant_cost = 1;
                }
                if ($request->input('manure_management')) {
                    $data->manure_management = $request->input('manure_management');
                    $datalog->manure_management = 1;
                }
                if ($request->input('electricity_cost')) {
                    $data->electricity_cost = $request->input('electricity_cost');
                    $datalog->electricity_cost = 1;
                }
                if ($request->input('maintenance_funds')) {
                    $data->maintenance_funds = $request->input('maintenance_funds');
                    $datalog->maintenance_funds = 1;
                }
                if ($request->input('maintenance_funds')) {
                    $data->maintenance_funds = $request->input('maintenance_funds');
                    $datalog->maintenance_funds = 1;
                }

                if ($request->input('commissioning_procurement_detail')) {
                    $data->commissioning_procurement_detail = $request->input('commissioning_procurement_detail');
                    $datalog->commissioning_procurement_detail = 1;
                }
                if ($request->input('engine_type')) {
                    $data->engine_type = $request->input('engine_type');
                    $datalog->engine_type = 1;
                }
                if ($request->input('engine_capacity')) {
                    $data->engine_capacity = $request->input('engine_capacity');
                    $datalog->engine_capacity = 1;
                }
                if ($request->input('undertaking')) {
                    $data->undertaking = $request->input('undertaking');
                    $datalog->undertaking = 1;
                }
                $dir_path = 'systems\\BiogasAbove10KW\\';
                Storage::disk('filestore')->makeDirectory($dir_path);
                if ($request->hasFile('raw_material_file')) {
                    $file = $this->uploadFile($request->file('raw_material_file'), $dir_path);
                    $data->raw_material_file = $file['name'];
                    $datalog->raw_material_file = 1;
                }
                if ($request->hasFile('commissioning_procurement_detail')) {
                    $file = $this->uploadFile($request->file('commissioning_procurement_detail'), $dir_path);
                    $data->commissioning_procurement_detail = $file['name'];
                    $datalog->commissioning_procurement_detail = 1;
                }
                if ($request->hasFile('power_documents')) {
                    $file = $this->uploadFile($request->file('power_documents'), $dir_path);
                    $data->power_documents = $file['name'];
                    $datalog->power_documents = 1;
                }
                if ($request->hasFile('biogas_engine_file')) {
                    $file = $this->uploadFile($request->file('biogas_engine_file'), $dir_path);
                    $data->biogas_engine_file = $file['name'];
                    $datalog->biogas_engine_file = 1;
                }
                if ($request->hasFile('project_funding')) {
                    $file = $this->uploadFile($request->file('project_funding'), $dir_path);
                    $data->project_funding = $file['name'];
                    $datalog->project_funding = 1;
                }
                if ($request->hasFile('undertaking_nodal_ajency')) {
                    $file = $this->uploadFile($request->file('undertaking_nodal_ajency'), $dir_path);
                    $data->undertaking_nodal_ajency = $file['name'];
                    $datalog->undertaking_nodal_ajency = 1;
                }
                if ($request->hasFile('undertaking')) {
                    $file = $this->uploadFile($request->file('undertaking'), $dir_path);
                    $data->undertaking = $file['name'];
                    $datalog->undertaking = 1;
                }
                if ($request->hasFile('caste_certificate')) {
                    $file = $this->uploadFile($request->file('caste_certificate'), $dir_path);
                    $data->caste_certificate = $file['name'];
                    $datalog->caste_certificate = 1;
                }
                if ($request->hasFile('plant_layout')) {
                    $file = $this->uploadFile($request->file('plant_layout'), $dir_path);
                    $data->plant_layout = $file['name'];
                    $datalog->plant_layout = 1;
                }
                if ($request->hasFile('land_document')) {
                    $file = $this->uploadFile($request->file('land_document'), $dir_path);
                    $data->land_document = $file['name'];
                    $datalog->land_document = 1;
                }
                if ($request->hasFile('bank_manadate_form')) {
                    $file = $this->uploadFile($request->file('bank_manadate_form'), $dir_path);
                    $data->bank_manadate_form = $file['name'];
                    $datalog->bank_manadate_form = 1;
                }
                $data->status = 2;
                $datalog->status = 2;
                $data->beneficiary_update = 1;
                $datalog->beneficiary_update = 1;
                $datalog->user_type = 'beneficiary';
                $datalog->application_id = $application_id;
                $data->save();
                $datalog->save();
                // $auditData = array('action_type'=>'2','description'=>$massege,'user_type'=>'0');
                // $this->auditTrail($auditData);
                $massege = "Medium Biogas Plants data update successfully";
                return redirect('beneficiary/mediumBiogasPlantsAbove10KW')->with("message", $massege);
            } catch (\Throwable $th) {
                //throw $th;
                dd($th->getMessage());
            }
        }

        $consumer = mediumBiogasPlantAbove10KW::where('id', $application_id)->first();

        $logdata = MediumBiogasPlantAbove10KWLog::select('*')->where('application_id', $application_id)->where('status', 2)->latest()->first();

        // $auditData = array('action_type'=>'1','description'=>'User Visit Smallbiogasplants form' ,'user_type'=>'0');
        // $this->auditTrail($auditData);

        $states = State::orderby("name")->get();
        $districts = District::orderby("name")->where('state_code', $consumer->state_id)->get();
        $sub_districts = SubDistrict::orderby("name")->where('district_code', $consumer->district_id)->get();

        $arr = [];
        $arr['state'] = State::where('code', $consumer->state_id)->value('name');
        $arr['district'] = District::where('code', $consumer->district_id)->value('name');
        $arr['sub_district'] = SubDistrict::where('code', $consumer->sub_district_id)->value('name');

        //echo "<pre>";print_r($logdata); die;
        return view('backend.beneficiary.updateAbove10KWMediumPlant', compact('states', 'districts', 'sub_districts', 'consumer', 'logdata', 'arr'));
    }
    public function bankDetail(Request $request)
    {
        $user_id = Auth::user()->id;
        $count = BankDetail::where('beneficiary_id', $user_id)->count();
        if ($request->isMethod('get')) {
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type' => '1', 'description' => 'User bank details View', 'user_type' => '6');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start********************************* */
            if ($count == 1) {
                $bankDetail = BankDetail::where('beneficiary_id', $user_id)->first();
            } else {
                $bankDetail = "";
            }
            return view('backend.beneficiary.bank-detail', compact('bankDetail'));
        }

        if ($request->isMethod('post')) {

             $encryptedAccount = $request->bank_account_no;
            // dd($encryptedAccount);

            $bank_account_no = $this->decryptAccountNumber($encryptedAccount);

            // dd($bank_account_no);

            if (!$bank_account_no) {
                return redirect()->back()->withErrors(['bank_account_no' => 'Invalid or tampered account number.']);
            }

            // Now run validation (note: pass decrypted value manually)
            $request->merge(['bank_account_no' => $bank_account_no]);

            $validator = Validator::make($request->all(), [
                'bank_user_name' => ['required', 'string', 'regex:/^[a-zA-Z\s\.]+$/'],
                'bank_account_no' => ['required', 'numeric', 'digits_between:9,18'],
                'bank_name' => ['required', 'string', 'regex:/^[a-zA-Z\s]+$/'],
                'ifsc_code' => ['required', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
                // 'branch_name' => ['nullable', 'string'],
                'bank_address' => ['nullable', 'string'],
            ], [
                'bank_user_name.regex' => 'Name should only contain letters, spaces, and periods.',
                'bank_name.regex' => 'Bank name should only contain letters and spaces.',
                'ifsc_code.regex' => 'IFSC code must be 11 characters in format: ABCD0XXXXXX.',
                'bank_account_no.digits_between' => 'Account number must be between 9 to 18 digits.',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator);
            }

            //Add Bank Account
            if ($count == 0) {
                $bank = new BankDetail();
                $bank->beneficiary_id = $user_id;
                $bank->user_type = 'beneficiary';
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type' => '2', 'description' => 'User bank details inserted', 'user_type' => '6');
                $this->auditTrail($auditData);
                /*************************Audit Trail End********************************* */
            } elseif ($count == 1) {
                $bankDetail = BankDetail::where('beneficiary_id', $user_id)->first();
                $bank = BankDetail::find($bankDetail->id);
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type' => '3', 'description' => 'User Bank detail updated ', 'user_type' => '6');
                $this->auditTrail($auditData);
                /*************************Audit Trail End********************************* */
            }
            $bank->bank_user_name = $request->bank_user_name;
            $bank->bank_name = $request->bank_name;
            $bank->branch_address = $request->branch_address;
            $bank->bank_account_no = $request->bank_account_no;
            $bank->account_seeded_to_aadhar = $request->account_seeded_to_aadhar;
            $bank->ifsc_code = $request->ifsc_code;
            $bank->save();

            return redirect('beneficiary/bank-detail')->with("status", "Bank Detail updated successfully !");
        }
    }

      public function decryptAccountNumber($encrypted)
    {
        $random_session_id1 = Session::get('random_session_id1');
        $random_session_id2 = Session::get('random_session_id2');
        
        // echo $random_session_id2;

        $key = hex2bin("0123456789abcdef0123456789abcdef");
        $iv = hex2bin("abcdef9876543210abcdef9876543210");

        // $encrypted = trim($encrypted);  // Trim any hidden whitespace
        // echo $encrypted;
        // $encrypted = base64_decode($encrypted);
        // echo $encrypted;
        // $decrypted = openssl_decrypt($encrypted, 'aes-256-cbc', $key, OPENSSL_ZERO_PADDING, $iv);
        $decrypted = openssl_decrypt($encrypted, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);

        $acNo = trim($decrypted);
        $acNo =  str_replace($random_session_id1, "", $acNo);
        $acNo =  str_replace($random_session_id2, "", $acNo);

        return $acNo;

        // Fix: Salt order from JS is session2 + acct_no + session1
        // $prefix = $random_session_id2;
        // $suffix = $random_session_id1;

        // echo $prefix . '<br>' ;
        // echo $suffix. '<br>' ;
        // echo $decrypted . '<br>' ;

        // if (str_starts_with($decrypted, $prefix) && str_ends_with($decrypted, $suffix)) {
        //     return substr($decrypted, strlen($prefix), -strlen($suffix));
        // }

        // Log::info("Decrypted output: " . $decrypted);
        // Log::info("Expected prefix: " . $prefix);
        // Log::info("Expected suffix: " . $suffix);

        // return null;
    }
}
