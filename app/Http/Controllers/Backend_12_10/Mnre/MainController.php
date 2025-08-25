<?php

namespace App\Http\Controllers\Backend\Mnre;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\State;
use App\Models\Mnre;
use App\Models\Program;
use App\Traits\General;
use App\Models\Consumer;
use App\Models\ConsumerLog;
use App\Models\District;
use App\Models\Inspector;
use App\Models\Installer;
use App\Models\SubDistrict;
use App\Models\Installation;
use App\Models\SmallPlantLog;
use App\Models\StateImplementingAgencyUser;
use App\Models\MaintenanceRequest;
use App\Models\LocalbodyUser;
use App\Models\MaintenanceRegistry;
use App\Models\InstallationReviewLog;
use App\Models\BiogasModel;
use App\Models\InstallationCapacity;
use App\Models\Inspection;
use App\Models\AuditTrail;
use App\Models\SmallBiogasPlant;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\MediumPlantBelowLog;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Imports\InspectorImport;
use App\Imports\InstallerImport;
use App\Imports\LocalbodyImport;
use App\Imports\StateImplementingAgencyImport;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\EmailSmsNotifications;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\Console\Input\Input;


use DB, URL, Auth, Hash, Storage, Validator, Config;


class MainController extends Controller
{
    use General;
    public function __construct()
    {
        $this->emailSmsNotifications = new EmailSmsNotifications();
        //dd(Auth::user());
    }

    public function index()
    {
        $dashboard = new Dashboard();//App-utils-Dashboard

        $data = $dashboard->getMNREDashboardData();//Dashboard.php (getMNREDashboardData)
        $auditData = array('action_type'=>'1','description'=>'User viewed MNRE Dashboard','user_type'=>'1');
        $this->auditTrail($auditData);

        return view('backend.mnre.dashboard', compact('data'));
 
    }

    public function mnreUsers(Request $request)
    {
        $users = Mnre::where('admin', 0)->get();//data fatch kiya
         /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User viewed MNRE User List','user_type'=>'1');
        $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return view('backend.mnre.mnreUserList', compact('users'));
    }

    public function createMnreUser(Request $request)
    {
       if($request->isMethod('get')){
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'1','description'=>' MNRE User visited Create Mnre User ','user_type'=>'1');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/
            return view('backend.mnre.createMnreUser');
        }
        elseif($request->isMethod('post')){
            try{
                $userData = [
                    'name' => $request->name,
                    'email' => $request->email
                ];
                if(!empty($request->password))
                    $userData['password'] = Hash::make($request->password);
    
                if(empty($request->id)){
                    $msg = 'New MNRE user created successfully!';
                    Mnre::create($userData);

                    /*************************Audit Trail Start**********************************/
                    $auditData = array('action_type'=>'2','description'=>' MNRE User create new user ','user_type'=>'1');
                    $this->auditTrail($auditData);
                    /*************************Audit Trail Start**********************************/
                }
                else{
                    
                    $msg = 'MNRE user updated successfully!';
                    Mnre::where('id', $request->id)->update($userData);
                    
                    /*************************Audit Trail Start**********************************/
                    $auditData = array('action_type'=>'3','description'=>' MNRE User Update data in mnre-user-list ','user_type'=>'1');
                    $this->auditTrail($auditData);
                    /*************************Audit Trail Start**********************************/
                }
                
                return redirect('mnre/mnre-user-list')->with("status", $msg);
            }
            catch(\Exception $e){
                return redirect()->back()->with("error","Server Error!");
            }
        }
    }

    public function editMnreUser(Request $request, $id)
    {
        
        $user = Mnre::where('id', base64_decode($id))->first()->toArray();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'3','description'=>' MNRE User viewed update profile page ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createMnreUser', compact('user'));
    }

    public function stateImplementingAgencyList(Request $request)
    {
        $state = NULL; $filters=[];
        if($request->isMethod('post') && $request->filter['state'] != 'All'){
            if(!empty($request->filter['state'])) $state = $request->filter['state'];
            $filters = $request->filter;
        }
        $stateImplementingAgencyUsers = StateImplementingAgencyUser::getAll($state);
        $states = State::All();

         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'User viewed State Implementing Agency-list ','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return view('backend.common.stateImplementingAgencyList', compact('stateImplementingAgencyUsers','states','filters'));
    }

    public function stateImplementingAgencyDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $stateImplementingAgencyUser = StateImplementingAgencyUser::getById(null, $id);
        $programs = Program::all();
        $states = State::all();
        $editable = 'disabled';
        
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User viewed state Implementing Agency Detail  ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createStateImplementingAgency', compact('stateImplementingAgencyUser', 'programs', 'states', 'editable'));
    }

    public function createStateImplementingAgency(Request $request)
    {

        try {
            if($request->isMethod('get')){
                $states = State::all();
                $programs = Program::all();
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>'User viewed create State Implementing Agency form ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return view('backend.mnre.createStateImplementingAgency', compact('states', 'programs'));
            }
            elseif($request->isMethod('post')){
                $dataArray = [
                    'program_id' => $request->program_id,
                    'name' => $request->name,
                    'contact_person' => $request->contact_person,
                    'phone' => $request->phone,
                    'nodal' => $request->nodal,
                    'address' => $request->address,
                    'state_id' => $request->state_id,
                    'district_id' => $request->district_id,
                    'pincode' => $request->pincode,
                    'website' => $request->website,
                    'email' => $request->email,
                    'short_info' => $request->short_info
                ];

                if(!$request->has('id')){
                    $validation = Validator::make($request->all(), [
                        'email' => 'required|email|unique:state_implementing_agency_users',
                        'logo' => 'image'
                    ]);
                    if($validation->fails())
                        return redirect()->back()->withInput()->with("error","Some invalid entries!");

                    if(StateImplementingAgencyUser::where('state_id', $request->state_id)->count()){
                        return redirect()->back()->withInput()->with("error","Only one state implement agency will exist in one state!");
                    }

                    $uniqueId = $this->generateIdForStakeholders('SIA', $request->state_id);
                    $dataArray['state_implementing_agency_id'] = $uniqueId;
                    if($request->hasFile('logo')){
                        $file = $request->file('logo');
                        $filename = time() . '.' . $file->getClientOriginalExtension();
                        $destinationPath = public_path() . '/images/logos/state-implementing-agency/'.$uniqueId.'/';
                        $file->move($destinationPath, $filename);
                        $dataArray['logo'] = $filename;
                    }
                    $password = $this->generateRandomString(10);
                    $dataArray['password'] = bcrypt($password);
                    $dataArray['date_of_reg'] =  date('d-m-Y');

                    $agency = StateImplementingAgencyUser::create($dataArray);
                    if($agency){
                        $this->emailSmsNotifications->notifyAgencyRegistration($dataArray['email'], $password, $uniqueId, $dataArray['name']);
                        /*************************Audit Trail Start**********************************/
                        $auditData = array('action_type'=>'2','description'=>'Create data in  create State Implementing Agency data by user ','user_type'=>'1');
                        $this->auditTrail($auditData);
                        /*************************Audit Trail Start**********************************/
                        return redirect('mnre/state-implementing-agency-list')->with("status","State implementing agency added successfully !");
                    }
                }
                else {
                    $validation = Validator::make($request->all(), ['logo' => 'image']);
                    if($validation->fails())
                        return redirect()->back()->withInput()->with("error","Some invalid entries!");
                        $siaUser = StateImplementingAgencyUser::select('state_implementing_agency_id','id')->where('id', $request->id)->first();
                        if($request->hasFile('logo')){
                            $file = $request->file('logo');
                            $filename = time() . '.' . $file->getClientOriginalExtension();
                            $destinationPath = public_path() . '/images/logos/state-implementing-agency/'.$siaUser->state_implementing_agency_id.'/';
                            $file->move($destinationPath, $filename);
                            $dataArray['logo'] = $filename;
                        }

                       StateImplementingAgencyUser::where('id', $request->id)->update($dataArray);
                       /*************************Audit Trail Start**********************************/
                        $auditData = array('action_type'=>'3','description'=>'User Update in  State Implementing Agency Data ','user_type'=>'1');
                        $this->auditTrail($auditData);
                        /*************************Audit Trail Start**********************************/
                    return redirect('mnre/state-implementing-agency-list')->with("status","State implementing agency updated successfully !");
                }
            }
        }
        catch (\Exception $e) {
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'3','description'=>'Error:'.$ex->getMessage(),'user_type'=>'1');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/
            return redirect()->back()->with("error","Server Error!");
        }
    }

    public function stateImplementingAgencyEdit(Request $request, $id)
    { 
        $id = base64_decode($id);
        $stateImplementingAgencyUser = StateImplementingAgencyUser::getById(null, $id);
       
        $programs = Program::all();
        $states = State::all();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User viewed state Implementing Agency Edit page  ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createStateImplementingAgency', compact('stateImplementingAgencyUser', 'programs', 'states'));
    }
/****************************Localbody******************************/
    public function localbodyList(Request $request)
    {
        $state = NULL; $filters=[];
        if($request->isMethod('post') && $request->filter['state'] != 'All'){
            if(!empty($request->filter['state'])) $state = $request->filter['state'];
            $filters = $request->filter;
        }
        $localbodyUsers = LocalbodyUser::getAll($state);
        $states = State::All();
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'User viewed localbody List  ','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return view('backend.common.localbodyList', compact('localbodyUsers', 'states', 'filters'));
    }

    public function localbodyDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $localbodyUser = LocalbodyUser::getById(null, $id);
        $stateImplementingAgencyUsers = StateImplementingAgencyUser::getAll();
        $programs = Program::all();
        $states = State::all();
        $editable = 'disabled';
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User viewed edit localbody Detail page ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createLocalbody', compact('localbodyUser', 'stateImplementingAgencyUsers', 'programs', 'states', 'editable'));
    }

    public function createLocalbody(Request $request)
    {
        try {
            if($request->isMethod('get')){
                $states = State::all();
                $programs = Program::all();
                $stateImplementingAgencyUsers = StateImplementingAgencyUser::getAll();
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>'User viewed Create Localbody page ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return view('backend.mnre.createLocalbody', compact('states', 'programs', 'stateImplementingAgencyUsers'));
            }
            elseif($request->isMethod('post')){
                $dataArray = [
                    'program_id' => $request->program_id,
                    'name' => $request->name,
                    'contact_person' => $request->contact_person,
                    'phone' => $request->phone,
                    'nodal' => $request->nodal,
                    'superior_agency' => $request->superior_agency,
                    'address' => $request->address,
                    'state_id' => $request->state_id,
                    'district_id' => $request->district_id,
                    'pincode' => $request->pincode,
                    'website' => $request->website,
                    'email' => $request->email,
                    'short_info' => $request->short_info
                ];
                if (!$request->has('id')) {
                    $validation = Validator::make($request->all(), [
                        'email' => 'required|email|unique:state_implementing_agency_users',
                        'logo' => 'image'
                    ]);

                    if($validation->fails())
                        return redirect()->back()->withInput()->with("error","Some invalid entries!");

                    $localbodyUser = new LocalbodyUser();
                    $uniqueId = $this->generateIdForStakeholders('LOB', $request->state_id);
                    $dataArray['localbody_id'] = $uniqueId;

                    if($request->hasFile('logo')){
                        $file = $request->file('logo');
                        $filename = time() . '.' . $file->getClientOriginalExtension();
                        $destinationPath = public_path() . '/images/logos/localbody/'.$uniqueId.'/';
                        $file->move($destinationPath, $filename);
                        $dataArray['logo'] = $filename;
                    }

                    $password = $this->generateRandomString(10);
                    $dataArray['password'] = bcrypt($password);
                    $dataArray['date_of_reg'] = date('d-m-Y');

                    $localBody = LocalbodyUser::create($dataArray);
                    if($localBody){
                        $this->emailSmsNotifications->notifyLocalbodyRegistration($dataArray['email'], $password, $uniqueId, $dataArray['name'], $dataArray['phone']);
                        /*************************Audit Trail Start**********************************/
                        $auditData = array('action_type'=>'2','description'=>'User Create Ner User in  Localbody User ','user_type'=>'1');
                        $this->auditTrail($auditData);
                        /*************************Audit Trail Start**********************************/
                        return redirect('mnre/localbody-list')->with("status","Local body added successfully !");
                    }
                }
                else{
                    $validation = Validator::make($request->all(), ['logo' => 'image']);

                    if($validation->fails())
                        return redirect()->back()->withInput()->with("error","Some invalid entries!");

                    $dataArray['sub_district_id'] = $request->sub_district_id;

                    if($request->hasFile('logo')){
                        $file = $request->file('logo');
                        $filename = time() . '.' . $file->getClientOriginalExtension();
                        $destinationPath = public_path() . '/images/logos/localbody/'.$localbodyUser->localbody_id.'/';
                        if(file_exists($destinationPath.$localbodyUser->logo)){
                            @unlink($destinationPath.$localbodyUser->logo);
                        }
                        $file->move($destinationPath, $filename);
                        $dataArray['logo'] = $filename;
                    }
                    $localBody = LocalbodyUser::where('id', $request->id)->update($dataArray);
                    /*************************Audit Trail Start**********************************/
                    $auditData = array('action_type'=>'3','description'=>'User Update Create Localbody page ','user_type'=>'1');
                    $this->auditTrail($auditData);
                    /*************************Audit Trail Start**********************************/
                    return redirect('mnre/localbody-list')->with("status","Local body updated successfully !");
                }
            }
        }
        catch (\exception $e) {
            return redirect()->back()->with("error","Server Error!");
        }
    }

    public function localbodyEdit(Request $request, $id)
    {
        $id = base64_decode($id);
        $localbodyUser = LocalbodyUser::getById(null, $id);
        $stateImplementingAgencyUsers = StateImplementingAgencyUser::getAll();
        $programs = Program::all();
        $states = State::all();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed localbody Edit page ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createLocalbody', compact('localbodyUser', 'stateImplementingAgencyUsers', 'programs', 'states'));
    }

    public function installerList(Request $request)
    {
        $state = NULL; $status = NULL; $filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['state'])) $state = $request->filter['state'];
            if(!empty($request->filter['status'])) $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $installers = Installer::getAll($state, $status);
        $states = State::all();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed installer List ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.common.installerList', compact('installers', 'states', 'filters'));
    }

    public function installerDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $installer = Installer::getById(null, $id);
        $programs = Program::all();
        $states = State::all();
        $editable = 'disabled';
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'User Viewed  edit installer Detail page ','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createInstaller', compact('installer', 'programs', 'states', 'editable'));
    }

    public function createInstaller(Request $request)
    {
        try {
            if($request->isMethod('get')){
                $states = State::all();
                $programs = Program::all();
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'User Viewed  Create Installer ','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
                return view('backend.mnre.createInstaller', compact('states', 'programs'));
            }

            $dataArray = [
                'program_id' => $request->program_id,
                'name' => $request->name,
                'category' => $request->category,
                'address' => $request->address,
                'state_id' => $request->state_id,
                'district_id' => $request->district_id,
                'pincode' => $request->pincode,
                'bdtc_biogas_training_certificate_no' => $request->bdtc_biogas_training_certificate_no,
                'bank_name' => $request->bank_name,
                'branch_address' => $request->branch_address,
                'account_no' => $request->account_no,
                'account_type' => $request->account_type,
                'ifsc_code' => $request->ifsc_code,
                'branch_code' => $request->branch_code,
                'micr_code' => $request->micr_code,
                'contact_person' => $request->contact_person,
                'phone' => $request->phone,
                'short_info' => $request->short_info,
                'comment' => $request->comment,
                'email' => $request->email,
                'aadhar_no' => base64_encode($request->aadhar_no),
            ];
            if(!$request->has('id')){
                $validation = Validator::make($request->all(), [
                    'email' => 'required|email|unique:installers',
                    'bdtc_biogas_training_certificate' => 'file|mimes:pdf',
                    'picture' => 'image'
                ]);

                if($validation->fails())
                    return redirect()->back()->withInput()->with("error","Some invalid entries!");

                $uniqueId = $this->generateIdForStakeholders('INT', $dataArray['state_id']);
                $dataArray['installer_id'] = $uniqueId;

                if($request->hasFile('bdtc_biogas_training_certificate')){
                    $file = $request->file('bdtc_biogas_training_certificate');
                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/installers/'.$uniqueId.'/certificate/';
                    $file->move($destinationPath, $filename);
                    $dataArray['bdtc_biogas_training_certificate'] = $filename;
                }
                if($request->hasFile('picture')){
                    $file = $request->file('picture');
                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/installers/'.$uniqueId.'/picture/';
                    $file->move($destinationPath, $filename);
                    $dataArray['picture'] = $filename;
                }
                $dataArray['website'] = $request->website;
                $dataArray['company_reg_no'] = $request->company_reg_no;
                $dataArray['installation_experiance'] = $request->installation_experiance;
                $dataArray['installed_plants'] = $request->installed_plants;
                $password = $this->generateRandomString(10);
                $dataArray['password'] = bcrypt($password);
                $dataArray['date_of_reg'] = date('Y-m-d');

                $installer = Installer::create($dataArray);
                if($installer){
                    $this->emailSmsNotifications->notifyInstallerRegistration($dataArray['email'], $password, $uniqueId, $dataArray['name'], $dataArray['phone']);
                    /*************************Audit Trail Start**********************************/
                    $auditData = array('action_type'=>'2','description'=>'User Create new Installer User','user_type'=>'1');
                    $this->auditTrail($auditData); 
                    /*************************Audit Trail Start**********************************/
                    return redirect('mnre/installer-list')->with("status","Installer added successfully !");
                }
            }
            else{
                $installer = Installer::where('id', $request->id)->first();
                if($request->hasFile('bdtc_biogas_training_certificate')){
                    $file = $request->file('bdtc_biogas_training_certificate');
                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/installers/'.$installer->installer_id.'/certificate/';
                    if(file_exists($destinationPath.$installer->bdtc_biogas_training_certificate)){
                        @unlink($destinationPath.$installer->bdtc_biogas_training_certificate);
                    }
                    $file->move($destinationPath, $filename);
                    $dataArray['bdtc_biogas_training_certificate'] = $filename;
                }
                if($request->hasFile('picture')){
                    $file = $request->file('picture');
                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/installers/'.$installer->installer_id.'/picture/';
                    if(file_exists($destinationPath.$installer->picture)){
                        @unlink($destinationPath.$installer->picture);
                    }
                    $file->move($destinationPath, $filename);
                    $dataArray['picture'] = $filename;
                }
                $installer = Installer::where('id', $request->id)->update($dataArray);
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>'User Updated Create Installer ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return redirect('mnre/installer-list')->with("status","Installer updated successfully !");
            }
        } catch (\Exception $e) {
            return redirect()->back()->with("error","Server Error !");
        }
    }

    public function installerEdit(Request $request, $id)
    {       
        $id = base64_decode($id);
        $installer = Installer::getById(null, $id);
        $programs = Program::all();
        $states = State::all();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed installer Edit page ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createInstaller', compact('installer', 'programs', 'states'));
    }

    public function inspectorList(Request $request)
    {
        $state = NULL; $status = NULL; $filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['state'])) $state = $request->filter['state'];
            if(!empty($request->filter['status'])) $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $inspectors = Inspector::getAll($state, $status);
        $states = State::all();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed iinspector List ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.common.inspectorList', compact('inspectors','states','filters'));
    }

    public function inspectorDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $inspector = Inspector::getById(null, $id);
        $programs = Program::all();
        $states = State::all();
        $editable = 'disabled';
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed inspector Detail ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createInspector', compact('inspector', 'programs', 'states', 'editable'));
    }

    public function createInspector(Request $request)
    {
        try {
            if($request->isMethod('get')){
                $states = State::all();
                $programs = Program::all();
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>'User Viewed create Inspector Form ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return view('backend.mnre.createInspector', compact('states', 'programs'));
            }

            if($request->isMethod('post')){
                $dataArray = [
                    'program_id' => $request->program_id,
                    'name' => $request->name,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'dob' => date('Y-m-d', strtotime($request->dob)),
                    'state_id' => $request->state_id,
                    'designation' => $request->designation,
                    'biogas_training_attended' => $request->biogas_training_attended
                ];
                if(!$request->has('id')){
                    $validation = Validator::make($request->all(), [
                        'email' => 'required|email|unique:inspectors',
                        'picture' => 'image'
                    ]);
                    if($validation->fails())
                        return redirect()->back()->withInput()->with("error","Some invalid entries!");

                    $uniqueId = $this->generateIdForStakeholders('INP', $request->state_id);
                    $dataArray['inspector_id'] = $uniqueId;

                    if($request->hasFile('picture')){
                        $file = $request->file('picture');
                        $filename = time() . '.' . $file->getClientOriginalExtension();
                        $destinationPath = public_path() . '/images/inspectors/'.$uniqueId.'/picture/';
                        $file->move($destinationPath, $filename);
                        $dataArray['picture'] = $filename;
                    }
                    $password = $this->generateRandomString(10);
                    $dataArray['comment'] = $request->comment;
                    $dataArray['password'] = bcrypt($password);
                    $dataArray['date_of_reg'] = date('d-m-Y');

                    $inspector = Inspector::create($dataArray);
                    if($inspector){
                        $this->emailSmsNotifications->notifyInpectorRegistration($dataArray['email'], $password, $uniqueId, $dataArray['name']);
                        
                    /*************************Audit Trail Start**********************************/
                    $auditData = array('action_type'=>'2','description'=>'User create Inspector Form ','user_type'=>'1');
                    $this->auditTrail($auditData);
                    /*************************Audit Trail Start**********************************/

                        
                        return redirect('mnre/inspector-list')->with("status","Inspector added successfully !");
                    }
                }
                else{
                    $validation = Validator::make($request->all(), ['picture' => 'image']);
                    if($validation->fails())
                        return redirect()->back()->withInput()->with("error","Some invalid entries!");

                    $inspector = Inspector::where('id', $request->id)->first();

                    if($request->hasFile('picture')){
                        $file = $request->file('picture');
                        $filename = time() . '.' . $file->getClientOriginalExtension();
                        $destinationPath = public_path() . '/images/inspectors/'.$inspector->inspector_id.'/picture/';
                        if(file_exists($destinationPath.$inspector->picture)){
                            @unlink($destinationPath.$inspector->picture);
                        }
                        $file->move($destinationPath, $filename);
                        $dataArray['picture'] = $filename;
                    }
                    $dataArray['comment'] = $request->comment;

                    Inspector::where('id', $request->id)->update($dataArray);
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'3','description'=>'User updated create Inspector Form ','user_type'=>'1');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/
                    return redirect('mnre/inspector-list')->with("status","Inspector updated successfully !");
                }
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with("error","Server error !");
        }
    }

    public function inspectorEdit(Request $request, $id)
    {
        $id = base64_decode($id);
        $inspector = Inspector::getById(null, $id);
        $programs = Program::all();
        $states = State::all();
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'3','description'=>'User Viewed edit page of create Inspector Form ','user_type'=>'1');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/
        return view('backend.mnre.createInspector', compact('inspector', 'programs', 'states'));
    }

    public function consumerList(Request $request)
    {
        
        //  $consumers = Consumer::select('id','created_at')->get()->toArray();

        // foreach($consumers as $consumer)
        // {
        //    $data = Consumer::find($consumer['id']);
        //    $data->consumer_id='SBP/'.$consumer['id'].'/'.date('Y',strtotime($consumer['created_at']));
        //    $data->save();
        // }
        // die;
       
        $state = NULL; $status = NULL; $priority = NULL; $filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
            if(!empty($request->filter['status'])) $status = $request->filter['status'];
            if(!empty($request->filter['priority']) && $request->filter['priority'] != 'All') $priority = $request->filter['priority'];
            $filters = $request->filter;
        }
        $consumers = Consumer::getAll($state, $status, $priority);
        //dd($consumers);
        $states = State::All();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List  ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
       // dd($states);
        return view('backend.common.consumerList', compact('consumers','states','filters'));
    }

    public function consumerListWithStatus($status)
    {
        $consumers = Consumer::getAll(null, $status);
        
        return view('backend.common.consumerListWithStatus', compact('consumers'));
       
    }

    public function consumerDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $consumer = Consumer::getById(null, null, $id);
        $consumer['number_of_cattle'] = json_decode($consumer['number_of_cattle'], true);
        $editable = 'disabled';
        //dd($consumer);
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'User Viewed consumer Detail ','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return view('backend.common.consumerDetail', compact('consumer', 'editable'));
    }

    public function systems(Request $request)
    {
        $state = NULL; $priority = NULL; $status = NULL; $filters=[];
        if($request->isMethod('post')){
            if($request->filter['state'] != 'All'){
                if(!empty($request->filter['state'])) $state = $request->filter['state'];
                $filters = $request->filter;
            }
            if($request->filter['priority'] != 'All'){
                if(!empty($request->filter['priority'])) $priority = $request->filter['priority'];
                $filters = $request->filter;
            }
            if($request->filter['status'] != '0'){
                if(!empty($request->filter['status'])) $status = $request->filter['status'];
                $filters = $request->filter;
            }
        }
        $installations = Installation::getInstallationListing($state, null, null, $priority, $status);
        //dd($installations);
        $states = State::All();
        $dictionaryHelper = new Dictionary();
        
        $priorities = $dictionaryHelper->transformArrayToDictionary(Config::get('constants.priority'));
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed systems Detail ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        //dd($priorities);
        return view('backend.common.systems', compact('installations','priorities', 'states', 'filters'));
    }

    public function addEditSystem(Request $request, $id)
    {
        $dictionaryHelper = new Dictionary();
        $id = base64_decode($id);
        if($request->isMethod('get')){
            $installation = Installation::getInstallation($id);
            $logs = InstallationReviewLog::getLogs($installation->id);

            $editable = 'disabled';
            $editableInspector = 'disabled';
            $sub_districts = SubDistrict::all();
            $biogasModels = BiogasModel::getAllBiogasModels();
            $installationCapacities = InstallationCapacity::getAllInstallationCapacities();
            $categories = $dictionaryHelper->transformArrayToDictionary(Config::get('constants.categories'));
            $inspectors = Inspector::getAll();
            $documentCodes = Config::get('constants.documentCodes');
            $slurry_types = Config::get('constants.slurries');
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed  Edit systems Detail Page','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
            return view('backend.common.createSystem', compact('installation','inspectors','sub_districts','editable',
                                                                'editableInspector','logs','biogasModels','installationCapacities',
                                                                'categories','documentCodes','slurry_types'));
        }
    }

    public function previewDocs($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
        $filePath = 'systems/'.base64_decode($consumerId).'/'.base64_decode($folder);
        $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User  preview Docs','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('auth.preview', compact('filePath'));
    }
    

    public function downloadDoc($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
        $filePath = 'systems/'.base64_decode($consumerId).'/'.base64_decode($folder);
        $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'6','description'=>'User  Download Docs','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return Storage::disk('filestore')->download($filePath);
    }

    public function uploadExcel(Request $request)
    {
        try {
            if($request->user == 'state-implementing-agency'){
                Excel::import(new StateImplementingAgencyImport, $request->file('excel_file'));
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' State Implementing Agency User  Upload ExcelSheet ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
            }
            if($request->user == 'localbody'){
                Excel::import(new LocalbodyImport, $request->file('excel_file'));
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' Localbody User  Upload ExcelSheet ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
            }
            if($request->user == 'installer'){
                Excel::import(new InstallerImport, $request->file('excel_file'));
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' Installer User  Upload ExcelSheet ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
            }
            if($request->user == 'inspector'){
                Excel::import(new InspectorImport, $request->file('excel_file'));
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' Inspector User  Upload ExcelSheet ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
            }
            return response()->json(['status' => 'success', 'message' => 'Excel Uploaded Successfully !'], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'failed', 'message' => 'Server Error !'], 400);
        }
    }

    public function getDownload(Request $request)
    {
        $file = public_path()."/downloadables/".$request->file.".csv";
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'6','description'=>' User Download File ','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return response()->download($file, $request->file.'-sample.csv');
    }

    public function editProfile(Request $request)
    {
        try {
            $user = Auth::user();
            if($request->isMethod('get')){
               
                return view('backend.mnre.editProfile', compact('user'));
            }

            $user->name = $request->name;
            $isSaved = $user->save();
            if($isSaved){
                return redirect()->back()->with("status","Profile edited successfully !");
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with("error","Server Error !");
        }
    }

    public function changePassword(Request $request)
    {
        try {
            if($request->isMethod('get')){
                $submitUrl = URL::to('/mnre/change-password');
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'3','description'=>' MNRE User  Change Password ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return view('backend.common.changePassword', compact('submitUrl'));
            }

            if (!(Hash::check($request->current_password, Auth::user()->password))) {
                 /*************************Audit Trail Start**********************************/
                 $auditData = array('action_type'=>'1','description'=>' MNRE User  Match Password ','user_type'=>'1');
                 $this->auditTrail($auditData);
                 /*************************Audit Trail Start**********************************/
                // The passwords matches
                return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
            }

            if(!$this->passwordPolicyTest($request->new_password)){
                $error = 'Failed strong password policy!';
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>' MNRE User Test password Policy  ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
               
                return redirect()->back()->with("error", $error);
            }

            if(strcmp($request->current_password, $request->new_password) == 0){
                 /*************************Audit Trail Start**********************************/
                 $auditData = array('action_type'=>'1','description'=>' MNRE User verify condition currunt and new password not same  ','user_type'=>'1');
                 $this->auditTrail($auditData);
                 /*************************Audit Trail Start**********************************/
                //Current password and new password are same
                return redirect()->back()->with("error","New Password cannot be same as your current password. Please choose a different password.");
            }

            //Change Password
                $user = Auth::user();
                $user->password = bcrypt($request->new_password);
                $user->save();
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' MNRE User Inserted new password  ','user_type'=>'1');
                $this->auditTrail($auditData);
             /*************************Audit Trail Start**********************************/
            return redirect()->back()->with("status","Password changed successfully !");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error","Server Error !");
        }
    }

    public function systemMaintenance(Request $request)
    {
       
        try{
            $state = NULL; $filters=[];
            if($request->isMethod('post') && $request->filter['state'] != 'All'){
                if(!empty($request->filter['state'])) $state = $request->filter['state'];
                $filters = $request->filter;
            }
            $maintenanceSystems = MaintenanceRegistry::getMaintenanceSystems(null, null, $state);
            $states = State::All();
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'1','description'=>' MNRE User Viewed System Maintenance ','user_type'=>'1');
            $this->auditTrail($auditData);
             /*************************Audit Trail Start**********************************/
            return view('backend.common.maintenance', compact('maintenanceSystems','states','filters'));
        }
        catch(\Exception $e){
            return redirect()->back()->with("error","Server error !");
        }
    }

    public function maintenanceRecords(Request $request, $id)
    {
        $id = base64_decode($id);
        try {
            if($request->isMethod('get')){
                $maintenanceRecords = MaintenanceRegistry::getMaintenanceBySystemId($id);
                $systemId = $id;
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>' MNRE User maintenance Records ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return view('backend.common.maintenanceRecords', compact('maintenanceRecords', 'systemId'));
            }

                MaintenanceRegistry::createONMRegistry($id, $request->type, $request->date, $request->note);
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' MNRE User Maintenance Requested Successfully ','user_type'=>'1');
                $this->auditTrail($auditData);
               /*************************Audit Trail Start**********************************/
            return redirect()->back()->with("status","Maintenance requested successfully !");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error","Server error !");
        }
    }

    public function maintenanceRecordDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $record = MaintenanceRegistry::getMaintenanceById($id);
        $record->images = json_decode($record->images);
        try {
            if($request->isMethod('get')){
                $editable = 'disabled';
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'1','description'=>' MNRE User Maintenance Record Detail ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                return view('backend.common.maintenanceRegistry', compact('record', 'editable'));
            }

            $dir_path = 'documents\\systems\\'.$record->consumer_code.'\\maintenance\\'.$record->maintenance_code.'\\';
            Storage::disk('filestore')->makeDirectory($dir_path);
            $pictures = array();
            if(!empty($request->hasFile('images'))){
                $files = $request->file('images');
                foreach($files as $file){
                    $result = $this->uploadFile($file, $dir_path);
                    array_push($pictures, $result);
                }
            }

            $record->update([
                'images' => json_encode($pictures),
                'description' => $request->description,
                'status' => 1
                
            ]);
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'3','description'=>' MNRE User Maintenance Record Detail Updated','user_type'=>'1');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/

            return redirect()->back()->with("status","System maintenance complete !");
        } catch (\Throwable $th) {
            return redirect()->back()->with("error","Server error !");
        }
    }
    /****************Added By Ekta on 15 July 2022**********************/
    public function userAuditTrail(Request $request){

        if($request->isMethod('get')){
                /*********************modify by Ekta*********11/09/2022*/
            $auditData= AuditTrail::orderBy("entry_date",'DESC')->limit(200)->get()->toArray();
            $i=0;
            foreach($auditData as $data){$i++;
                $visisted_user = 'Guest';
                if($data['user_type'] ==1){
                    $name = MNRE::select('name')->where('id',$data['user_id'])->first();
                    $visisted_user = $name->name;
                }
                if($data['user_type'] ==2){
                    $name = StateImplementingAgencyUser::select('name')->where('id',$data['user_id'])->first();
                    $visisted_user = $name->name;
                }
                if($data['user_type'] ==3){
                    $name = LocalbodyUser::select('name')->where('id',$data['user_id'])->first();
                    $visisted_user = $name->name;
                }
                if($data['user_type'] ==4){
                    $name = Installer::select('name')->where('id',$data['user_id'])->first();
                    $visisted_user = $name->name;
                }
                if($data['user_type'] ==5){
                    $name = Inspector::select('name')->where('id',$data['user_id'])->first();
                    $visisted_user = $name->name;
                }
                $auditTrailData[$i]=$data;
                $auditTrailData[$i]['user_id']= $visisted_user;
                //$auditTrailData[]='test'; 
            }
            return view('backend.mnre.auditTrail',compact('auditTrailData'));
        }
        $validatedData = $request->validate([
            'fromDate'=>'required',
            'toDate'=>'required',
        ]);
        $fromdata=$request->input('fromDate');
        $todata=$request->input('toDate');
        
        //$auditTrailData= AuditTrail::whereBetween('entry_date', [$fromdata , $todata.' 23:59:59'])->get();//(entry_date) yeh column name hai jo database me likha h 
        /*********************Added by Ekta*********11/09/2022*/
        $auditData= AuditTrail::whereBetween('entry_date', [$fromdata , $todata.' 23:59:59'])->orderBy("entry_date",'DESC')->limit(200)->get()->toArray();
        $i=0;
        foreach($auditData as $data){$i++;
            $visisted_user = 'Guest';
            if($data['user_type'] ==1){
                $name = MNRE::select('name')->where('id',$data['user_id'])->first();
                $visisted_user = $name->name;
            }
            if($data['user_type'] ==2){
                $name = StateImplementingAgencyUser::select('name')->where('id',$data['user_id'])->first();
                $visisted_user = $name->name;
            }
            if($data['user_type'] ==3){
                $name = LocalbodyUser::select('name')->where('id',$data['user_id'])->first();
                $visisted_user = $name->name;
            }
            if($data['user_type'] ==4){
                $name = Installer::select('name')->where('id',$data['user_id'])->first();
                $visisted_user = $name->name;
            }
            if($data['user_type'] ==5){
                $name = Inspector::select('name')->where('id',$data['user_id'])->first();
                $visisted_user = $name->name;
            }
            $auditTrailData[$i]=$data;
            $auditTrailData[$i]['user_id']= $visisted_user;
            
            //$auditTrailData[]='test'; 
        }
        return view('backend.mnre.auditTrail',compact('auditTrailData'));
    }
    //post function main where condition m entry_date ko between use kr apply kiya
    /******************************25/08/2022************/
    public function smallBiogasList(Request $request)
       {
        $state = NULL; $status = NULL; $customer_type = NULL; $filters=[];

        // $consumers = Consumer::getAll($state, $status, $priority);
        if($request->isMethod('post')){
            if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
            if($request->filter['status']!=NULL) $status = $request->filter['status'];
            if(!empty($request->filter['customer_type'])) $customer_type = $request->filter['customer_type'];
            $filters = $request->filter;
        }

        $states = State::All();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List  ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        $smallBiogasData = Consumer::getSmallBiogasData($state, $status, $customer_type);
        //getSmallBiogasData y function model m bnaya hai 
        return view('backend.common.smallBiogasList', compact('smallBiogasData','states','filters'));
    }
    public function mediumBiogasListBelow10KW()
    {
        $mediumBiogasData = mediumBiogasPlantBelow10KW::all();
       
        return view('backend.common.mediumBiogasListBelow10KW', compact('mediumBiogasData'));
    }
    public function viewAbove10KW()
    {
        $mediumBiogasData = mediumBiogasPlantAbove10KW::all();
       
        return view('backend.common.listMediumBiogasAbove10KW', compact('mediumBiogasData'));
    }
    public function displayBiogasAbove10KW(Request $request, $id){
        $id = base64_decode($id);
        $consumer = mediumBiogasPlantAbove10KW::getById($id);
        $consumer_log = MediumBiogasPlantAbove10KWLog::getByIdSNALog($id);
    
        $consumer['cattles'] = json_decode($consumer['cattles'], true);
        $consumer['other_sources'] = json_decode($consumer['other_sources'], true);
            // $editable = 'disabled';
        return view('backend.common.mediumBiogasAbove10KWDisplay', compact('consumer','consumer_log'));
    }
    public function displayBiogasBelow10KW(Request $request, $id){
        $id = base64_decode($id);
        $consumer_log = MediumPlantBelowLog::getByIdSNALog($id);
        $consumer = mediumBiogasPlantBelow10KW::getById($id);
        $consumer['cattles_details'] = json_decode($consumer['cattles_details'], true);
        $consumer['other_sources'] = json_decode($consumer['other_sources'], true);
            // $editable = 'disabled';
        return view('backend.common.mediumBiogasBelow10KWDisplay', compact('consumer','consumer_log'));
    }
    public function displaysmallBiogasData(Request $request, $id){
        $id = base64_decode($id);
        $consumer = Consumer::smallgetById($id);

        $consumer_log = ConsumerLog::getByIdSNALog($id);
        ////// audit log
        $auditData = array('action_type'=>'3','description'=>'View Proposal for Small Biogas Plants','user_type'=>'1');
        $this->auditTrail($auditData);
        $consumer['number_of_cattles'] = json_decode($consumer->number_of_cattle, true);
         ////// audit log
        $auditData = array('action_type'=>'1','description'=>'Proposal for Small Biogas Plants','user_type'=>'1');
        $this->auditTrail($auditData);
            ///////////
    
        return view('backend.common.smallBiogasPlantDisplay', compact('consumer','consumer_log'));
    }
//sanjeev coding/////
public function addRemarksSmall(Request $request){
    $user_id=Auth::user()->id;
    $data_log=new ConsumerLog();
    $data_log->user_id=$user_id;
    $data_log->user_state_id=$request->input('user_state_id')!=NULL?1:0;
    $data_log->application_id=$request->input('small_plant_id');
    $data_log->name=$request->input('name')!=NULL?1:0;
    $data_log->phone=$request->input('phone')!=NULL?1:0;
    $data_log->email=$request->input('email')!=NULL?1:0;
    $data_log->category=$request->input('category')!=NULL?1:0;
    $data_log->state_id=$request->input('state_id')!=NULL?1:0;
    $data_log->district_id=$request->input('district_id')!=NULL?1:0;
    $data_log->sub_district_id=$request->input('sub_district_id')!=NULL?1:0;
    $data_log->block=$request->input('block')!=NULL?1:0;
    $data_log->village=$request->input('village')!=NULL?1:0;
    $data_log->localbody_type=$request->input('localbody_type')!=NULL?1:0;
    $data_log->panchayat=$request->input('panchayat')!=NULL?1:0;
    $data_log->ward_no=$request->input('ward_no')!=NULL?1:0;
    $data_log->post=$request->input('post')!=NULL?1:0;
    $data_log->house_no=$request->input('house_no')!=NULL?1:0;
    $data_log->toilet_linked=$request->input('toilet_linked')!=NULL?1:0;
    $data_log->existing_biogas_plant=$request->input('existing_biogas_plant')!=NULL?1:0;
    $data_log->slurry_filter_unit=$request->input('slurry_filter_unit')!=NULL?1:0;
    $data_log->cattle_available=$request->input('cattle_available')!=NULL?1:0;
    $data_log->status=$request->input('status');
    $data_log->sna_remarks=$request->input('comment');
    $data_log->save();

    $id=$request->input('small_plant_id');
    $data = Consumer::find($id);
    $data->status = $request->input('status');
    $data->sna_remarks = $request->input('comment');
    $data->save();
        ////// audit log
    $auditData = array('action_type'=>'3','description'=>'Remarks status by SNA ','user_type'=>'1');
    $this->auditTrail($auditData);
        ///////////
    return redirect()->back()->with('status','SNA Updated Successfully');
// $data=SmallBiogasPlant->find();
}
public function saveRemarks(Request $request){
    $user_id=Auth::user()->id;
    $id=$request->get('small_biogas_id');
    $data = Consumer::find($id);
    $data->status = $request->get('status');
    $data->mnre_remarks_by_sna = $request->get('mnre_remarks_by_sna');
    $update=$data->save();

    $data1 = new ConsumerLog();
    $data1->application_id = $id;
    $data1->user_id = $user_id;
    $data1->status = $request->input('status');
    $data1->mnre_remarks_by_sna = $request->input('mnre_remarks_by_sna');
    $data1->save();
    ////// audit log
    $auditData = array('action_type'=>'3','description'=>'remarks Forwarded to mnre  by SNA','user_type'=>'1');
    $this->auditTrail($auditData);
    echo  $id;
    die; 
}
public function addRemarksBelow(Request $request){    
   
    $user_id=Auth::user()->id;
    $data_log=new MediumPlantBelowLog();
    $data_log->user_id=$user_id;
    $data_log->user_state_id=$request->input('user_state_id')!=NULL?1:0;
    $data_log->application_id=$request->input('medium_below_plant_id');
    $data_log->organization_name=$request->input('organization_name')!=NULL?1:0;
    $data_log->organization_address=$request->input('organization_address')!=NULL?1:0;
    $data_log->project_name=$request->input('project_name')!=NULL?1:0;

    $data_log->project_address=$request->input('project_address')!=NULL?1:0;
    $data_log->applications_details=$request->input('applications_details')!=NULL?1:0;
    $data_log->capacity=$request->input('capacity')!=NULL?1:0;
    $data_log->manufacturer_name=$request->input('manufacturer_name')!=NULL?1:0;
    $data_log->required_daily_power=$request->input('required_daily_power')!=NULL?1:0;
    $data_log->biogas_generation=$request->input('biogas_generation')!=NULL?1:0;
    $data_log->no_of_plants=$request->input('no_of_plants')!=NULL?1:0;
    $data_log->actual_cost=$request->input('actual_cost')!=NULL?1:0;
    $data_log->operational_hours=$request->input('operational_hours')!=NULL?1:0;
    $data_log->project_cost=$request->input('project_cost')!=NULL?1:0;
    $data_log->amount_of_cfa=$request->input('amount_of_cfa')!=NULL?1:0;
    $data_log->status=$request->input('status');
    $data_log->sna_remarks=$request->input('comment');
    $data_log->save();

    $id=$request->input('medium_below_plant_id');
    $data = mediumBiogasPlantBelow10KW::find($id);
    $data->status = $request->input('status');
    $data->sna_remarks = $request->input('comment');
    $data->save();
        ////// audit log
    $auditData = array('action_type'=>'3','description'=>'Remarks status by SNA For Medium','user_type'=>'1');
    $this->auditTrail($auditData);
        ///////////
    return redirect()->back()->with('status','SNA Status Updated Successfully');
}
public function saveBelowRemarks(Request $request){
    $user_id=Auth::user()->id;
    $id=$request->get('small_biogas_id');
    $data = mediumBiogasPlantBelow10KW::find($id);
    $data->status = $request->get('status');
    $data->mnre_remarks_by_sna = $request->get('mnre_remarks_by_sna');
    $update=$data->save();

    $data1 = new MediumPlantBelowLog();
    $data1->application_id = $id;
    $data1->user_id = $user_id;
    $data1->status = $request->input('status');
    $data1->mnre_remarks_by_sna = $request->input('mnre_remarks_by_sna');
    $data1->save();
    ////// audit log
    $auditData = array('action_type'=>'3','description'=>'remarks Forwarded to mnre  by SNA','user_type'=>'1');
    $this->auditTrail($auditData);
    echo  $id;
    die; 
}
public function addRemarksAbove(Request $request){ 
    $user_id=Auth::user()->id;
    $data_log=new MediumBiogasPlantAbove10KWLog();
    $data_log->user_id=$user_id;
    $data_log->user_state_id=$request->input('user_state_id')!=NULL?1:0;
    $data_log->application_id=$request->input('medium_above_plant_id');
    $data_log->beneficiary_name=$request->input('beneficiary_name')!=NULL?1:0;
    $data_log->gps=$request->input('gps')!=NULL?1:0;
    $data_log->contact_number=$request->input('contact_number')!=NULL?1:0;

    $data_log->category=$request->input('category')!=NULL?1:0;
    $data_log->generated_power=$request->input('generated_power')!=NULL?1:0;
    $data_log->required_biogas=$request->input('required_biogas')!=NULL?1:0;
    $data_log->plant_size=$request->input('plant_size')!=NULL?1:0;
    $data_log->agricultural_waste=$request->input('agricultural_waste')!=NULL?1:0;
    $data_log->raw_material_file=$request->input('raw_material_file')!=NULL?1:0;
    $data_log->latrine_attached_no=$request->input('latrine_attached_no')!=NULL?1:0;
    $data_log->users_no=$request->input('users_no')!=NULL?1:0;
    $data_log->land_for_plant=$request->input('land_for_plant')!=NULL?1:0;
    $data_log->commissioning_procurement_detail=$request->input('commissioning_procurement_detail')!=NULL?1:0;
    $data_log->quantum_power=$request->input('quantum_power')!=NULL?1:0;

    $data_log->power_documents=$request->input('power_documents')!=NULL?1:0;
    $data_log->engine_type=$request->input('engine_type')!=NULL?1:0;
    $data_log->plant_cost=$request->input('plant_cost')!=NULL?1:0;
    $data_log->manure_management=$request->input('manure_management')!=NULL?1:0;
    $data_log->maintenance_funds=$request->input('maintenance_funds')!=NULL?1:0;
    $data_log->undertaking_nodal_ajency=$request->input('undertaking_nodal_ajency')!=NULL?1:0;
    $data_log->mechanism_to_transfer=$request->input('mechanism_to_transfer')!=NULL?1:0;
    $data_log->project_information=$request->input('project_information')!=NULL?1:0;
    $data_log->undertaking=$request->input('undertaking')!=NULL?1:0;

    $data_log->status=$request->input('status');
    $data_log->sna_remarks=$request->input('comment');
    $data_log->save();

    $id=$request->input('medium_above_plant_id');
    $data = mediumBiogasPlantAbove10KW::find($id);
    $data->status = $request->input('status');
    $data->sna_remarks = $request->input('comment');
    $data->save();
        ////// audit log
    $auditData = array('action_type'=>'3','description'=>'Remarks status by SNA For Medium','user_type'=>'1');
    $this->auditTrail($auditData);
        ///////////
    return redirect()->back()->with('status','SNA Status Updated Successfully');
}
public function saveAboveRemarks(Request $request){
    $user_id=Auth::user()->id;
     $id=$request->get('small_biogas_id');
    $data = mediumBiogasPlantAbove10KW::find($id);
    $data->status = $request->get('status');
    $data->mnre_remarks_by_sna = $request->get('mnre_remarks_by_sna');
    $update=$data->save();

    $data1 = new MediumBiogasPlantAbove10KWLog();
    $data1->application_id = $id;
    $data1->user_id = $user_id;
    $data1->status = $request->input('status');
    $data1->mnre_remarks_by_sna = $request->input('mnre_remarks_by_sna');
    $data1->save();
    ////// audit log
    $auditData = array('action_type'=>'3','description'=>'remarks Forwarded to mnre  by SNA','user_type'=>'1');
    $this->auditTrail($auditData);
    echo  $id;
    die; 
}
}