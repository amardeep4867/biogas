<?php

namespace App\Http\Controllers\Backend\SIA;
 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
use App\Models\Installer;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\FormValidator;
use App\Models\State;
use App\Models\District;
use App\Models\Beneficiary;
use App\Models\SubDistrict;
use App\Models\Block;
use App\Models\Village;
use App\Models\Panchayat;
use App\Models\Ward;
use App\Models\MonthlyReportSNA;
use App\Models\MonthlyReportSNALog;
use App\Models\StateImplementingAgencyUser;
use App\Models\Year;
use App\Utils\EmailSmsNotifications;
use DB,URL,Auth,Hash,Storage,Validator,Config,Gate,PDF;

class ReportsSNAController extends Controller
{
   use General;
   public function __construct()
   {
    $this->emailSmsNotifications = new EmailSmsNotifications();
}
function reportMediumBelow10kwBiogas(Request $request){

    $state = NULL;$from_date = NULL; $to_date = NULL; $status = NULL; $filters=[];
    if($request->isMethod('post')){
        if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') $from_date = $request->filter['from_date'];
        if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = $request->filter['to_date'];
        if($request->filter['status']!=NULL) $status = $request->filter['status'];
        $filters = $request->filter;
    }
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed medium below10kw Biogas Report Section','user_type'=>'2');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    $mediumBiogasData = mediumBiogasPlantBelow10KW::getMediumBelowBiogasDataReport($state, $status, $from_date);
    return view('backend.state-implementing-agency.reportMediumBelow10kwBiogas', compact('mediumBiogasData'));
}
function reportMediumAbove10kwBiogas(Request $request){
    $state = NULL;$from_date = NULL; $to_date = NULL; $status = NULL; $filters=[];
    if($request->isMethod('post')){
        if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') $from_date = $request->filter['from_date'];
        if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = $request->filter['to_date'];
        if($request->filter['status']!=NULL) $status = $request->filter['status'];
        $filters = $request->filter;
    }
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed medium above10kw Biogas Report Section','user_type'=>'2');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    $mediumBiogasData = mediumBiogasPlantAbove10KW::getMediumAboveBiogasDataReport($state, $status, $from_date);
    return view('backend.state-implementing-agency.reportMediumAbove10kwBiogas', compact('mediumBiogasData'));
}

function previewMediumBelowReportSNA(Request $request){
    $user_id=Auth::user()->id;
    $ids=$request->get('ids');
    $data = mediumBiogasPlantBelow10KW::getMediumBelowReportPrivew($ids);

    $html="";
    foreach($data as $value)
    { 
        if($value['status'] == '1')
        {
           $status='<span style="color:green">Verified</span>';
       }
       elseif($value['status'] == '2')
       {
        $status='<span style="color: #9b35ce;">Partial Approved</span>';
    }
    elseif($value['status'] == '3')
    {
       $status='<span style="color:red">Rejected</span>';
   }
   elseif($value['status'] == '4'){
    $status='<span style="color:blue">Forwarded</span>';
}
else{
    $status='<span>Pending</span>';
}  

$status_by_mnre="";
if($value['status_by_mnre'] == '1')
{
   $status_by_mnre='<span style="color:green">Verified</span>';
}
elseif($value['status_by_mnre'] == '2')
{
    $status_by_mnre='<span style="color: #9b35ce;">Partial Approved</span>';
}
elseif($value['status_by_mnre'] == '3')
{
   $status_by_mnre='<span style="color:red">Rejected</span>';
}

$docBaseUrl =base_path().'/'.Auth::getDefaultDriver().'/download-file/reportfile_by_mnre/mediumBelow10kw/';

$html.="<table class='table' style='background-color:#f1f1f1;'><tbody>";
$html.="<tr><td>Application Id: <b>".$value['application_id']."</b></td><td>Status:  ".$status."</td></tr>";
$html.="<tr><td colspan='2'>SNA Remarks: ".$value['sna_remarks']."</td></tr>";
$html.="<tr><td colspan='2'>Forword to mnre Remarks: ".$value['mnre_remarks_by_sna']."</td></tr>";
if($value['status_by_mnre']!=0)
{
   $html.="<tr><td>Status By MNRE:</td><td colspan='2'>".$status_by_mnre."</td></tr>";
   $html.="<tr><td>MNRE Remarks:</td><td>".$value['remarks_by_mnre_report']."</td></tr>";
   $html.="<tr><td>MNRE Upload Principal Approval File:</td><td><a href=".$docBaseUrl.$value['upload_file_by_mnre_report']." target='_blank'>View</a></td></tr>";
}
$html.="<tr><td>
Name of state Govt. Nodal Deptt. / Nodal Agency / BDTC/ KVIC other Approved Organization</td><td>".$value['organization_name']."</td></tr>";
$html.="<tr><td>Address of state Govt. Nodal Deptt./Nodal Agency/BDTC/ KVIC other Approved Organization</td><td>".$value['organization_address']."</td></tr>";
$html.="<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_name']."</td></tr>";


$html.="<tr><td>State</td><td>".$value['project_name']."</td></tr>";
$html.="<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_name']."</td></tr>";
$html.="<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_name']."</td></tr>";
$html.="<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_name']."</td></tr>";
$html.="<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_name']."</td></tr>";

$html.="<tr><td>Address of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_address']."</td></tr>";
$html.="<tr><td>Details of site indicating location and address with expected load and use of electricity or biogas for thermal applications</td><td>".$value['applications_details']."</td></tr>";
$html.="<tr><td>Capacity of biogas plant (cubic meter per day/per hour)</td><td>".$value['capacity']."</td></tr>";
$html.="<tr><td>Mention details of cattles</td><td>".$value['cattles_details']."</td></tr>";
$html.="<tr><td>Any other source of waste (goats, pigs, poultry diary effluent, food, kitchen, Agro/ Food processing waste etc.)</td><td>".$value['other_sources']."</td></tr>";
$html.="<tr><td>Name of manufacturer/supplier and cost of 100% biogas engines, DG-Genset and associated control panel etc')</td><td>".$value['manufacturer_name']."</td></tr>";
$html.="<tr><td>Required daily demand /power in KWh/day')</td><td>".$value['required_daily_power']."</td></tr>";
$html.="<tr><td>Required amount of biogas generation daily( in cubic metre) including cooking/ heating/cooling etc.(Kcal requirement per day for thermal energy applications)</td><td>".$value['biogas_generation']."</td></tr>";
$html.="<tr><td>No. of biogas plants units with capacity of each cubic metre proposed</td><td>".$value['no_of_plants']."</td></tr>";

$html.="<tr><td>Estimated actual cost worked out by concerned user agency /manufacturer and verified by concerned SND / SNA / KVIC /BDTC etc</td><td>".$value['operational_hours']."</td></tr>";
$html.="<tr><td>Do you already have a biogas plant installed?</td><td>".$value['operational_hours']."</td></tr>";
$html.="<tr><td>Proposed operational hours per day entirely based on Biogas (100% biogas utilization basis)</td><td>".$value['actual_cost']."</td></tr>";
$html.="<tr><td>Total estimated project cost (in Rs.)</td><td>".$value['project_cost']."</td></tr>";
$html.="<tr><td>Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)</td><td>".$value['amount_of_cfa']."</td></tr>";
$installers = Installer::getAllSNAInstaller();
$html.="<tr><td>Assign Installer</td><td><select class='form-control' onchange=assignInstallerBiogas(this.value,".$value['id'].",'below')>";
 $html.="<option value=''>-- Assign Installer -- </option>";
foreach($installers as $installer)
{
     $selected=$value['installer_id']==$installer->id?'selected':'';
      $html.="<option value=".$installer->id." ".$selected."> ".$installer->name.' ('.$installer->email.')'."  </option>";
}            
$html.="</select></td></tr>";
$html.="</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
}
echo $html;
die;
}
public function reportMediumBelowPdf(Request $request){
    $ids=$request->get('id');
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'6','description'=>'Report Medium Below 10kw PDF Downloaded','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail End**********************************/
    $filters=[];
    $reports = mediumBiogasPlantBelow10KW::getMediumBelowReportPrivew($ids);
    view()->share('reports',$reports);
    $headers = header("Content-Type: application/pdf");
    if($request->has('download')){
        $pdf = PDF::loadView('backend.state-implementing-agency.reportMediumBiogasBelow10kwPDF');
           //Storage::put('public/invoice1.pdf', $pdf->output());
        return $pdf->download('report-medium-below10kw-biogas.pdf',$headers);
    }
}
function reportSendToMNREMediumBelowBiogas(Request $request){
 $ids=explode(',',$request->get('ids'));
 /*************************Audit Trail Start**********************************/
 $auditData = array('action_type'=>'3','description'=>'Report send to mnre','user_type'=>'1');
 $this->auditTrail($auditData);
 /*************************Audit Trail End**********************************/
 foreach($ids as $id)
 {
   mediumBiogasPlantBelow10KW::where('id',$id)->update(['status'=>'4']);
   $data_log=new MediumPlantBelowLog();
   $data_log->application_id=$id;
   $data_log->status=4;
   $data_log->save();
}
echo 1; 
die;  
}
function previewMediumAboveReportSNA(Request $request){
    $user_id=Auth::user()->id;
    $ids=$request->get('ids');
    $data = mediumBiogasPlantAbove10KW::getMediumAboveReportPrivew($ids);

    $html="";
    foreach($data as $value)
    { 
        if($value['status'] == '1')
        {
           $status='<span style="color:green">Verified</span>';
       }
       elseif($value['status'] == '2')
       {
        $status='<span style="color: #9b35ce;">Partial Approved</span>';
    }
    elseif($value['status'] == '3')
    {
       $status='<span style="color:red">Rejected</span>';
   }
   elseif($value['status'] == '4'){
    $status='<span style="color:blue">Forwarded</span>';
}
else{
    $status='<span>Pending</span>';
}  
$status_by_mnre="";
if($value['status_by_mnre'] == '1')
{
   $status_by_mnre='<span style="color:green">Verified</span>';
}
elseif($value['status_by_mnre'] == '2')
{
    $status_by_mnre='<span style="color: #9b35ce;">Partial Approved</span>';
}
elseif($value['status_by_mnre'] == '3')
{
   $status_by_mnre='<span style="color:red">Rejected</span>';
}

$docBaseUrl =base_path().'/'.Auth::getDefaultDriver().'/download-file/reportfile_by_mnre/mediumAbove10kw/';

$html.="<table class='table' style='background-color:#f1f1f1;'><tbody>";
$html.="<tr><td>Application Id: <b>".$value['application_id']."</b></td><td>Status:  ".$status."</td></tr>";
$html.="<tr><td colspan='2'>SNA Remarks: ".$value['sna_remarks']."</td></tr>";
$html.="<tr><td colspan='2'>Forword to mnre Remarks: ".$value['mnre_remarks_by_sna']."</td></tr>";
if($value['status_by_mnre']!=0)
{
   $html.="<tr><td>Status By MNRE:</td><td colspan='2'>".$status_by_mnre."</td></tr>";
   $html.="<tr><td>MNRE Remarks:</td><td>".$value['remarks_by_mnre_report']."</td></tr>";
   $html.="<tr><td>MNRE Upload Principal Approval File:</td><td><a href=".$docBaseUrl.$value['upload_file_by_mnre_report']." target='_blank'>View</a></td></tr>";
}
$html.="<tr><td>Beneficiary name</td><td>".$value['beneficiary_name']."</td></tr>";
$html.="<tr><td>Beneficiary Address</td><td>".$value['beneficiary_address']."</td></tr>";
$html.="<tr><td>State</td><td>".$value['state_name']."</td></tr>";
$html.="<tr><td>District</td><td>".$value['district_name']."</td></tr>";
$html.="<tr><td>Sub District</td><td>".$value['sub_district_name']."</td></tr>";
$html.="<tr><td>GPS of Plant site</td><td>".$value['gps']."</td></tr>";

$html.="<tr><td>Contact Number of Plant site</td><td>".$value['contact_number']."</td></tr>";
$html.="<tr><td>Name of address of the State Agency/BDTC who propose to undertake the work</td><td>".$value['state_agency_name']."</td></tr>";
$html.="<tr><td>Category</td><td>".$value['category']."</td></tr>";
$html.="<tr><td>Proposed use of generated power with detailed configuration</td><td>".$value['generated_power']."</td></tr>";
$html.="<tr><td>Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)</td><td>".$value['required_biogas']."</td></tr>";
$html.="<tr><td>Proposed size of Biogas plant (m3)</td><td>".$value['plant_size']."</td></tr>";
$html.="<tr><td>Available population of cattle</td><td>".$value['cattles']."</td></tr>";
$html.="<tr><td>Any other source of waste like goats, pigs, poultry dairy effluent , food & kitchen , Agro/ Food processing waste etc</td><td>".$value['other_sources']."</td></tr>";
$html.="<tr><td>Contact Number of Plant site</td><td>".$value['contact_number']."</td></tr>";

$html.="<tr><td>Agricultural waste (in kg)</td><td>".$value['agricultural_waste']."</td></tr>";
        // $html.="<tr><td>Other degradable biomass (in kg)</td><td>".$value['operational_hours']."</td></tr>";
$html.="<tr><td>Number of latrine attached</td><td>".$value['latrine_attached_no']."</td></tr>";
$html.="<tr><td>Number of users</td><td>".$value['users_no']."</td></tr>";
$html.="<tr><td>Availability of land for proposed biogas plant and housing generator</td><td>".$value['land_for_plant']."</td></tr>";

        // $html.="<tr><td>Procurement and commissioning details</td><td>".$value['amount_of_cfa']."</td></tr>";
$html.="<tr><td>Estimated quantum of power to be generated through biogas plant, keeping in view the minimum 10 hours daily operation of the proposed power plant entirely based on Biogas generation</td><td>".$value['quantum_power']."</td></tr>";
        // $html.="<tr><td>Proposed electrical load distribution with biogas power plant</td><td>".$value['amount_of_cfa']."</td></tr>";
$html.="<tr><td>Types of engine proposed for power generation</td><td>".$value['engine_type']."</td></tr>";
$html.="<tr><td>Capacity of engine/dual fuel (used with bio fuel only)/Biogas micro turbines etc. (in kVA)</td><td>".$value['engine_capacity']."</td></tr>";
        // $html.="<tr><td>Cost of biogas engine or dual fuel engine</td><td>".$value['amount_of_cfa']."</td></tr>";
$html.="<tr><td>Cost of proposed biogas plant (in Rs)</td><td>".$value['plant_cost']."</td></tr>";
$html.="<tr><td>Manure Management and Handling system including safe and neat disposal for sale of Bio-manure</td><td>".$value['manure_management']."</td></tr>";
$html.="<tr><td>Approximate cost of electricity may be generated through Biogas (kWh/ day)</td><td>".$value['electricity_cost']."</td></tr>";
        // $html.="<tr><td>Funding of projects</td><td>".$value['amount_of_cfa']."</td></tr>";
$html.="<tr><td>Source of funds for meeting operation and maintenance cost of system</td><td>".$value['maintenance_funds']."</td></tr>";
        // $html.="<tr><td>Undertaking from State Nodal Deptt/Agencies/BDTC</td><td>".$value['amount_of_cfa']."</td></tr>";
$html.="<tr><td>Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal</td><td>".$value['mechanism_to_transfer']."</td></tr>";
$html.="<tr><td>Any other information regarding the project</td><td>".$value['project_information']."</td></tr>";
$installers = Installer::getAllSNAInstaller();
$html.="<tr><td>Assign Installer</td><td><select class='form-control' onchange=assignInstallerBiogas(this.value,".$value['id'].",'above')>";
 $html.="<option value=''>-- Assign Installer -- </option>";
foreach($installers as $installer)
{
     $selected=$value['installer_id']==$installer->id?'selected':'';
      $html.="<option value=".$installer->id." ".$selected."> ".$installer->name.' ('.$installer->email.')'."  </option>";
}            
$html.="</select></td></tr>";
$html.="</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
}
echo $html;
die;
}
public function reportMediumAbovePdf(Request $request){
    $ids=$request->get('id');
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'6','description'=>'Report Medium Above 10kw PDF Downloaded','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail End**********************************/
    $filters=[];
    $reports = mediumBiogasPlantAbove10KW::getMediumAboveReportPrivew($ids);
    view()->share('reports',$reports);
    $headers = header("Content-Type: application/pdf");
    if($request->has('download')){
        $pdf = PDF::loadView('backend.state-implementing-agency.reportMediumBiogasAbove10kwPDF');
           //Storage::put('public/invoice1.pdf', $pdf->output());
        return $pdf->download('report-medium-above10kw-biogas.pdf',$headers);
    }
}
function reportSendToMNREMediumAboveBiogas(Request $request){
 $ids=explode(',',$request->get('ids'));
 /*************************Audit Trail Start**********************************/
 $auditData = array('action_type'=>'3','description'=>'Report send to mnre','user_type'=>'1');
 $this->auditTrail($auditData);
 /*************************Audit Trail End**********************************/
 foreach($ids as $id)
 {
   mediumBiogasPlantAbove10KW::where('id',$id)->update (['status'=>'4']);
   $data_log=new MediumBiogasPlantAbove10KWLog();
   $data_log->application_id=$id;
   $data_log->status=4;
   $data_log->save();
}
echo 1; 
die;  
}
public function downloadFile($folder1=null,$folder2=null, $file, $maintenanceRegistryCode = NULL)
{
    $filePath = 'systems/'.$folder1.'/'.$folder2.'/'.$file;
        // $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
    return view('auth.preview', compact('filePath'));
}
public function installerAssignDetail(Request $request,$biogas_type=null,$id)
{ 
    $application_id = base64_decode($id);
    $installers = Installer::getAllSNAInstaller();
    if($biogas_type=='small'){
        $installer_id=Consumer::where('id',$application_id)->value('installer_id');
    }
    elseif($biogas_type=='below'){
        $installer_id=mediumBiogasPlantBelow10KW::where('id',$application_id)->value('installer_id');
    }
    elseif($biogas_type=='above'){
        $installer_id=mediumBiogasPlantAbove10KW::where('id',$application_id)->value('installer_id');
    }else{
       $installer_id='';
   }
   $installer_detail="";
   if($installer_id)
   {
       $installer_detail = Installer::getByIdInstaller($installer_id);
   }
   return view('backend.state-implementing-agency.installerAssign', compact('installers','application_id','installer_id','installer_detail','biogas_type'));
}
public function getInstallerDetail(Request $request){
 $id=$request->get('id');
 $installer = Installer::getByIdInstaller($id);
 $html=""; 
 $bdtc_biogas_training_certificate=url('public/images/installers/'.$installer->installer_id.'/certificate/'.$installer->bdtc_biogas_training_certificate);

 $picture=url('public/images/installers/'.$installer->installer_id.'/picture/'.$installer->picture);

 $html.="<h2>Basic Detail</h2>
 <table class='table'>
 <tbody>
 <tr>
 <th>Name of the Progam</th>
 <td>".$installer->program_name."</td>
 <th>Name of the Installer</th>
 <td>".$installer->name."</td>
 <th>Category of the Installer</th>
 <td>".$installer->category."</td>
 </tr>
 <tr>
 <th>Address</th>
 <td colspan='5'>".$installer->address."</td>
 </tr>
 <tr>
 <th>State </th>
 <td >".$installer->state."</td>
 <th>District </th>
 <td >".$installer->district."</td>
 <th>Pincode</th>
 <td >".$installer->pincode."</td>
 </tr>
 </tbody>
 </table>
 <h2>Contact Details</h2>
 <table class='table'>
 <tbody>
 <tr>
 <th>Name of Contact Person</th>
 <td>".$installer->contact_person."</td>
 <th>Phone Number</th>
 <td>".$installer->phone."</td>
 <th>Email</th>
 <td>".$installer->email."</td>
 </tr>
 <tr>
 <th>Aadhar Card Number</th>
 <td>".$installer->aadhar_no."</td>
 <th>BDTC biogas training certificate no.</th>
 <td>".$installer->bdtc_biogas_training_certificate_no."</td>
 <th>Upload BDTC biogas training certificate</th>
 <td><a  href=".$bdtc_biogas_training_certificate." target='_blank'><i class='fa fa-external-link' aria-hidden='true'></i>  View</a></td>
 </tr>
 <tr>
 <th>Photograph of installer (TKW/Biogas Mitra/RET) </th>
 <td><a  href=".$picture." target='_blank'><i class='fa fa-external-link' aria-hidden='true'></i>  View</a></td>
 <th>Website of installer</th>
 <td>".$installer->website."</td>
 <th>Short description</th>
 <td>".$installer->short_info."</td>
 </tr>
 <tr>
 <th>Company registration number </th>
 <td>".$installer->company_reg_no."</td>
 <th>Years of experience in installation of biogas plants </th>
 <td>".$installer->installation_experiance."</td>
 <th>Total biogas plants installed in the previous financial year</th>
 <td>".$installer->installed_plants."</td>
 </tr>
 </tbody>
 </table>
 <h2>Bank Details</h2>
 <table class='table'>
 <tbody>
 <tr>
 <th>Bank Name </th>
 <td>".$installer->bank_name."</td>
 <th colspan='4'>Branch Address</th>
 <td>".$installer->branch_address."</td>

 </tr>
 <tr>
 <th>Account Number</th>
 <td>".$installer->account_no."</td>
 <th colspan='4'>Type of Bank Account </th>
 <td>".$installer->account_type."</td>
 </tr>
 <tr>
 <th>IFSC Code of Bank  </th>
 <td>".$installer->ifsc_code."</td>
 <th>Branch Code</th>
 <td>".$installer->branch_code."</td>
 <th>MICR Code</th>
 <td>".$installer->micr_code."</td>
 </tr>

 </tbody>
 </table>";
 echo $html; 
 die;
}
public function assignInstallerSmallBiogas(Request $request){
    
  $application_id=$request->application_id;
  $biogas_type=$request->biogas_type;
  $installer_id=$request->installer_id;  
  try {
    if($biogas_type=='small')
    {
    Consumer::where('id',$application_id)
    ->update(['installer_id' =>$installer_id]);
    }
    elseif($biogas_type=='below')
    {
    mediumBiogasPlantBelow10KW::where('id',$application_id)
    ->update(['installer_id' =>$installer_id]);
    }
    elseif($biogas_type=='above')
    {
    mediumBiogasPlantAbove10KW::where('id',$application_id)
    ->update(['installer_id' =>$installer_id]);
    }
     return redirect('state-implementing-agency/reports-small-biogas')->with("status","Installer assign successfully !");
} 
catch (\Throwable $th) {
    return redirect('state-implementing-agency/reports-small-biogas')->back()->with("error","Server error !");
}
}
public function assignInstallerBiogas(Request $request){
  
    $installer_id=$request->get('installer_id');
    $installer_name=Installer::where('id',$installer_id)->value('name');
    $application_id=$request->get('application_id');
    $biogas_type=$request->get('biogas_type');

  try {
    if($biogas_type=='small')
    {
    $consumer=Consumer::where('id',$application_id)
    ->update(['installer_id' =>$installer_id,'installer_assigned_date' =>date('Y-m-d')]);
     //Mail Installer  
    $consumer=Consumer::where('id',$application_id)->first();
    $data=[];   
    $data['installer_name']=$installer_name;   
    $data['consumer_id']='123';
    $data['consumer_name']=$consumer->name;
    $data['email']=$consumer->email;
    $data['house_no']=$consumer->house_no;
    $data['village']=$consumer->village > 0?Village::where('code',$consumer->village)->value('name'):$consumer->village;
    $data['post']=$consumer->post;
    $data['block']=$consumer->block > 0?Block::where('code',$consumer->block)->value('name'):$consumer->block;
    $data['panchayat']=$consumer->panchayat > 0?Panchayat::where('code',$consumer->panchayat)->value('localbody_name'):$consumer->panchayat;
    $data['ward_no']=$consumer->ward_no > 0?Ward::where('code',$consumer->ward_no)->value('ward_name'):$consumer->ward_no;
    $data['sub_district_name']=SubDistrict::where('code',$consumer->sub_district_id)->value('name');
    $data['district_name']=District::where('code',$consumer->district_id)->value('name');
    $data['state_name']=State::where('code',$consumer->state_id)->value('name');
    $data['phone']=$consumer->phone;
   
    $consumers=Consumer::getById(Null,Null,$application_id);
    
        $filters=[];       
            view()->share('consumer',$consumers);
            $pdf_path=   $consumer->consumer_id.'.pdf';          
            $pdf_path = str_replace("/","-", $pdf_path);
            $headers = header("Content-Type: application/pdf");        
            $pdf = PDF::loadView('backend.state-implementing-agency.pdf.beneficiaryDetailPDF')->setPaper('a4', 'landscape');
            $test=Storage::put('public/'.$pdf_path, $pdf->output());
            $files=[];
            if($test)
            {
            $files[]=storage_path('app/public/'.$pdf_path);
            }
          
    
//if($this->sendMail('ApplicationAssignInstaller',$data, $data['email'], 'Installer Small Biogas Plant Application ID '.$consumer->consumer_id,$files))
//            {               
//                  if(file_exists(storage_path('app/public/'.$pdf_path))){
//                      @unlink(storage_path('app/public/'.$pdf_path));  
//                  }
//              }  
     
      //Mail Beneficiary
    
    $installer=Installer::where('id',$installer_id)->first();     
    $userdata=[];   
    $userdata['beneficiary_name']=$consumer->name??'';
    $userdata['installer_name']=$installer->name??'';
    $userdata['address']=$installer->address??'';
    $userdata['phone']=$installer->phone??'';
    $userdata['district_name']=District::where('code',$installer->district_id)->value('name')??'';
    $userdata['state_name']=State::where('code',$installer->state_id)->value('name')??'';
    $userdata['pincode']=$installer->pincode??'';
    $userdata['email']=$installer->email??'';   
    

    $filters=[]; 
    //$installermail=Installer::getByIdInstaller($installer_id);  
    
    view()->share('installer',$userdata);
    $inst_path=$installer->installer_id.'.pdf';
    $pdf = PDF::loadView('backend.state-implementing-agency.pdf.installerDetailPDF')->setPaper('a4', 'landscape'); 
    $test1=Storage::put('public/'.$inst_path, $pdf->output());
    $filesi=[];
    if($test1)
    {
    $filesi[]=storage_path('app/   public/'.$inst_path)??'';
    
    }

//   $this->sendMail('ApplicationAssignInstallerToUser',$userdata,$userdata['email'], 'Beneficary Small Biogas Application Mail',$filesi);  

    }
    elseif($biogas_type=='below')
    {
    mediumBiogasPlantBelow10KW::where('id',$application_id)
    ->update(['installer_id' =>$installer_id,'installer_assigned_date' =>date('Y-m-d')]);
    }
    elseif($biogas_type=='above')
    {
    mediumBiogasPlantAbove10KW::where('id',$application_id)
    ->update(['installer_id' =>$installer_id,'installer_assigned_date' =>date('Y-m-d')]);
    }
    return response()->json(['status' => 'success','installer_name'=>$installer_name, 'message' => 'Installer Assigned Successfully !'], 200);
    } catch (\Throwable $th) {
        return response()->json(['status' => 'failed', 'message' =>$th->getMessage()], 400);
    }
}

function monthlyReportSmallBiogas(Request $request){

   $annualTarget = ManageTarget::where('state_pia', Auth::User()->id)->value('total');
////////////////////AUDIT LOG/////////////////////////////////////
     $auditData = array('action_type'=>'1','description'=>'MNRE: View monthly progress report ','user_type'=>'2');
    $this->auditTrail($auditData);
    ///////////////////////AUDIT LOG END////////////////////////////////////////////////
    return view('backend.state-implementing-agency.monthlyReportSmallBiogas', compact('annualTarget'));
}

function addMonthlyReportSmallBiogas(Request $request)
{

   $annualTarget = ManageTarget::where('state_pia', Auth::User()->id)->value('total');
    $months = [
      '1' => 'JAN',
      '2' => 'FEB',
      '3' => 'MAR',
      '4' => 'APR',
      '5' => 'MAY',
      '6' => 'JUN',
      '7' => 'JUL',
      '8' => 'AUG',
      '9' => 'SEPT',
      '10' => 'OCT',
      '11' => 'NOV',
      '12' => 'DEC'
   ];
   $years = Year::All();

   ////////////////////AUDIT LOG/////////////////////////////////////
     $auditData = array('action_type'=>'1','description'=>'SNA: Add monthly progress report clicked ','user_type'=>'1');
    $this->auditTrail($auditData);
    ///////////////////////AUDIT LOG END////////////////////////////////////////////////

    $states = State::orderBy('name')->get();
    return view('backend.state-implementing-agency.addMonthlyReportSmallBiogas',compact('states' ,'annualTarget','months','years'));
}
function createMonthlyReportSmallBiogas(Request $request)
{
   $check = MonthlyReportSNA::where('sna_id',Auth::User()->id)->where('month',$request->month)->where('year',$request->year)->exists();
   if($check){
      return back()->with('error','already exist for this month year');
   }else{

   $monthlyReport =  new MonthlyReportSNA();
   $monthlyReport->sna_id = Auth::User()->id;
   $monthlyReport->month = $request->month;
   $monthlyReport->year = $request->year;
   $monthlyReport->general_biogas_plant_installed = $request->biogas_general;
   $monthlyReport->sc_biogas_plant_installed = $request->biogas_sc;
   $monthlyReport->st_biogas_plant_installed = $request->biogas_st;
   $monthlyReport->total_biogas_plant_installed = $request->biogas_total;
   $monthlyReport->general_cumulative_biogas_installed = $request->cumulative_biogas_general;
   $monthlyReport->sc_cumulative_biogas_installed = $request->cumulative_biogas_sc;
   $monthlyReport->st_cumulative_biogas_installed = $request->cumulative_biogas_st;
   $monthlyReport->total_cumulative_biogas_installed = $request->cumulative_biogas_total;
   $monthlyReport->general_biogas_plant_connected_sanitary = $request->sanitary_connected_general;
   $monthlyReport->sc_biogas_plant_connected_sanitary = $request->sanitary_connected_sc;
   $monthlyReport->st_biogas_plant_connected_sanitary = $request->sanitary_connected_st;
   $monthlyReport->total_biogas_plant_connected_sanitary = $request->sanitary_connected_total;
   $monthlyReport->general_plant_connected_biogas_slurry = $request->slurry_filter_general;
   $monthlyReport->sc_plant_connected_biogas_slurry = $request->slurry_filter_sc;
   $monthlyReport->st_plant_connected_biogas_slurry = $request->slurry_filter_st;
   $monthlyReport->total_plant_connected_biogas_slurry = $request->slurry_filter_total;
   $monthlyReport->no_of_beneficiary_cfa_disbursed = $request->beneficiary_no_disbursed;
   $monthlyReport->cumulative_total_villages = $request->villages_covered_total;
   $monthlyReport->amount_disbursed_to_users = $request->amount_disbursed;
   $monthlyReport->trainings_biogas_plant_installed = $request->training_no;
   $monthlyReport->save();
 
   ////////////////////AUDIT LOG/////////////////////////////////////
      $auditData = array('action_type'=>'1','description'=>'SNA: Insert monthly progress report ','user_type'=>'2');
    $this->auditTrail($auditData);
   }
    ///////////////////////AUDIT LOG END////////////////////////////////////////////////
   //  return view('backend.state-implementing-agency.monthlyReportSmallBiogas');
    return redirect('state-implementing-agency/monthly-report-small-biogas-plant')->with('status', 'Details saved successfully');
}

function ajaxMonthlyReportSmallBiogas(Request $request){
   
        $sna_id=Auth::user()->id;
        $month=$request->get('month');
        $year=$request->get('year');
        $current_date=date('Y-m-d');

        if($year == 2025){
            $currentYear = 1;
         }
         $MonthlyReportSNA = MonthlyReportSNA::where('sna_id', $sna_id)->where('month', $month)->where('year', $currentYear)->first();
        //before where('inspector_status','10')
        //No of Biogas plants installed
        $biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();
       
        //Cumulative biogas plant installed upto this reported month
         $upto_biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereDate('application_completed_date', '<=',$current_date)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();


          //Nos. of Biogas plants connected with sanitary toilets
         $biogas_sanitary_toilet=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('toilet_linked','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();

          //No of plant connected with biogas slurry filter unit
          $biogas_slurry_filter_unit=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('slurry_filter_unit','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();

          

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
         $data['no_of_beneficiary_cfa_disbursed']=$MonthlyReportSNA->no_of_beneficiary_cfa_disbursed;
        $data['cumulative_total_villages']=$MonthlyReportSNA->cumulative_total_villages;
        $data['amount_disbursed_to_users']=$MonthlyReportSNA->amount_disbursed_to_users;
        $data['trainings_biogas_plant_installed']=$MonthlyReportSNA->trainings_biogas_plant_installed;
         }

        

        return response()->json(['month'=>$month,'year'=>$year,'data'=>$data], 200);
}
public function viewMonthlyReportSmallBiogasList(Request $request,$id){

    $data=MonthlyReportSNA::where('id',base64_decode($id))->first(); 
    return view('backend.state-implementing-agency.viewMonthlyReportSmallBiogas')
    ->with('data',$data)
    ->with('id',base64_encode($id));
}
public function downloadPDF(Request $request,$id)
    {

         //$id=base64_decode($id);
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'6','description'=>'Manage Target PDF Downloaded','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
       $filters=[];
        $targets=MonthlyReportSNA::where('id',$id)->first(); 
        view()->share('data',$targets);
        $headers = header("Content-Type: application/pdf");
        if($request->has('download')){
            $pdf = PDF::loadView('backend.state-implementing-agency.pdf.manageTargetPDF')->setPaper('a4', 'landscape');
           Storage::put('public/invoice1.pdf', $pdf->output());
            return $pdf->download('monthly_progress_report.pdf',$headers);
        }
    }
    
    function ajaxMonthlyReportSmallBiogasDownload(Request $request){

        $sna_id=Auth::user()->id;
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

          $MonthlyReportSNA = MonthlyReportSNA::where('sna_id', $sna_id)->where('month', $month)->where('year', $currentYear)->first();
          $annualTarget = ManageTarget::where('state_pia', 9)->value('total');
         // return $annualTarget;
        //No of Biogas plants installed
        $biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();
       
        //Cumulative biogas plant installed upto this reported month
         $upto_biogas_plant_installed=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->whereDate('application_completed_date', '<=',$current_date)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();


          //Nos. of Biogas plants connected with sanitary toilets
         $biogas_sanitary_toilet=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('toilet_linked','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();

          //No of plant connected with biogas slurry filter unit
          $biogas_slurry_filter_unit=Consumer::select('category',DB::raw('count(*) as total'))->whereIn('category',['gen','sc','st'])->where('status','6')->where('inspector_status','10')->where('is_verified','2')->where('slurry_filter_unit','1')->whereMonth('application_completed_date','=',$month)->whereYear('application_completed_date','=',$year)->where('sna_id',$sna_id)->groupBy('category')->get()->toArray();

          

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
         $data['no_of_beneficiary_cfa_disbursed']=$MonthlyReportSNA->no_of_beneficiary_cfa_disbursed;
        $data['cumulative_total_villages']=$MonthlyReportSNA->cumulative_total_villages;
        $data['amount_disbursed_to_users']=$MonthlyReportSNA->amount_disbursed_to_users;
        $data['trainings_biogas_plant_installed']=$MonthlyReportSNA->trainings_biogas_plant_installed;
      }
      $data['annualTarget']=$annualTarget;
      // return $annualTarget;
      view()->share(compact('data'));
      $headers = header("Content-Type: application/pdf");
    
        $pdf = PDF::loadView('backend.state-implementing-agency.pdf.monthlyReportSmallBiogasPlantPDF')->setPaper('a4', 'landscape');
      //   $excel = Excel::loadView('backend.state-implementing-agency.pdf.monthlyReportSmallBiogasPlantPDF')->setPaper('a4', 'landscape');
           //Storage::put('public/targets.pdf', $pdf->output());
        $months=Config::get('constants.months');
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
   $data = $dashboard->getSIAApplicationActionReportData($from_date_action,$to_date_action,$state_id,$district_id);

   return response()->json(['total_application'=>$data['total_application'],'instalation'=>$data['instalation'],'inspection'=>$data['inspection'],'to_be_verified'=>$data['to_be_verified'],'subsidy'=>$data['subsidy']], 200);
}
public function downloadApplicationActiondata(Request $request){
 $sia_id=Auth::user()->id;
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

$states=DB::select("select GROUP_CONCAT(sia_state_mapping.state_id) as state_id from `states` right join `sia_state_mapping` on `sia_state_mapping`.`state_id` = `states`.`code` where `sia_state_mapping`.`sia_id` = ".$sia_id." order by `states`.`name` asc");

       $sia_id=Auth::user()->id;
        if($state_id=='all')
        {
            $where.=' AND state_id IN ('.$states[0]->state_id.')';
        }else{
            $where.=' AND state_id='.$state_id;
        }
        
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
}
