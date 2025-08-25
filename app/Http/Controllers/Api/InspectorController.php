<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inspector;
use App\Utils\Responder;
use App\Models\Installation;
use Illuminate\Http\Request;
use App\Models\Consumer;
use App\Models\Inspection;
use App\Models\BankDetail;
use App\Models\InstallationReviewLog;
use App\Traits\General;
use App\Policies\ApiPolicy;
use App\Http\Resources\InspectionDetailsResource;
use App\Utils\EmailSmsNotifications;
use App\Models\StateImplementingAgencyUser;
use Validator, Storage, PDF;
use DB;

class InspectorController extends Controller
{
    use General;
    private $dir_path;
    public function __construct()
    {
        $this->responder = new Responder();
        $this->apiPolicy = new ApiPolicy();
        $this->emailSmsNotifications = new EmailSmsNotifications();
    }
    public function getProfile(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $inspector = Inspector::getUserProfile($user_id);
            if ($inspector)
                return $this->responder->makeResult(true, 1004, $inspector);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }

    public function getApplicationList(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $applications = Consumer::select('id', 'consumer_id as application_id', 'name', 'email', 'inspector_status as status', 'sna_return_reasons', DB::raw('(CASE WHEN inspector_status = "8" THEN "Cancelled" WHEN inspector_status = "9" THEN "Verification by Inspector" WHEN inspector_status = "10" THEN "Completed" WHEN inspector_status = "11" THEN "Returned" ELSE ""  END) AS status_message'), 'inspector_return_count as inspector_return_flag', DB::raw('(CASE WHEN inspector_return_count = "0" THEN "true" WHEN inspector_return_count = "1" THEN "false" ELSE ""  END) AS inspector_return_flag'))->where('inspector_id', $user_id)->orderBy('inspector_assign_date', 'DESC')->get();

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

            $Consumer = Consumer::where('id', $application_id)->where('inspector_id', $user_id)->count();
            if ($Consumer == 1) {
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
                    'sub_districts.name as sub_district',
                    'districts.name as district',
                    'states.name as state',
                    'blocks.name as block',
                    'villages.name as village',
                    'localbodies.localbody_name as panchayat',
                    'wards.ward_name as ward',
                    'consumers.post as postoffice',
                    'consumers.status',
                    'consumers.installer_cancel_reason',
                    'consumers.installer_cancel_remarks',
                    'consumers.biogas_plant_type',
                    'consumers.installer_upload_photo_before',
                    'consumers.installer_upload_photo_after',
                    'consumers.plant_lat',
                    'consumers.plant_long',
                    'consumers.inspector_status',
                    'consumers.inspector_cancel_remarks',
                    'consumers.beneficiary_id',
                    'consumers.reverify_installer_upload_photo_before',
                    'consumers.reverify_installer_upload_photo_after',
                    'consumers.reverify_plant_lat',
                    'consumers.reverify_plant_long',
                    DB::raw('(CASE WHEN consumers.inspector_return_count = "0" THEN "true" WHEN consumers.inspector_return_count = "1" THEN "false" ELSE ""  END) AS inspector_return_flag')
                )
                    ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                    ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                    ->leftjoin('states', 'states.code', 'consumers.state_id')
                    ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                    ->leftjoin('villages', 'villages.code', 'consumers.village')
                    ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                    ->leftjoin('wards', 'wards.code', 'consumers.ward_no')
                    ->leftjoin('installers', 'installers.id', 'consumers.installer_id')
                    ->leftjoin('installations', 'installations.consumer_id', 'consumers.id')
                    ->where('consumers.id', $application_id)->first();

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
                } elseif ($query->localbody_type == '2') {
                    $response['purpose_biogas'] = 'Lightening';
                } else {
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
                $response['status'] = $query->inspector_status;
                $response['inspector_return_flag'] = $query->inspector_return_flag;

                $docBaseUrlBefore =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/before/');
                $docBaseUrlAfter =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/after/');
                 $docBaseUrlReverifyBefore =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/reverifyBefore/');
                $docBaseUrlReverifyAfter =  url('storage/documents/systems/smallBiogas/' . $application_id . '/installer/reverifyAfter/');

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
                $BankDetail = BankDetail::where('beneficiary_id', $query->beneficiary_id)->where('user_type', 'beneficiary')->first();
                $response['full_name'] = $BankDetail->bank_user_name ?? '';
                $response['account_no'] = $BankDetail->bank_account_no ?? '';
                $response['ifsc_code'] = $BankDetail->ifsc_code ?? '';
                $response['bank_name'] = $BankDetail->bank_name ?? '';
                $response['branch_address'] = $BankDetail->branch_address ?? '';
                $response['account_seeded_to_aadhar'] = $BankDetail->account_seeded_to_aadhar ?? '';

                $inspectionDetail = Inspection::where('application_id', $application_id)->where('inspector_id', $user_id)->first();

                if ($query->inspector_status == '8') {
                    $response['inspector_cancel_remarks'] = $query->inspector_cancel_remarks;
                }
                if ($query->inspector_status == '9' || $query->inspector_status == '10') {
                    $response['confirm_size'] = $inspectionDetail->confirm_size;
                    $response['confirm_application_no'] = $inspectionDetail->confirm_application_no;
                    $response['confirm_installer_name'] = $inspectionDetail->confirm_installer_name;
                    $response['confirm_account_details'] = $inspectionDetail->confirm_account_details;
                    $response['quality_of_biogas_plant'] = $inspectionDetail->quality_of_biogas_plant;
                    $response['linked_sanitary_toilet'] = $inspectionDetail->linked_sanitary_toilet;
                    $response['linked_slurry_filter_unit'] = $inspectionDetail->linked_slurry_filter_unit;
                    $response['flame_quality_biogas_stove'] = $inspectionDetail->flame_quality_biogas_stove;
                    $response['biogas_plant_cooking'] = $inspectionDetail->biogas_plant_cooking;
                    $response['quality_slurry_tank'] = $inspectionDetail->quality_slurry_tank;
                    $response['double_bunner_stove'] = $inspectionDetail->double_bunner_stove;
                    $response['service_cards'] = $inspectionDetail->service_cards;
                    $installed_plant_image =  url('storage/documents/systems/smallBiogas/' . $application_id . '/inspector/varification/');
                    $response['installed_plant_image'] = $installed_plant_image . '/' . $inspectionDetail->installed_plant_image;
                    if ($inspectionDetail->completion_certificate != '') {
                        $completion_certificate =  url('storage/documents/systems/smallBiogas/' . $application_id . '/inspector/completion_certificate/');
                        $response['completion_certificate'] = $completion_certificate . '/' . $inspectionDetail->completion_certificate;
                    }
                }


                return $this->responder->makeResult(true, 1063, $response);
            } else {
                return $this->responder->makeResult(true, 1067, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function applicationVerification(Request $request)
    {

        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required|exists:consumers,id',
                'confirm_size' => 'required|in:Yes,No',
                'confirm_application_no' => 'required|in:Yes,No',
                'confirm_installer_name' => 'required|in:Yes,No',
                'confirm_account_details' => 'required|in:Yes,No',
                'quality_of_biogas_plant' => 'required|in:Yes,No',
                'linked_sanitary_toilet' => 'required|in:Yes,No',
                'linked_slurry_filter_unit' => 'required|in:Yes,No',
                'flame_quality_biogas_stove' => 'required|in:Yes,No',
                'biogas_plant_cooking' => 'required|in:Yes,No',
                'quality_slurry_tank' => 'required|in:Poor,Better,Best',
                'double_bunner_stove' => 'required|in:Yes,No',
                'service_cards' => 'required|in:Yes,No',
                'installed_plant_image' => [
                    'required',
                    'image',
                    'max:1048', // Max file size 1MB
                ],
            ], [
                'installed_plant_image.required' => 'The completion certificate is required.',
                'installed_plant_image.image' => 'The file must be an image (jpeg, png, bmp, gif, svg, or webp).',
                'installed_plant_image.max' => 'The completion certificate must not exceed 1MB in size.',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());


            $Consumer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '7')->count();
            $returnedConsumer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '11')->count();
            if ($Consumer == 1) {

                $inspection = new Inspection();
                $inspection->inspector_id = $user_id;
                $inspection->application_id = $request->application_id;
                $inspection->confirm_size = $request->confirm_size;
                $inspection->confirm_application_no = $request->confirm_application_no;
                $inspection->confirm_installer_name = $request->confirm_installer_name;
                $inspection->confirm_account_details = $request->confirm_account_details;
                $inspection->quality_of_biogas_plant = $request->quality_of_biogas_plant;
                $inspection->linked_sanitary_toilet = $request->linked_sanitary_toilet;
                $inspection->linked_slurry_filter_unit = $request->linked_slurry_filter_unit;
                $inspection->flame_quality_biogas_stove = $request->flame_quality_biogas_stove;
                $inspection->biogas_plant_cooking = $request->biogas_plant_cooking;
                $inspection->quality_slurry_tank = $request->quality_slurry_tank;
                $inspection->double_bunner_stove = $request->double_bunner_stove;
                $inspection->service_cards = $request->service_cards;


                if ($request->hasFile('installed_plant_image')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\inspector\\varification\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('installed_plant_image'), $dir_path);
                    $inspection->installed_plant_image = $file['name'];
                }
                $inspection->save();
                $customer1 = Consumer::find($request->application_id);
                $customer1->inspector_status = '9';
                $customer1->save();

                //customer log
                $this->ConsumerLog('9', $request->application_id, $customer1->beneficiary_id, $customer1->sna_id, 0, $user_id);
                return $this->responder->makeResult(true, 1072, []);
            } elseif ($returnedConsumer == 1) {
                $inspection = Inspection::where('application_id', $request->application_id)->first();
                $inspection->inspector_id = $user_id;
                $inspection->application_id = $request->application_id;
                $inspection->confirm_size = $request->confirm_size;
                $inspection->confirm_application_no = $request->confirm_application_no;
                $inspection->confirm_installer_name = $request->confirm_installer_name;
                $inspection->confirm_account_details = $request->confirm_account_details;
                $inspection->quality_of_biogas_plant = $request->quality_of_biogas_plant;
                $inspection->linked_sanitary_toilet = $request->linked_sanitary_toilet;
                $inspection->linked_slurry_filter_unit = $request->linked_slurry_filter_unit;
                $inspection->flame_quality_biogas_stove = $request->flame_quality_biogas_stove;
                $inspection->biogas_plant_cooking = $request->biogas_plant_cooking;
                $inspection->quality_slurry_tank = $request->quality_slurry_tank;
                $inspection->double_bunner_stove = $request->double_bunner_stove;
                $inspection->service_cards = $request->service_cards;


                if ($request->hasFile('installed_plant_image')) {
                    // return 22;
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\inspector\\Reverification\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('installed_plant_image'), $dir_path);
                    $inspection->reinspected_installed_plant_image = $file['name'];
                    // return $inspection->reinspected_installed_plant_image;
                }
                $inspection->save();
                $customer1 = Consumer::find($request->application_id);
                $customer1->inspector_status = '9';
                $customer1->is_verified = '0';  // again making in pending status
                $customer1->save();

                //customer log
                $this->ConsumerLog('9', $request->application_id, $customer1->beneficiary_id, $customer1->sna_id, 0, $user_id);
                return $this->responder->makeResult(true, 1072, []);
            } else {
                return $this->responder->makeResult(false, 1075, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function applicationInspection(Request $request)
    {
        $headers = getallheaders();
        $user_id = $request->header('id');
        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(false, 1007, $validator->errors());

            $Cons = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->count();
            if ($Cons != 1) {
                return $this->responder->makeResult(true, 'Something went wrong', []);
            }

            $Consumer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('inspector_status', '7')->count();
            if ($Consumer == 1) {
                $customer = Consumer::find($request->application_id);
                $customer->inspector_status = '9';
                $customer->save();
                // customer log
                $this->ConsumerLog('9', $request->application_id, $customer->beneficiary_id, $customer->sna_id, 0, $user_id);
                return $this->responder->makeResult(true, 1072, []);
            } else {
                return $this->responder->makeResult(false, 1075, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function getDashboardData(Request $request)
    {

        $headers = getallheaders();
        $user_id = $request->header('id');
        $response = [];
        try {
            if ($user_id) {
                $response = [
                    'total_application' => Consumer::where('inspector_id', $user_id)->count(),
                    'inspections_completed' => Consumer::where('inspector_id', $user_id)->where('inspector_status', '10')->count(),
                    'cancel_application' => Consumer::where('inspector_id', $user_id)->where('inspector_status', '8')->count(),
                    'returned_application' => Consumer::where('inspector_id', $user_id)->where('is_verified', '4')->count(),
                ];
            }
            return $this->responder->makeResult(true, 1047, $response);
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
                'action' => 'required|in:return,reject',
                'inspector_cancel_remarks' => 'required_if:action,return',
                'inspector_reject_remarks' => 'required_if:action,reject'
            ]);

            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());


            if ($request->action == 'return') {
                $Consumer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '7')->where('inspector_return_count',0)->count();
                if ($Consumer == 1) {
                    $customer = Consumer::find($request->application_id);
                    $customer->inspector_cancel_remarks = $request->inspector_cancel_remarks;
                    $customer->inspector_status = '8';   // Returned to Installer (by inspector)
                    $customer->status = '7';      // Returned to Installer (by inspector)
                    $customer->inspector_return_count = '1';      // count increment
                    $customer->save();
                    // customer log
                    $this->ConsumerLog('17', $request->application_id, $customer->beneficiary_id, $customer->sna_id, 0, $user_id);
                    return $this->responder->makeResult(true, 1068, []);
                } else {
                    // return 22;
                    return $this->responder->makeResult(true, 1067, ['return cannot be more than one']);
                }
            }else{
                $Consumer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '7')->where('inspector_status', '9')->count();
                if ($Consumer == 1) {
                    $customer = Consumer::find($request->application_id);
                    $customer->inspector_reject_remarks = $request->inspector_reject_remarks;
                    $customer->inspector_status = '12';  // Rejected by inspector
                    $customer->status = '8';      // Rejected by inspector
                    $customer->save();
                    // customer log
                    $this->ConsumerLog('19', $request->application_id, $customer->beneficiary_id, $customer->sna_id, 0, $user_id);
                    return $this->responder->makeResult(true, 1068, []);
                } else {
                    return $this->responder->makeResult(true, 1067, []);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function smallBiogasApplicationFinalInspection(Request $request)
    {

        $headers = getallheaders();
        $user_id = $request->header('id');

        try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required|exists:consumers,id',
                // 'completion_certificate' => [
                //     'required',
                //     'image',
                //     'max:1048', // Max file size 1MB
                // ],
            ], [
                // 'completion_certificate.required' => 'The completion certificate is required.',
                // 'completion_certificate.image' => 'The file must be an image (jpeg, jpg, png, bmp, gif, svg, or webp).',
                // 'completion_certificate.max' => 'The completion certificate must not exceed 1MB in size.',
            ]);
            // return response()->json(['HEllo']);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());
            // if ($validator->fails()) {
            //     return response()->json([
            //         'status' => false,
            //         'message' => 'Validation error',
            //         'errors' => $validator->errors(),
            //     ], 422);
            // }

            $count = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '9')->count();
            $returnCount = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '11')->count();
            if ($count == 1) {
                $customer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '9')->first();
                $inspection_id = Inspection::where('application_id', $request->application_id)->value('id');
                $inspection = Inspection::find($inspection_id);
                if ($request->hasFile('completion_certificate')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\inspector\\completion_certificate\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('completion_certificate'), $dir_path);
                    $inspection->completion_certificate = $file['name'];
                }
                $inspection->save();
                $customer = Consumer::find($request->application_id);
                $customer->inspector_status = '10';
                $customer->save();
                // customer log
                $this->ConsumerLog('10', $request->application_id, $customer->beneficiary_id, $customer->sna_id, 0, $user_id);
                return $this->responder->makeResult(true, 1076, []);
            } elseif ($returnCount == 1) {
                $customer = Consumer::where('id', $request->application_id)->where('inspector_id', $user_id)->where('status', '6')->where('inspector_status', '9')->first();
                $inspection_id = Inspection::where('application_id', $request->application_id)->value('id');
                $inspection = Inspection::find($inspection_id);
                if ($request->hasFile('completion_certificate')) {
                    $folder_name = $request->application_id;
                    $dir_path = 'systems\\smallBiogas\\' . $folder_name . '\\inspector\\completion_certificate\\';
                    Storage::disk('filestore')->makeDirectory($dir_path);
                    $file = $this->uploadFile($request->file('completion_certificate'), $dir_path);
                    $inspection->completion_certificate = $file['name'];
                }
                $inspection->save();
                $customer = Consumer::find($request->application_id);
                $customer->inspector_status = '10';
                $customer->is_verified = '0';   // again making in pending status
                $customer->save();
                // customer log
                $this->ConsumerLog('10', $request->application_id, $customer->beneficiary_id, $customer->sna_id, 0, $user_id);
                return $this->responder->makeResult(true, 1076, []);
            } else {
                return $this->responder->makeResult(true, 1077, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }
    public function downloadCompletionForm(Request $request)
    {

        $headers = getallheaders();
        $user_id = $request->header('id');

        // try {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required|exists:consumers,id',
            ]);
            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            $application_id = $request->application_id;
            $details = Consumer::select('consumers.*', 'state_implementing_agency_users.name as sia_name', 'state_implementing_agency_users.address', 'sub_districts.name as sub_district', 'districts.name as district', 'states.name as state', 'blocks.name as block', 'villages.name as village', 'localbodies.localbody_name as panchayat', 'wards.ward_name as ward')->join('state_implementing_agency_users', 'state_implementing_agency_users.id', 'consumers.sna_id')
                ->leftjoin('sub_districts', 'sub_districts.code', 'consumers.sub_district_id')
                ->leftjoin('districts', 'districts.code', 'consumers.district_id')
                ->leftjoin('states', 'states.code', 'consumers.state_id')
                ->leftjoin('blocks', 'blocks.code', 'consumers.block')
                ->leftjoin('villages', 'villages.code', 'consumers.village')
                ->leftjoin('localbodies', 'localbodies.code', 'consumers.panchayat')
                ->leftjoin('wards', 'wards.code', 'consumers.ward_no')
                ->where('consumers.id', $application_id)->first();
                view()->share('details', $details);
                $headers = header("Content-Type: application/pdf");
                $pdf = PDF::loadView('backend.state-implementing-agency.pdf.completionFormPDF')->setPaper('a4', 'landscape');
                // return $pdf;
            // return $pdf->download('certificate.pdf');
            $dir_path = 'systems\\smallBiogas\\' . $application_id . '\\inspector\\generate_completion_certificate\\';
            $pdf_name = $dir_path . $application_id . '_CompletionForm.pdf';
            Storage::disk('filestore')->put($pdf_name, $pdf->output());


            $biogas_completion_form =  url('storage/documents/systems/smallBiogas/' . $application_id . '/inspector/generate_completion_certificate/' . $application_id . '_CompletionForm.pdf');

            if ($biogas_completion_form)
                return $this->responder->makeResult(true, 1078, $biogas_completion_form);
        // } catch (\Exception $e) {
        //     return $this->responder->makeResult(false, 1001, $e->getMessage());
        // }
    }
}
