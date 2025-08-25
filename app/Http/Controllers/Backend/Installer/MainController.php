<?php

namespace App\Http\Controllers\Backend\Installer;

use App\Models\State;
use App\Traits\General;
use App\Models\Consumer;
use App\Models\SubDistrict;
use App\Models\Installation;
use App\Models\InstallationReviewLog;
use App\Models\BiogasModel;
use App\Models\InstallationCapacity;
use App\Models\MaintenanceRegistry;
use App\Models\Installerbeneficiarylog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\FormValidator;

use DB, URL, Auth, Hash, Storage, Config, Gate,Validator;

class MainController extends Controller
{
    use General;

    public function __construct()
    {}

    public function index()
    {
        $dashboard = new Dashboard();
        $data = $dashboard->getInstallerDashboardData();
        $auditData = array('action_type'=>'1','description'=>'User Viewed Installer Dashboard','user_type'=>'4');
                $this->auditTrail($auditData);
        return view('backend.installer.dashboard', compact('data'));
    }
    public function assignApplication(Request $request){ 
        
     $instraller_id=Auth::user()->id;    
     $from_date = NULL; $to_date = NULL;$filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
           
        }
      
         if($from_date!=null && $to_date!=null){
       $applications=Consumer::where('installer_id',$instraller_id)->where('installer_status',2)->whereBetween('updated_at', [$from_date , $to_date.' 23:59:59'])->get();
}else{
      $applications=Consumer::where('installer_id',$instraller_id)->get();
}
//    echo "<pre>";
//    print_r($applications);
//    die;
         /*************************Audit Trail Start**********************************/
//         $auditData = array('action_type'=>'1','description'=>'Manage Target SNA LIST','user_type'=>'1');
//         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
        return view('backend.installer.assignApplicationList', compact('applications','filters'));
    }
    public function previewDocs($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
                $filePath = 'systems/'.base64_decode($consumerId).'/'.base64_decode($folder);
                $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
                return view('auth.preview', compact('filePath'));
    }

    public function downloadDoc($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
                $filePath = 'systems/'.base64_decode($consumerId).'/'.base64_decode($folder);
                $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
                return Storage::disk('filestore')->download($filePath);
    }
    public function viewPopupSmallBiogasList(Request $request) {
        $user_id = Auth::user()->id;
        $ids = $request->get('ids');

        $data = Consumer::getSmallBiogasDataReportPrivew($ids);

        $html = "";

        foreach ($data as $value) {
            $localbody_type = $value['localbody_type'] = 1 ? 'RURAL' : 'URBAN';
            $toilet_linked = $value['toilet_linked'] = 1 ? 'Yes' : 'No';
            $existing_biogas_plant = $value['existing_biogas_plant'] = 1 ? 'Yes' : 'No';
            $lpg_connection = $value['lpg_connection'] = 1 ? 'Yes' : 'No';
            $slurry_filter_unit = $value['slurry_filter_unit'] = 1 ? 'Yes' : 'No';
            $purpose_biogas = $value['purpose_biogas'] = 1 ? 'Cooking' : 'Lightening';
            $number_of_cattle = $value['number_of_cattle'] = 1 ? 'Yes' : 'No';

            $html .= "<table class='table' style='background-color:#f1f1f1;'><tbody>";
            $html .= "<tr><td>Application ID: <b>" . $value['consumer_id'] . "</b></td><td></td></tr>";
            $html .= "<tr><td>Name</td><td>" . $value['name'] . "</td></tr>";
            $html .= "<tr><td>Contact Number</td><td>" . $value['phone'] . "</td></tr>";
            $html .= "<tr><td>Email</td><td>" . $value['email'] . "</td></tr>";
            $html .= "<tr><td colspan='2'><strong>Address Details</strong></td></tr>";
            $html .= "<tr><td>House No.and Name</td><td>" . $value['house_no'] . "</td></tr>";
            if ($value['ward_no'] != "")
                $html .= "<tr><td>Ward No</td><td>" . $value['ward_name'] . "</td></tr>";
            $html .= "<tr><td>Panchayat / Municipal Corporation</td><td>" . $value['localbody_name'] . "</td></tr>";
            $html .= "<tr><td>Village / Area</td><td>" . $value['village_name'] . "</td></tr>";
            $html .= "<tr><td>Localbody Type</td><td>" . $localbody_type . "</td></tr>";
            $html .= "<tr><td>Block</td><td>" . $value['blocks_name'] . "</td></tr>";
            $html .= "<tr><td>Sub District</td><td>" . $value['sub_districts_name'] . "</td></tr>";
            $html .= "<tr><td>District</td><td>" . $value['district_name'] . "</td></tr>";
            $html .= "<tr><td>State</td><td>" . $value['state_name'] . "</td></tr>";
            $html .= "<tr><td><strong>Other Details</strong></td><td></td></tr>";
            $html .= "<tr><td>Do you require toilet linked biogas plants?</td><td>" . $toilet_linked . "</td></tr>";
            $html .= "<tr><td>Do you already have a biogas plant installed?</td><td>" . $existing_biogas_plant . "</td></tr>";
            $html .= "<tr><td>Interested in taking loan from bank? </td><td>" . $value['bank_loan'] . "</td></tr>";
            $html .= "<tr><td>Has LPG connection?</td><td>" . $lpg_connection . "</td></tr>";
            $html .= "<tr><td>Intrested in biogas for..</td><td>" . $purpose_biogas . "</td></tr>";
            $html .= "<tr><td>Do you require biogas slurry filter unit?</td><td>" . $slurry_filter_unit . "</td></tr>";
            $html .= "<tr><td>Number of cattle available </td><td>" . $number_of_cattle . "</td></tr>";
            $html .= "<tr><td>Comment</td><td>" . $value['comment'] . "</td></tr>";
            $html .= "</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
        }
        echo $html;
        die;
    }
    function installerRemark(Request $request,$application_id){
       $instraller_id=Auth::user()->id;    
       $application_id = base64_decode($application_id);
      if($request->isMethod('post')){ 
           $installer_certificate="";
           $dir_path = 'systems\\InstallerCertificate\\';
            Storage::disk('filestore')->makeDirectory($dir_path);
                if($request->hasFile('installer_certificate')){
                    $file= $this->uploadFile($request->file('installer_certificate'), $dir_path);
                    $installer_certificate=$file['name'];
                } 
       if(Consumer::where('id',$application_id)->update(['installer_status'=>$request->status,'installer_comment'=>$request->remark,'installer_certificate'=>$installer_certificate]))
       {
//           $this->validate($request, [
//          'status' => 'required',
//          'remarks' => 'required',
//       ]);
      $nstallerbeneficiarylog = new  Installerbeneficiarylog();
      $nstallerbeneficiarylog->installer_id=$instraller_id;
      $nstallerbeneficiarylog->application_id=$application_id;
      $nstallerbeneficiarylog->status=$request->status;
      $nstallerbeneficiarylog->remarks=$request->remarks;
     
      $nstallerbeneficiarylog->save();
       }
         return redirect()->back()->with("status","remarks  added successfully !");
      }
      $logs=Installerbeneficiarylog::where('installer_id',$instraller_id)->where('application_id', $application_id)->get();
      $consumer=Consumer::where('id',$application_id)->first();
    
//    echo "<pre>";
//    print_r($applications);
//    die;
         /*************************Audit Trail Start**********************************/
//         $auditData = array('action_type'=>'1','description'=>'Manage Target SNA LIST','user_type'=>'1');
//         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
        return view('backend.installer.installerRemark', compact('logs','consumer'));
}
}