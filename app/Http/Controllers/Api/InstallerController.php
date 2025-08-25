<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Utils\Responder;
use App\Models\Installer;
use App\Models\Installation;
use App\Models\Consumer;
use App\Traits\General;
use App\Models\Complain;
use App\Models\MaintenanceRegistry;
use App\Policies\ApiPolicy;
use App\Models\PasswordHistoryLog;
use App\Models\BankDetail;
use App\Models\Beneficiary;
use App\Models\SmallBiogasPlantInformation;
use DB, URL, Auth, Hash, Storage, Validator, Config, Gate;

class InstallerController extends Controller
{
    use General;
    private $dir_path;
    public function __construct()
    {
        $this->responder = new Responder();
        $this->apiPolicy = new ApiPolicy();
    }
    public function getDashboardData(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        $response = [];
        try {
            if ($user_id) {
                $response = [
                    'total_application' => Consumer::where('installer_id', $user_id)->count(),
                    'total_installed_application' => Consumer::where('installer_id', $user_id)->where('status', '6')->count(),
                    'total_cancel_application' => Consumer::where('installer_id', $user_id)->where('status', '2')->count(),
                    'total_returned_application' => Consumer::where('installer_id', $user_id)->where('status', '7')->count(),
                ];
            }
            return $this->responder->makeResult(true, 1047, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getProfile(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $installer = Installer::getUserProfile($user_id);


            if ($installer)
                return $this->responder->makeResult(true, 1004, $installer);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function updateProfile(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|regex:/^[a-zA-Z ]+$/u',
                'mobile_number' => 'required|numeric|digits:10',
                'email' => 'required|email|unique:installers,email,' . $user_id,
                'address' => 'required',
                'state_id' => 'required|numeric|exists:states,code',
                'district_id' => 'required|numeric|exists:districts,code',
                'pincode' => 'required|regex:/\b\d{6}\b/',
                'bdtc_biogas_training_certificate' => 'mimes:pdf|max:1048',
                'picture' => 'image|max:1048',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $data = Installer::find($user_id);
            $uniqueId = $data->installer_id;
            $data->name = $request->name;
            $data->email = $request->email;
            $data->phone = $request->mobile_number;
            $data->address = $request->address;
            $data->state_id = $request->state_id;
            $data->district_id = $request->district_id;
            $data->pincode = $request->pincode;
            $data->bdtc_biogas_training_certificate_no = $request->bdtc_biogas_training_certificate_no;
            $data->website = $request->website;
            $data->company_reg_no = $request->company_reg_no;
            if ($request->hasFile('bdtc_biogas_training_certificate')) {
                $file = $request->file('bdtc_biogas_training_certificate');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path() . '/images/installers/' . $uniqueId . '/certificate/';
                if (file_exists($destinationPath . $data->bdtc_biogas_training_certificate)) {
                    @unlink($destinationPath . $data->bdtc_biogas_training_certificate);
                }
                $file->move($destinationPath, $filename);
                $data->bdtc_biogas_training_certificate = $filename;
            }
            if ($request->hasFile('picture')) {
                $file = $request->file('picture');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path() . '/images/installers/' . $uniqueId . '/picture/';
                if (file_exists($destinationPath . $data->picture)) {
                    @unlink($destinationPath . $data->picture);
                }
                $file->move($destinationPath, $filename);
                $data->picture = $filename;
            }
            $data->save();
            $response = ['user_id' => $user_id];
            return $this->responder->makeResult(true, 1056, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function changePassword(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'new_password' => 'required|required_with:confirm_password|same:confirm_password',
                'confirm_password' => 'required',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $current_password = $request->current_password;
            $new_password = $request->new_password;
            $confirm_password = $request->confirm_password;

            $Installer = Installer::where('id', $user_id)->first();


            if (!(Hash::check($current_password, $Installer->password))) {
                return $this->responder->makeResult(true, 1057, []);
            }

            if ((strpos($new_password, $Installer->name) !== false)) {
                return $this->responder->makeResult(true, 1058, []);
            }

            $histories = PasswordHistoryLog::select('password')->where('user_id', $user_id)->where('user_type', 'installer')->get();
            foreach ($histories as $history) {
                if ((Hash::check($new_password, $history->password))) {
                    return $this->responder->makeResult(true, 1059, []);
                }
            }
            if (!$this->passwordPolicyTest($new_password)) {
                return $this->responder->makeResult(true, 1060, []);
            }
            $user = Installer::find($user_id);
            $user->password = Hash::make($new_password);
            $user->save();
            $passwordLog = new PasswordHistoryLog();
            $passwordLog->user_type = 'installer';
            $passwordLog->user_id = $user_id;
            $passwordLog->password = Hash::make($new_password);
            $passwordLog->created_by = $user_id;
            $passwordLog->save();


            $response = ['user_id' => $user_id];
            return $this->responder->makeResult(true, 1061, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function getApplicationList(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $applications = Consumer::select('id', 'consumer_id as application_id', 'installer_assigned_date', 'name', 'status as status_id', 'email', DB::raw('(CASE WHEN status = "1" THEN "New" WHEN status = "2" THEN "Cancelled" WHEN status = "6" THEN "Installed" WHEN status = "7" THEN "Returned" ELSE ""  END) AS status'),'inspector_cancel_remarks as return_remarks')->where('installer_id', $user_id)->orderBy('installer_assigned_date', 'DESC')->get();

            return $this->responder->makeResult(true, 1062, $applications);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function getApplicationDetail(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');

        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:consumers,id',
        ]);
        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        $application_id = $request->application_id;
        try {

            $ConsumerData = Consumer::where('id', $application_id)->where('installer_id', $user_id);
            $Consumer = $ConsumerData->count();
            $localbody_type = $ConsumerData->value('localbody_type');
            if ($Consumer == 1) {
                if ($localbody_type == 2) {    // For urban
                    $query = Consumer::select(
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
                        'consumers.block as block_id',
                        'consumers.village as village_id',
                        'consumers.localbody_type as localbody_type',
                        'consumers.panchayat as panchayat_id',
                        'consumers.ward_no as ward_id',
                        // 'sub_districts.name as sub_district',
                        // 'districts.name as district',
                        // 'states.name as state',
                        // 'blocks.name as block',
                        // 'villages.name as village',
                        // 'localbodies.localbody_name as panchayat',
                        // 'wards.ward_name as ward',
                        'state_dist_subdist_block_villages.state_name as state',
                        'state_dist_subdist_block_villages.district_name as district',
                        'state_dist_subdist_block_villages.subdistrict_name as sub_district',
                        'localbody_wards.local_body_name as panchayat',
                        'localbody_wards.ward_name as ward',
                        'consumers.post as postoffice',
                        'consumers.status',
                        'consumers.installer_cancel_reason',
                        'consumers.installer_cancel_remarks',
                        'consumers.biogas_plant_type',
                        'consumers.installer_upload_photo_before',
                        'consumers.installer_upload_photo_after',
                        'consumers.plant_lat',
                        'consumers.plant_long',
                        'consumers.beneficiary_id',
                        'consumers.inspector_cancel_remarks as inspector_return_remarks',
                        'consumers.reverify_installer_upload_photo_before',
                        'consumers.reverify_installer_upload_photo_after',
                        'consumers.reverify_plant_lat',
                        'consumers.reverify_plant_long',
                    )
                        // ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                        // ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                        // ->leftjoin('states', 'states.code', 'consumers.state_id')
                        // ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                        // ->leftjoin('villages', 'villages.code', 'consumers.village')
                        // ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                        // ->leftjoin('wards', 'wards.code', 'consumers.ward_no')
                        ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.district_code', '=', 'consumers.district_id')
                        ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
                        ->leftjoin('installers', 'installers.id', 'consumers.installer_id')
                        ->leftjoin('installations', 'installations.consumer_id', 'consumers.id')
                        ->where('consumers.id', $application_id);
                } else {
                    $query = Consumer::select(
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
                        'consumers.block as block_id',
                        'consumers.village as village_id',
                        'consumers.localbody_type as localbody_type',
                        'consumers.panchayat as panchayat_id',
                        'consumers.ward_no as ward_id',
                        // 'sub_districts.name as sub_district',
                        // 'districts.name as district',
                        // 'states.name as state',
                        // 'blocks.name as block',
                        // 'villages.name as village',
                        // 'localbodies.localbody_name as panchayat',
                        // 'wards.ward_name as ward',
                        'state_dist_subdist_block_villages.state_name as state',
                        'state_dist_subdist_block_villages.district_name as district',
                        'state_dist_subdist_block_villages.subdistrict_name as sub_district',
                        'state_dist_subdist_block_villages.development_block_name as block',
                        'state_dist_subdist_block_villages.village_name as village',
                        'state_dist_subdist_block_villages.localbody_name as panchayat',
                        'consumers.post as postoffice',
                        'consumers.status',
                        'consumers.installer_cancel_reason',
                        'consumers.installer_cancel_remarks',
                        'consumers.biogas_plant_type',
                        'consumers.installer_upload_photo_before',
                        'consumers.installer_upload_photo_after',
                        'consumers.plant_lat',
                        'consumers.plant_long',
                        'consumers.beneficiary_id',
                        'consumers.inspector_cancel_remarks as inspector_return_remarks',
                        'consumers.reverify_installer_upload_photo_before',
                        'consumers.reverify_installer_upload_photo_after',
                        'consumers.reverify_plant_lat',
                        'consumers.reverify_plant_long',
                    )
                        // ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                        // ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                        // ->leftjoin('states', 'states.code', 'consumers.state_id')
                        // ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                        // ->leftjoin('villages', 'villages.code', 'consumers.village')
                        // ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                        // ->leftjoin('wards', 'wards.code', 'consumers.ward_no')
                        ->leftjoin('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.district_code', '=', 'consumers.district_id')
                        // ->leftjoin('localbody_wards', 'localbody_wards.ward_code', '=', 'consumers.ward_no')
                        ->leftjoin('installers', 'installers.id', 'consumers.installer_id')
                        ->leftjoin('installations', 'installations.consumer_id', 'consumers.id')
                        ->where('consumers.id', $application_id);
                }
                $query = $query->first();

                // return $query;

                $response = [];
                $response['id'] = $query->id;
                $response['installer_assigned_date'] = $query->installer_assigned_date;
                $response['consumer_id'] = $query->consumer_id;
                $response['name'] = $query->name;
                $response['email'] = $query->email;
                $response['category'] = $query->category;
                $response['house_no'] = $query->house_no;
                $response['phone'] = $query->phone;
                $response['slurry_filter_unit'] = $query->slurry_filter_unit;
                $response['cattle_available'] = $query->cattle_available;
                $response['number_of_cattle'] = $query->number_of_cattle;
                $response['existing_biogas_plant'] = $query->existing_biogas_plant;
                $response['toilet_linked'] = $query->toilet_linked;
                $response['bank_loan'] = $query->bank_loan;
                $response['lpg_connection'] = $query->lpg_connection;
                $response['state_id'] = $query->state_id;
                $response['district_id'] = $query->district_id;
                $response['sub_district_id'] = $query->sub_district_id;
                $response['block_id'] = $query->block_id;
                $response['village_id'] = $query->village_id;
                if ($query->localbody_type == '1') {
                    $response['localbody_type'] = 'RURAL';
                } elseif ($query->localbody_type == '2') {
                    $response['localbody_type'] = 'URBAN';
                } else {
                    $response['localbody_type'] = '';
                }
                if ($query->purpose_biogas == '1') {
                    $response['purpose_biogas'] = 'Cooking';
                } elseif ($query->purpose_biogas == '2') {
                    $response['purpose_biogas'] = 'Lightening';
                }elseif ($query->purpose_biogas == '3') {
                    $response['purpose_biogas'] = 'Both Cooking & Lightening';
                }
                 else {
                    $response['purpose_biogas'] = '';
                }

                $response['panchayat_id'] = $query->panchayat_id;
                $response['ward_id'] = $query->ward_id;
                $response['sub_district'] = $query->sub_district;
                $response['district'] = $query->district;
                $response['state'] = $query->state;
                $response['block'] = $query->block;
                $response['village'] = $query->village;
                $response['panchayat'] = $query->panchayat;
                $response['ward'] = $query->ward;
                $response['postoffice'] = $query->postoffice;
                $response['status'] = $query->status;
                $response['inspector_return_remarks'] = $query->inspector_return_remarks;
                if ($query->status == '2') {
                    $small_biogas_application_cancel_reason_list = Config::get('constants.small_biogas_application_cancel_reason_list');
                    $installer_cancel_reason_arr = explode(',', $query->installer_cancel_reason);
                    $arr_value = [];
                    foreach ($installer_cancel_reason_arr as $arr) {
                        $arr_value[] = $small_biogas_application_cancel_reason_list[$arr];
                    }
                    $arr_value = implode(', ', $arr_value);

                    $response['installer_cancel_reason'] = $arr_value;
                    $response['installer_cancel_remarks'] = $query->installer_cancel_remarks;
                }
                $docBaseUrlBefore =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/before/');
                $docBaseUrlAfter =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/after/');
                $docBaseUrlReverifyBefore =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/reverifyBefore/');
                $docBaseUrlReverifyAfter =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/reverifyAfter/');


                if ($query->status == '4') {
                    $response['biogas_plant_type'] = $query->biogas_plant_type;
                    $response['installer_upload_photo_before'] = $docBaseUrlBefore . '/' . $query->installer_upload_photo_before;
                } elseif ($query->status == '5') {
                    $response['biogas_plant_type'] = $query->biogas_plant_type;
                    $response['installer_upload_photo_before'] = $docBaseUrlBefore . '/' . $query->installer_upload_photo_before;
                    $response['installer_upload_photo_after'] = $docBaseUrlAfter . '/' . $query->installer_upload_photo_after;
                } elseif ($query->status == '6') {
                    $response['biogas_plant_type'] = $query->biogas_plant_type;
                    if(isset($query->reverify_installer_upload_photo_before) && $query->reverify_installer_upload_photo_before !=''){
                        $response['installer_upload_photo_before'] = $docBaseUrlReverifyBefore . '/' . $query->reverify_installer_upload_photo_before;
                        $response['installer_upload_photo_after'] = $docBaseUrlReverifyAfter . '/' . $query->reverify_installer_upload_photo_after;
                        $response['latitude'] = $query->reverify_plant_lat;
                        $response['longitude'] = $query->reverify_plant_long;
                    }else{
                        $response['installer_upload_photo_before'] = $docBaseUrlBefore . '/' . $query->installer_upload_photo_before;
                        $response['installer_upload_photo_after'] = $docBaseUrlAfter . '/' . $query->installer_upload_photo_after;
                        $response['latitude'] = $query->plant_lat;
                        $response['longitude'] = $query->plant_long;
                    }

                    $information = \App\Models\SmallBiogasPlantInformation::where('application_id', $application_id)->first();
                    if ($information) {
                        $response['suitable_plant'] = $information->suitable_plant;
                        $response['suitable_plant_size'] = $information->suitable_plant_size;
                        $response['user_service_cards'] = $information->user_service_cards;
                        $response['contact_details'] = $information->contact_details;
                    }
                }
                $BankDetail = BankDetail::where('beneficiary_id', $query->beneficiary_id)->where('user_type', 'beneficiary')->first();
                $response['full_name'] = $BankDetail->bank_user_name ?? '';
                $response['account_no'] = $BankDetail->bank_account_no ?? '';
                $response['ifsc_code'] = $BankDetail->ifsc_code ?? '';
                $response['bank_name'] = $BankDetail->bank_name ?? '';
                $response['branch_address'] = $BankDetail->branch_address ?? '';
                $response['account_seeded_to_aadhar'] = $BankDetail->account_seeded_to_aadhar ?? '';

                return $this->responder->makeResult(true, 1063, $response);
            } else {
                return $this->responder->makeResult(true, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function editSmallGasApplicationInstaller(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'category' => 'required|in:General,SC,ST',
            'district_id' => 'required|numeric|exists:districts,code',
            'sub_district_id' => 'required|numeric|exists:sub_districts,code',
            'localbody_type' => 'required|in:RURAL,URBAN',
            'village' => 'required|numeric|exists:state_dist_sub_dist_vill_local_body,village_code',
            'panchayat' => 'numeric|exists:localbody_wards,local_body_code',
            'post' => 'required|regex:/\b\d{6}\b/',
            'house_no' => 'required',
            'toilet_linked' => 'required|in:Yes,No',
            'bank_loan' => 'required|in:Yes,No',
            'existing_biogas_plant' => 'required|in:Yes,No',
            'lpg_connection' => 'required|in:Yes,No',
            'purpose_biogas' => 'required|in:Cooking,Lightening,Both Cooking & Lightening',
            'slurry_filter_unit' => 'required|in:Yes,No',
            'cattle_available' => 'required|in:Yes,No',
            'BuffaloesBig' => 'required|integer|min:0',
            'BuffaloesSmall' => 'required|integer|min:0',
            'CowsBig' => 'required|integer|min:0',
            'CowsSmall' => 'required|integer|min:0',
            'application_id' => 'required|integer|min:0',
        ]);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $application_id = $request->input('application_id');

            $count = Consumer::where('installer_id', $user_id)->where('id', $application_id)->count();


            if ($count == 0) {
                return $this->responder->makeResult(false, 4001, '');
            }

            $cattles_details = [];

            $data = Consumer::find($application_id);
            $data->name = $request->input('name');
            $data->email = $request->input('email');


            if ($request->input('category') == 'General') {
                $data->category = 'gen';
            } elseif ($request->input('category') == 'SC') {
                $data->category = 'sc';
            } elseif ($request->input('category') == 'ST') {
                $data->category = 'st';
            }

            $data->district_id = $request->input('district_id');
            $data->sub_district_id = $request->input('sub_district_id');
            $data->block = $request->input('block');
            if ($request->input('localbody_type') == 'RURAL') {
                $data->localbody_type = 1;
            } elseif ($request->input('localbody_type') == 'URBAN') {
                $data->localbody_type = 2;
            } else {
                $data->localbody_type = 0;
            }

            $data->village = $request->input('village');
            $data->panchayat = $request->input('panchayat');
            $data->ward_no = $request->input('ward_no');
            $data->post = $request->input('post');
            $data->house_no = $request->input('house_no');

            if ($request->input('toilet_linked') == 'Yes') {
                $data->toilet_linked = 1;
            } elseif ($request->input('toilet_linked') == 'No') {
                $data->toilet_linked = 0;
            }

            if ($request->input('existing_biogas_plant') == 'Yes') {
                $data->existing_biogas_plant = 1;
            } elseif ($request->input('existing_biogas_plant') == 'No') {
                $data->existing_biogas_plant = 0;
            }

            if ($request->input('slurry_filter_unit') == 'Yes') {
                $data->slurry_filter_unit = 1;
            } elseif ($request->input('slurry_filter_unit') == 'No') {
                $data->slurry_filter_unit = 0;
            }

            if ($request->input('cattle_available') == 'Yes') {
                $data->cattle_available = 1;
                $cattles_details['BuffaloesBig'] = $request->input('BuffaloesBig');
                $cattles_details['BuffaloesSmall'] = $request->input('BuffaloesSmall');
                $cattles_details['CowsBig'] = $request->input('CowsBig');
                $cattles_details['CowsSmall'] = $request->input('CowsSmall');
            } elseif ($request->input('cattle_available') == 'No') {
                $data->cattle_available = 0;
                $cattles_details['BuffaloesBig'] = 0;
                $cattles_details['BuffaloesSmall'] = 0;
                $cattles_details['CowsBig'] = 0;
                $cattles_details['CowsSmall'] = 0;
            }
            $data->bank_loan = $request->input('bank_loan');


            $data->lpg_connection = $request->input('lpg_connection');

            if ($request->input('purpose_biogas') == 'Cooking') {
                $data->purpose_biogas = 1;
            } elseif ($request->input('purpose_biogas') == 'Lightening') {
                $data->purpose_biogas = 2;
            }



            $data->number_of_cattle = json_encode($cattles_details);
            $data->save();
            //Bank Detail Update
            $count = Beneficiary::where('id', $data->beneficiary_id)->count();
            if ($count == 0) {
                return $this->responder->makeResult(false, 1067, []);
            } elseif ($count == 1) {
                $BankDetail = BankDetail::where('beneficiary_id', $data->beneficiary_id)->where('user_type', 'beneficiary')->first();
                if ($BankDetail) {
                    $bank = BankDetail::find($BankDetail->id);
                    $bank->bank_user_name = $request->bank_user_name;
                    $bank->bank_name = $request->bank_name;
                    $bank->branch_address = $request->branch_address;
                    $bank->bank_account_no = $request->bank_account_no;
                    $bank->account_seeded_to_aadhar = $request->account_seeded_to_aadhar;
                    $bank->ifsc_code = $request->ifsc_code;
                    $bank->save();
                } else {

                    $bank = new BankDetail();
                    $bank->beneficiary_id = $data->beneficiary_id;
                    $bank->user_type = 'beneficiary';
                    $bank->bank_user_name = $request->bank_user_name;
                    $bank->bank_name = $request->bank_name;
                    $bank->branch_address = $request->branch_address;
                    $bank->bank_account_no = $request->bank_account_no;
                    $bank->account_seeded_to_aadhar = $request->account_seeded_to_aadhar;
                    $bank->ifsc_code = $request->ifsc_code;
                    $bank->save();
                }
            } else {
                return $this->responder->makeResult(false, 1067, []);
            }

            $response = ['application_id' => $data->id];
            return $this->responder->makeResult(true, 1043, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function addEditBankDetail(Request $request)
    {

        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'account_holder_name' => 'nullable|max:50|regex:/^[a-zA-Z ]+$/u',
                'bank_name' => 'nullable|max:50|regex:/^[a-zA-Z ]+$/u',
                'branch_address' => 'nullable',
                'bank_account_no' => 'nullable|numeric',
                'account_seeded_to_aadhar' => 'nullable|in:Yes,No',
                'ifsc_code' => 'nullable',
                'micr_code' => 'nullable',
            ]);

            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $bankDetails = BankDetail::where('installer_id', $user_id)->first();

            if ($bankDetails) {
                $bank = BankDetail::find($bankDetails->id);
            } else {
                $bank = new BankDetail();
                $bank->installer_id = $user_id;
                $bank->user_type = 'installer';
            }
            $bank->bank_user_name = $request->input('account_holder_name');
            $bank->bank_name = $request->input('bank_name');
            $bank->branch_address = $request->input('branch_address');
            $bank->bank_account_no = $request->input('bank_account_no');
            $bank->account_seeded_to_aadhar = $request->input('account_seeded_to_aadhar');
            $bank->ifsc_code = $request->input('ifsc_code');

            $bank->save();
            return $this->responder->makeResult(true, 1064, []);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function getBankDetail(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $bankDetails = BankDetail::where('installer_id', $user_id)->first();
            if ($bankDetails) {
                $response = [];
                $response['account_holder_name'] = $bankDetails->bank_user_name;
                $response['bank_name'] = $bankDetails->bank_name;
                $response['branch_address'] = $bankDetails->branch_address;
                $response['bank_account_no'] = $bankDetails->bank_account_no;
                $response['account_seeded_to_aadhar'] = $bankDetails->account_seeded_to_aadhar;
                $response['ifsc_code'] = $bankDetails->ifsc_code;
                return $this->responder->makeResult(true, 1065, $response);
            } else {
                return $this->responder->makeResult(true, 1054, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function smallBiogasApplicationCancelReasonList(Request $request)
    {
        try {
            $purpose = Config::get('constants.small_biogas_application_cancel_reason_list');
            if ($purpose)
                return $this->responder->makeResult(true, 1066, $purpose);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function smallBiogasApplicationCancellation(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required|exists:consumers,id',
                'cancel_reason_type' => 'required',
                'installer_cancel_remarks' => 'nullable',
            ]);

            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());



            $Consumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->where('status', '1')->count();
            if ($Consumer == 1) {
                $customer = Consumer::find($request->application_id);
                $customer->installer_cancel_reason = $request->cancel_reason_type;
                $customer->status = '2';
                $customer->installer_cancel_remarks = $request->installer_cancel_remarks;
                $customer->save();
                // customer log
                $this->ConsumerLog('2', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1068, []);
            } else {
                return $this->responder->makeResult(true, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function applicationVerification(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(false, 1007, $validator->errors());

            $Cons = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->where('status', '2')->count();
            if ($Cons == 1) {
                return $this->responder->makeResult(true, 'Applcition already verified', []);
            }

            $Consumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->whereIn('status', ['1'])->count();
            $returnedConsumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->whereIn('status', ['7'])->count();
            if ($Consumer == 1) {
                $customer = Consumer::find($request->application_id);
                $customer->status = '3';
                $customer->save();
                // customer log
                $this->ConsumerLog('3', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1072, []);
            } elseif($returnedConsumer == 1){
                $customer = Consumer::find($request->application_id);
                // $customer->status = '6';
                // $customer->inspector_status = '7';
                $customer->save();
                // customer log
                // $this->ConsumerLog('6', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1072, []);
            }
		    else {
                return $this->responder->makeResult(false, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function biogasPlantTypeList(Request $request)
    {
        try {
            $biogas_plant_type = Config::get('constants.appapi_biogas_plant_type');
            if ($biogas_plant_type)
                return $this->responder->makeResult(true, 1069, $biogas_plant_type);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function uploadSitePhotoBeforeInstallation(Request $request)
    {

        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required',
                'biogas_plant_type' => 'required|in:1,2,3',
                'picture' => 'required|image|max:5120',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $Consumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->where('status', '3')->count();

            // return $Consumer;
            $returnedConsumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->whereIn('status', ['7'])->count();
        
            if ($Consumer == 1) {


                $customer = Consumer::find($request->application_id);
                $customer->biogas_plant_type = $request->biogas_plant_type;
                $customer->status = '4';
                if ($request->hasFile('picture')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\installer\\before\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('picture'), $dir_path);
                    $customer->installer_upload_photo_before = $file['name'];
                }
                $customer->save();
                // customer log
                $this->ConsumerLog('4', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1070, []);
            }elseif($returnedConsumer == 1){
                $customer = Consumer::find($request->application_id);
                $customer->biogas_plant_type = $request->biogas_plant_type;
                // $customer->status = '4';
                if ($request->hasFile('picture')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\installer\\reverifyBefore\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('picture'), $dir_path);
                    $customer->reverify_installer_upload_photo_before = $file['name'];
                }
                // $customer->status = '6';
                // $customer->inspector_status = '7';
                $customer->save();
                // customer log
                // $this->ConsumerLog('6', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1070, []);
            } 
            else {
                return $this->responder->makeResult(true, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    ////////////////
    public function uploadSitePhotoAfterInstallation(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required',
                'picture' => 'required|image|max:5120',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $Consumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->where('status', '4')->count();
            $returnedConsumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->whereIn('status', ['7'])->count();
            if ($Consumer == 1) {
                $customer = Consumer::find($request->application_id);
                $customer->status = '5';
                if ($request->hasFile('picture')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\installer\\after\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('picture'), $dir_path);
                    $customer->installer_upload_photo_after = $file['name'];

                    // customer log
                    $this->ConsumerLog('5', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                }
                $customer->save();
                return $this->responder->makeResult(true, 1071, []);
            } elseif($returnedConsumer == 1){
                $customer = Consumer::find($request->application_id);
                $customer->biogas_plant_type = $request->biogas_plant_type;
                // $customer->status = '5';
                if ($request->hasFile('picture')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\installer\\reverifyAfter\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('picture'), $dir_path);
                    $customer->reverify_installer_upload_photo_after = $file['name'];
                }
                // $customer->status = '6';
                // $customer->inspector_status = '7';
                $customer->save();
                // customer log
                // $this->ConsumerLog('6', $request->application_id, $customer->beneficiary_id, $customer->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1071, []);
            }
            else {
                return $this->responder->makeResult(true, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function smallBiogasPlantInformation(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required|exists:consumers,id',
                'lat' => 'required',
                'long' => 'required'

            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $Cons = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->where('status', '6')->count();
            
            if ($Cons == 1) {
                return $this->responder->makeResult(true, 1073, []);
            }

            $Consumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->where('status', '5')->count();
            $returnedConsumer = Consumer::where('id', $request->application_id)->where('installer_id', $user_id)->whereIn('status', ['7'])->count();
            if ($Consumer == 1) {
                $data = new \App\Models\SmallBiogasPlantInformation();
                $data->application_id = $request->application_id;
                $data->user_id = $user_id;
                $data->suitable_plant = $request->suitable_plant;
                $data->suitable_plant_size = $request->suitable_plant_size;
                $data->user_service_cards = $request->user_service_cards;
                $data->contact_details = $request->contact_details;
                $data->save();

                $customer1 = Consumer::find($request->application_id);
                $customer1->plant_lat = $request->lat;
                $customer1->plant_long = $request->long;
                $customer1->status = '6';
                $customer1->save();

                // customer log
                $this->ConsumerLog('6', $request->application_id, $customer1->beneficiary_id, $customer1->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1073, []);
            } elseif($returnedConsumer == 1){
                $data = SmallBiogasPlantInformation::where('application_id',$request->application_id)->first();
                // $data->application_id = $request->application_id;
                // $data->user_id = $user_id;
                $data->suitable_plant = $request->suitable_plant;
                $data->suitable_plant_size = $request->suitable_plant_size;
                $data->user_service_cards = $request->user_service_cards;
                $data->contact_details = $request->contact_details;
                $data->save();

                $customer1 = Consumer::find($request->application_id);
                $customer1->reverify_plant_lat = $request->lat;
                $customer1->reverify_plant_long = $request->long;
                $customer1->status = '6';
                $customer1->inspector_status = '7';
                $customer1->save();

                // customer log
                $this->ConsumerLog('6', $request->application_id, $customer1->beneficiary_id, $customer1->sna_id, $user_id, 0);
                return $this->responder->makeResult(true, 1073, []);
            }
            else {
                return $this->responder->makeResult(true, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function getComplainList(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $response = [];
            $complains = Complain::where('installer_id', $user_id)->orderBy('complain_date', 'desc')->get();
            foreach ($complains as $key => $complain) {
                $response[$key]['complain_id'] = $complain->id;
                $response[$key]['application_id'] = $complain->application_id;
                $response[$key]['application_no'] = $complain->application_no;
                $response[$key]['site_visit_date_time'] = $complain->site_visit_date_time;
            }
            return $this->responder->makeResult(true, 1086, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function getComplainDetail(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validation = Validator::make($request->all(), ['complain_id' => 'required|integer|exists:complains,id']);
            if ($validation->fails())
                return $this->responder->makeResult(true, 1007, $validation->errors());
            $response = [];
            $complain = Complain::where('id', $request->complain_id)->where('installer_id', $user_id)->first();

            if (!$complain) {
                return $this->responder->makeResult(true, 1067, $response);
            }
            $workingStatus = Config::get('constants.working_status');
            $complainReasons = Config::get('constants.complain_reasons');
            $complainType = Config::get('constants.complain_type');
            $response['complain_id'] = $complain->id;
            $response['application_id'] = $complain->application_id;
            $response['application_no'] = $complain->application_no;
            $response['biogas_type'] = $complain->biogas_type;
            $response['beneficiary_id'] = $complain->beneficiary_id;
            $response['installer_id'] = $complain->installer_id;
            $response['complain_date'] = $complain->complain_date;

            $response['working_status'] = $workingStatus[$complain->working_status];
            $response['complain_reasons'] = $complainReasons[$complain->complain_reasons];
            if ($complain->complain_reasons == 4) {
                $response['issue_comment'] = $complain->issue_comment;
            }
            $response['complain_type'] = $complainType[$complain->complain_type];
            $response['site_visit_date_time'] = $complain->site_visit_date_time;
            $response['contact_number'] = $complain->contact_number;
            $response['comments'] = $complain->comments;
            return $this->responder->makeResult(true, 1087, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
}
