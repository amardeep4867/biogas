<?php

namespace App\Http\Controllers\Backend\Mnre;
header("Set-Cookie: key=value; path=/biogas; domain=http://10.153.73.99/; HttpOnly; Secure; SameSite=Strict");  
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
use App\Models\Beneficiary;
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
use App\Models\Feedback;
use App\Models\Notification;
use App\Imports\InspectorImport;
use App\Imports\InstallerImport;
use App\Imports\LocalbodyImport;
use App\Imports\StateImplementingAgencyImport;
use App\Models\SiaStateMapping;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\EmailSmsNotifications;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\Console\Input\Input;
use App\Exports\ExportUser;
use PDF;
use App\Models\PasswordHistoryLog;


use DB, URL, Auth, Hash, Storage,Session, Validator, Config;


class MainController extends Controller
{
    use General;
    public function __construct()
    {
        $this->emailSmsNotifications = new EmailSmsNotifications();
      // dd(Auth::user());
    }

    public function index(Request $request) 
    {
        $from_date = '0000-00-00 00:00'; $to_date = date('Y-m-d h:i');$filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }

        if($from_date != '')
            { 
                $from_date =  date('Y-m-d',strtotime($from_date));
                $from_date=$from_date.' 00:00';
        }
        if($to_date != '')
            { 
             $to_date =  date('Y-m-d',strtotime($to_date));
             $to_date=$to_date.' 23:59';
            
        }
        $dashboard = new Dashboard();
        $data = $dashboard->getMNREDashboardData($from_date,$to_date);
        $auditData = array('action_type'=>'1','description'=>'User viewed MNRE Dashboard','user_type'=>'1');
        $this->auditTrail($auditData);

        // forced 90 days password change policy
        // $user = Auth::user();
        // $lastUpdated = $user->password_updated_at ?? $user->updated_at;
        // $today = '2025-02-13 16:05:00'; //date when forcefully applied 
        // // if($lastUpdated == '')

        // $ninetyDaysAgo = Carbon::now()->subDays(90);
        // // return  Carbon::now('Asia/Kolkata')->startOfDay(); ;
        
        // if ($lastUpdated->lessThanOrEqualTo($today)) {
        //     session()->flash('password_expired', true);
        // }elseif($lastUpdated < $ninetyDaysAgo){
        //     session()->flash('password_expired', true);
        // }


        return view('backend.mnre.dashboard', compact('data','filters'));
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
        if(empty($request->id)){
                 $validatedData=$request->validate([
                     'name' => 'required|regex:/^[a-zA-Z ]+$/u|max:30',
                     'email' => 'required|email|unique:mnre_users',
                     'password' => 'required|min:6'
                ],
                [
                    'name.regex'=>'Name must be only characters',
                    'email.email' => 'Email must be only valid',
                    'email.unique' => 'This email exist in database, email must be unique',                  
                ]);
           }else{
            $validatedData=$request->validate([
                     'name' => 'required|regex:/^[a-zA-Z ]+$/u|max:30',
                     'email' => 'required|email|unique:mnre_users,email,'.$request->id
                ],
                [
                    'name.regex'=>'Name must be only characters',
                    'email.email' => 'Email must be only valid',
                    'email.unique' => 'This email exist in database, email must be unique',                  
                ]);
           }
            

        try{
            $userData = [
                'name' => $request->name,
                'email' => $request->email
            ];
           
           // Decrypt Password
         $random_session_id1 = Session::get('random_session_id1');
         $random_session_id2 = Session::get('random_session_id2');
         $key = hex2bin("0123456789abcdef0123456789abcdef");
         $iv =  hex2bin("abcdef9876543210abcdef9876543210");   
         
         $decryptedPwd = openssl_decrypt($request->password, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
         $password = trim($decryptedPwd);
         $password =  str_replace($random_session_id1,"",$password);
         $password =  str_replace($random_session_id2,"",$password);
         $request->password = trim($password);
       
        if(!empty($request->password))
             $userData['password'] = hash::make($request->password);
        if($request->password!="")
        {
        if(!$this->passwordPolicyTest($request->password)){
        $error = 'Password Should be minimun 6 characters in which 1 uppercase,1 lowercase,1 digit,1 special characters';
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>' MNRE User Test password Policy  ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        
        return redirect()->back()->with("error", $error);
    }
}
        
            if(empty($request->id)){
               $msg = 'New MNRE user created successfully!';
               $user = Mnre::create($userData);
               $passwordLog=new PasswordHistoryLog();
               $passwordLog->user_type = 'mnre';
               $passwordLog->user_id = $user->id;
               $passwordLog->password = hash::make($request->password);
               $passwordLog->created_by = Auth::user()->id;
               $passwordLog->save();

                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'2','description'=>' MNRE User create new user ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
            }
            else{                
                $msg = 'MNRE user updated successfully!';               

                $histories=PasswordHistoryLog::select('password')->where('user_id',$request->id)->where('user_type','mnre')->get();
               
                foreach($histories as $history)
                { 
                    if ((Hash::check($request->password,$history->password))) {
                      return redirect()->back()->with("error","This password already used previously");  
                    }
                }
                

                Mnre::where('id', $request->id)->update($userData);
                $passwordLog=new PasswordHistoryLog();
               $passwordLog->user_type = 'mnre';
               $passwordLog->user_id = $request->id;
               $passwordLog->password = Hash::make($request->password);
               $passwordLog->created_by = Auth::user()->id;
               $passwordLog->save();
           /*************************Audit Trail Start**********************************/
           $auditData = array('action_type'=>'1','description'=>' MNRE User  Match Password ','user_type'=>'1');
           $this->auditTrail($auditData);
           /*************************Audit Trail End**********************************/
       } 
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type'=>'3','description'=>' MNRE User Update data in mnre-user-list ','user_type'=>'1');
                $this->auditTrail($auditData);
                /*************************Audit Trail Start**********************************/
                 return redirect('mnre/mnre-user-list')->with("status", $msg);
            }
        catch(\Exception $e){
            return redirect()->back()->with("error",$e->getMessage());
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
   
   $states = State::orderBy('name')->get();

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
    $states = State::orderBy('name')->get();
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
            $states = State::orderBy('name')->get();                
            $programs = Program::all();
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type'=>'1','description'=>'User viewed create State Implementing Agency form ','user_type'=>'1');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/
            return view('backend.mnre.createStateImplementingAgency', compact('states', 'programs'));
        }
        elseif($request->isMethod('post')){
            
            $dataArray = [
                'name' => $request->name,
                'contact_person' => $request->contact_person,
                'phone' => $request->phone,
                'nodal' => $request->nodal,
                'address' => $request->address,
                'website' => $request->website,
                'email' => $request->email,
                'username' => $request->username,
                'short_info' => $request->short_info
            ];
           
            if(!$request->has('id')){
                $validation = Validator::make($request->all(),[
                    'name' => 'required',
                    'nodal' => 'required',
                    'address' => 'required',
                    'state_id' => 'required',
                    'contact_person' => 'required',
                    'phone' => 'required|min:10|max:10|digits:10|unique:state_implementing_agency_users',
                    'email' => 'required|email|unique:state_implementing_agency_users',
                    'username' => 'required|unique:state_implementing_agency_users',
                     'logo' => [
                                'nullable',
                                'file',
                                'mimes:jpg,jpeg,png,gif',
                                'max:2048',
                                function ($attribute, $value, $fail) {
                                    $originalName = $value->getClientOriginalName();

                                    // 1. Block dangerous extensions in middle (e.g. shell.php.jpg)
                                    if (preg_match('/\.(php|exe|sh|bat)\./i', $originalName)) {
                                        return $fail('Invalid file name: suspicious extension found.');
                                    }

                                    // 2. Block repeated extensions (e.g. image.png.png)
                                    $parts = explode('.', $originalName);
                                    $extCounts = array_count_values($parts);
                                    foreach ($extCounts as $ext => $count) {
                                        if ($count > 1 && in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])) {
                                            return $fail('Invalid file name: repeated extension not allowed.');
                                        }
                                    }
                                }
                            ],
                ],
                [
                    'name.regex'=>'Name must be only characters',
                    'email.email' => 'Email must be only valid',
                    'phone.unique' => 'Same contact number is already exist in database', 
                    'email.unique' => 'This email is already exist in database', 
                    'username.unique' => 'Same Name of username is already exist in database',                  
                ]);
                 $error_array = array();
                $success_output = '';
                if($validation->fails())
                {
                     foreach ($validation->messages()->getMessages() as $field_name => $messages)
                {
                    $error_array[]=$messages[0];
                }
                $success_output = implode(',',$error_array);
                                return redirect()->back()->withInput()->with("error", $success_output);
                }
                $uniqueId = $this->generateIdForStakeholders('SIA', $request->state_id);
                $dataArray['state_implementing_agency_id'] = $uniqueId;
                if($request->hasFile('logo')){
                    $file = $request->file('logo');

                    $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/logos/state-implementing-agency/'.$uniqueId.'/';
                    $file->move($destinationPath, $filename);
                    $dataArray['logo'] = $filename;
                }
                $password = $this->generateRandomString(10);
                $dataArray['password'] = bcrypt($password);
                $dataArray['date_of_reg'] =  date('d-m-Y');

               $agency = StateImplementingAgencyUser::create($dataArray);

                //SIA STATE MAPPING
                   
                   $stateData=$request->state_id;
                   foreach($stateData as $key=>$state)
                   {
                    $siaState=new SiaStateMapping();
                    $siaState->sia_id=$agency->id;
                    $siaState->state_id=$stateData[$key];
                    $siaState->save();
                   }

                if($agency){
                    /*************************Audit Trail Start**********************************/
                    $auditData = array('action_type'=>'2','description'=>'Create data in  create State Implementing Agency data by user ','user_type'=>'1');
                    $this->auditTrail($auditData);
                    /*************************Audit Trail Start**********************************/
                    return redirect('mnre/state-implementing-agency-list')->with("status","State implementing agency added successfully !");
                }
            }
            else {
                $validation = Validator::make($request->all(),[
                    'name' => 'required',
                    'nodal' => 'required',
                    'address' => 'required',
                    'state_id' => 'required',
                    'contact_person' => 'required',
                    'phone' => 'required|min:10|max:10|digits:10|unique:state_implementing_agency_users,phone,'.$request->id,
                     'email' => 'required|email|unique:state_implementing_agency_users,email,'.$request->id,
                     'username' => 'required|unique:state_implementing_agency_users,username,'.$request->id,
                      'logo' => [
                                'nullable',
                                'file',
                                'mimes:jpg,jpeg,png,gif',
                                'max:2048',
                                function ($attribute, $value, $fail) {
                                    $originalName = $value->getClientOriginalName();

                                    // 1. Block dangerous extensions in middle (e.g. shell.php.jpg)
                                    if (preg_match('/\.(php|exe|sh|bat)\./i', $originalName)) {
                                        return $fail('Invalid file name: suspicious extension found.');
                                    }

                                    // 2. Block repeated extensions (e.g. image.png.png)
                                    $parts = explode('.', $originalName);
                                    $extCounts = array_count_values($parts);
                                    foreach ($extCounts as $ext => $count) {
                                        if ($count > 1 && in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])) {
                                            return $fail('Invalid file name: repeated extension not allowed.');
                                        }
                                    }
                                }
                            ],
                ],
                [
                    'name.regex'=>'Name must be only characters',
                    'phone.unique' => 'Same contact number is already exist in database', 
                    'email.email' => 'Email must be only valid',
                    'email.unique' => 'This email is already exist in database', 
                    'username.unique' => 'Same Name of username is already exist in database',                  
                ]);
                 $error_array = array();
                $success_output = '';
                if($validation->fails())
                {
                     foreach ($validation->messages()->getMessages() as $field_name => $messages)
                {
                    $error_array[]=$messages[0];
                }
                $success_output = implode(',',$error_array);
                                return redirect()->back()->withInput()->with("error", $success_output);
                }

                $siaUser = StateImplementingAgencyUser::select('state_implementing_agency_id','id')->where('id', $request->id)->first();
                if($request->hasFile('logo')){
                    $file = $request->file('logo');

                    $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/logos/state-implementing-agency/'.$siaUser->state_implementing_agency_id.'/';
                    $file->move($destinationPath, $filename);
                    $dataArray['logo'] = $filename;
                }

                StateImplementingAgencyUser::where('id', $request->id)->update($dataArray);
                //SIA STATE MAPPING
                   $stateData=$request->state_id;

                   $stateDelete=SiaStateMapping::where('sia_id',$request->id)->delete();
                   foreach($stateData as $key=>$state)
                   {
                    $siaState=new SiaStateMapping();
                    $siaState->sia_id=$request->id;
                    $siaState->state_id=$stateData[$key];
                    $siaState->save();
                   }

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
        $auditData = array('action_type'=>'3','description'=>'Error:'.$e->getMessage(),'user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return redirect()->back()->with("error",$e->getMessage());
    }
}

public function stateImplementingAgencyEdit(Request $request, $id)
{ 
    $id = base64_decode($id);
    $stateImplementingAgencyUser = StateImplementingAgencyUser::getById(null, $id);


    $siaStates=SiaStateMapping::where('sia_id',$id)->pluck('state_id')->all();
    $programs = Program::all();
    $states = State::orderBy('name')->get();
   
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User viewed state Implementing Agency Edit page  ','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    return view('backend.mnre.createStateImplementingAgency', compact('stateImplementingAgencyUser', 'programs', 'states','siaStates'));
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
    $states = State::orderBy('name')->get();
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
    $states = State::orderBy('name')->get();
    $editable = 'disabled';
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed  edit installer Detail page ','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    return view('backend.mnre.createInstaller', compact('installer', 'programs', 'states', 'editable'));
}


public function consumerList(Request $request)
{  

    $state = NULL; $status = NULL; $priority = NULL; $filters=[];
    if($request->isMethod('post')){
        if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
        if(!empty($request->filter['status'])) $status = $request->filter['status'];
        if(!empty($request->filter['priority']) && $request->filter['priority'] != 'All') $priority = $request->filter['priority'];
        $filters = $request->filter;
    }
    $consumers = Consumer::getAll($state, $status, $priority);
    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List  ','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/      
    return view('backend.common.consumerList', compact('consumers','states','filters'));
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

          $auditData = array('action_type'=>'1','description'=>'User viewed edit profile form ','user_type'=>'1');
            $this->auditTrail($auditData);
            return view('backend.mnre.editProfile', compact('user'));
        }

        $user->name = $request->name;
        $isSaved = $user->save();

        $auditData = array('action_type'=>'3','description'=>'User updated profile ','user_type'=>'1');
            $this->auditTrail($auditData);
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

// Decrypt Password
         $random_session_id1 = Session::get('random_session_id1');
         $random_session_id2 = Session::get('random_session_id2');
         $key = hex2bin("0123456789abcdef0123456789abcdef");
         $iv =  hex2bin("abcdef9876543210abcdef9876543210");  

         $current_password = openssl_decrypt($request->current_password, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
         $current_password = trim($current_password);
         $current_password =  str_replace($random_session_id1,"",$current_password);
         $current_password =  str_replace($random_session_id2,"",$current_password);
    

         $new_password = openssl_decrypt($request->new_password, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
         $new_password = trim($new_password);
         $new_password =  str_replace($random_session_id1,"",$new_password);
        $new_password =  str_replace($random_session_id2,"",$new_password);
        

         $new_password_confirmation = openssl_decrypt($request->new_password_confirmation, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
         $new_password_confirmation = trim($new_password_confirmation);
         $new_password_confirmation =  str_replace($random_session_id1,"",$new_password_confirmation);
       $new_password_confirmation =  str_replace($random_session_id2,"",$new_password_confirmation); 
         
        
       if (!(Hash::check($current_password, Auth::user()->password))) {
        
           /*************************Audit Trail Start**********************************/
           $auditData = array('action_type'=>'1','description'=>' MNRE User  Match Password ','user_type'=>'1');
           $this->auditTrail($auditData);
           /*************************Audit Trail Start**********************************/
                // The passwords matches
           return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
       }
        
        if($new_password!=$new_password_confirmation){    
        $error = 'New Password and Confirm Password not match';
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'New Password and Confirm Password not match','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return redirect()->back()->with("error", $error);
    }

    if ( (strpos($new_password,Auth::user()->name) !== false)  ) {       
          return redirect()->back()->with("error","Password not match as well as name");  
     }

        $user_type=Auth::getDefaultDriver();
        $user_id=Auth::user()->id;

        $histories=PasswordHistoryLog::select('password')->where('user_id',$user_id)->where('user_type','mnre')->get();               
                foreach($histories as $history)
                { 
                    if ((Hash::check($new_password,$history->password))) {
                      return redirect()->back()->with("error","This password already used previously");  
                    }
                }

        
    
       if(!$this->passwordPolicyTest($new_password)){
        $error = 'Failed strong password policy!';
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>' MNRE User Test password Policy  ','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return redirect()->back()->with("error", $error);
    }

            //Change Password
   $user = Auth::user();
   $user->password = Hash::make($new_password);
   $user->save();
   $passwordLog=new PasswordHistoryLog();
   $passwordLog->user_type = $user_type;
   $passwordLog->user_id = Auth::user()->id;
   $passwordLog->password = Hash::make($new_password);
   $passwordLog->created_by = Auth::user()->id;
   $passwordLog->save();
   /*************************Audit Trail Start**********************************/
   $auditData = array('action_type'=>'2','description'=>' MNRE User Inserted new password  ','user_type'=>'1');
   $this->auditTrail($auditData);
   /*************************Audit Trail Start**********************************/

     // push notification
     $notification_message = "Password changed successfully! If you did not change your password, please contact the administrator immediately.";
     $from_user_id = Auth::user()->id;
     $from_user_type = '1';
     $to_user_id = Auth::user()->id;
     $to_user_type = '1';
     $notification_type = '';

      Notification::notifications($notification_message,$from_user_id,$from_user_type,$to_user_id,$to_user_type,$notification_type);  

   return redirect()->back()->with("status","Password changed successfully !");
// } catch (\Throwable $th) {

//     return redirect()->back()->with("error","Server Error !");
// }
}
catch(Exception $e) {
  //echo 'Message: ' .$e->getMessage();
  return redirect()->back()->with("error","Server Error !");
}
}
   
/******************************25/08/2022************/
public function userAuditTrail(Request $request){
   $from_date = NULL; $to_date = NULL;$filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed audit trail section','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        if($from_date!=null && $to_date!=null){
    $auditTrailData= AuditTrail::whereBetween('entry_date', [$from_date , $to_date.' 23:59:59'])->orderBy("entry_date",'DESC')->get()->toArray();
}else{
    $auditTrailData= AuditTrail::orderBy("entry_date",'DESC')->get()->toArray();
}
    return view('backend.mnre.auditTrail',compact('auditTrailData','filters'));
}
public function userAuditTrailNew(Request $request){
   $from_date = NULL; $to_date = NULL;$filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed audit trail section','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        if($from_date!=null && $to_date!=null){
    $auditTrailData= AuditTrail::whereBetween('entry_date', [$from_date , $to_date.' 23:59:59'])->orderBy("entry_date",'DESC')->get()->toArray();
}else{
    $auditTrailData= AuditTrail::orderBy("entry_date",'DESC')->get()->toArray();
}
    return view('backend.mnre.auditTrail',compact('auditTrailData','filters'));
}

public function smallBiogasList(Request $request)
{ 
    
    $state = NULL;  
    $month = NULL;
    $year = NULL;
    $status = NULL;
    $customer_type = NULL;
    $filters = [];
    $tab = $request->query('tab');
    if($tab=='Installation')
    {
      $status='Installation';  
    }
    if($tab=='Inspection')
    {
      $status='Installed and Verified';  
    }
    if($tab=='To be Verified')
    {
      $status='To be Verified';  
    }
    if($tab=='Verified')
    {
      $status='Verified';  
    }
    if($tab=='Subsidy Pending')
    {
      $status='Subsidy Pending';  
    }
    if($tab=='Subsidy Disbursed')
    {
      $status='Subsidy Disbursed';  
    }
    if ($tab == 'Rejected') {
        $status = 'Rejected';
    }

        
if ($request->isMethod('post')) {
     if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
        if (!empty($request->filter['month'])) $month = $request->filter['month'];
        if (!empty($request->filter['year'])) $year = $request->filter['year']; 
        if (!empty($request->filter['status'])) $status = $request->filter['status'];
        if (!empty($request->filter['customer_type']))
            $customer_type = $request->filter['customer_type'];
        $filters = $request->filter;
    }
    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List  ','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    $smallBiogasData = Consumer::getSmallBiogasData($state,$month,$year,$status,$customer_type);
        //getSmallBiogasData y function model m bnaya hai 
    if($tab=='Installation')
    {
      $status='Installed';  
    }
    if($tab=='Inspection')
    {
      $status='Inspected';  
    }
    return view('backend.common.smallBiogasList', compact('smallBiogasData','states','filters','status'));
}
public function mediumBiogasListBelow10KW()
{
   /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>' User View below medium biogas list','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
    $mediumBiogasData = mediumBiogasPlantBelow10KW::where('status',4)->get();
    return view('backend.common.mediumBiogasListBelow10KW', compact('mediumBiogasData'));
}
public function viewAbove10KW()
{
     /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>' User View Above medium biogas list','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
    $mediumBiogasData = mediumBiogasPlantAbove10KW::where('status',4)->get();
    return view('backend.common.listMediumBiogasAbove10KW', compact('mediumBiogasData'));
}
public function displayBiogasAbove10KW(Request $request, $id){

     /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>' User View detail Above medium biogas list','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/

    $id = base64_decode($id);
    $consumer = mediumBiogasPlantAbove10KW::getById($id);
    $consumer_log = MediumBiogasPlantAbove10KWLog::getByIdSNALogMnre($id);
    $consumer['cattles'] = json_decode($consumer['cattles'], true);
    return view('backend.mnre.mediumBiogasAbove10KWDisplay', compact('consumer','consumer_log'));
}
public function displayBiogasBelow10KW(Request $request, $id){
    $id = base64_decode($id);
    $consumer_log = MediumPlantBelowLog::getByIdSNALogMnre($id);
    $consumer = mediumBiogasPlantBelow10KW::getById($id);
    $consumer['cattles_details'] = json_decode($consumer['cattles_details'], true);
    $consumer['other_sources'] = json_decode($consumer['other_sources'], true);
            // $editable = 'disabled';

     /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>' User View detail below medium biogas list','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
    return view('backend.mnre.mediumBiogasBelow10KWDisplay', compact('consumer','consumer_log'));
}
public function displaysmallBiogasData(Request $request, $id){
   
   $sna_id = Auth::user()->id;
        $id = base64_decode($id);
        $consumer = Consumer::smallgetById($id);
        $installerdetail=Installer::select('name','phone','email')->where('id',$consumer->installer_id)->first();
        $inspectordetail=Inspector::select('name','phone','email')->where('id',$consumer->inspector_id)->first();
        $installers = Installer::get();
        $inspectors = Inspector::where('state_id',$consumer->state_id)->get();
        $districts=District::select('code','name')->where('state_code',$consumer->state_id)->get();
       
        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'View Proposal for Small Biogas Plants', 'user_type' => '1');
        $this->auditTrail($auditData);
        $consumer['number_of_cattles'] = json_decode($consumer->number_of_cattle, true);


        $SmallBiogasPlantInformation = \App\Models\SmallBiogasPlantInformation::where('application_id',$id)->first();
        ////// audit log
        $auditData = array('action_type' => '1', 'description' => 'Proposal for Small Biogas Plants', 'user_type' => '1');
        $this->auditTrail($auditData);
                   
        ///////////
        return view('backend.mnre.smallBiogasPlantDisplay', compact('consumer','installers','districts','SmallBiogasPlantInformation','installerdetail','inspectors','inspectordetail'));
            ///////////
   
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
    $data_log->cattles=$request->input('cattles')!=NULL?1:0;
    $data_log->other_sources=$request->input('other_sources')!=NULL?1:0;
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
    echo $id;
    die; 
}
public function pdfview(Request $request)
    {
        $items = DB::table("items")->get();
        view()->share('items',$items);

 return $pdf->download('pdfview.pdf');
 die;
        if($request->has('download')){
            $pdf = PDF::loadView('pdf.pdfview')->setPaper('a5', 'landscape');
            return $pdf->stream('pdfview.pdf');
        }
        return view('pdfview');
    }
   public function exportUsers(Request $request){
   //$response = $next($request);
        $id=9;
        $name='UTTAR PRADESH';
       return Excel::download(new ExportUser($id,$name), 'users.xlsx',\Maatwebsite\Excel\Excel::XLSX);
    }
    public function updatecustomer(){
        $dataArray=['status'=>0,'sna_remarks'=>'','mnre_remarks_by_sna'=>'','report_send_mnre'=>0,'upload_file_by_mnre_report'=>'','remarks_by_mnre_report'=>''];
        DB::table('consumers')->update($dataArray);
        echo 1;
        die;
    }
    public function beneficiaryList(Request $request)
{
    $state = NULL; $status = NULL; $filters=[];
    if($request->isMethod('post')){
        if(!empty($request->filter['state'])) $state = $request->filter['state'];
        if(!empty($request->filter['status'])) $status = $request->filter['status'];
        $filters = $request->filter;
    }
    $beneficiaries = Beneficiary::getAll($state, $status);
    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed beneficary List','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    return view('backend.common.beneficiaryList', compact('beneficiaries','states','filters'));
}
public function viewSmallBiogasList(Request $request)
{
    $state = NULL; $status = NULL; $customer_type = NULL; $filters=[];
    if($request->isMethod('post')){        
        if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
        $filters = $request->filter;
    }
    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List  ','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    $smallBiogasData = Consumer::getSmallBiogasData($state, $status, $customer_type);
    return view('backend.common.viewSmallBiogasList', compact('smallBiogasData','states','filters'));
}
public function viewSmallBiogasOldList(Request $request)
{
    $state = NULL; $status = NULL; $customer_type = NULL; $filters=[];
    if($request->isMethod('post')){        
        if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
        if($request->filter['status']!=NULL) $status = $request->filter['status'];
        if(!empty($request->filter['customer_type'])) $customer_type = $request->filter['customer_type'];
        $filters = $request->filter;
    }

    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List  ','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
    $smallBiogasData = Consumer::getSmallBiogasDataOld($state, $status, $customer_type);         
    return view('backend.common.viewSmallBiogasList', compact('smallBiogasData','states','filters'));
}

public function viewPopupSmallBiogasList(Request $request){
        $user_id=Auth::user()->id;
        $ids=$request->get('ids');

        $data = Consumer::getSmallBiogasDataReportPrivew($ids);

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
         $localbody_type=$value['localbody_type']=1?'RURAL':'URBAN';   
         $toilet_linked=$value['toilet_linked']=1?'Yes':'No';   
         $existing_biogas_plant=$value['existing_biogas_plant']=1?'Yes':'No';   
         $lpg_connection=$value['lpg_connection']=1?'Yes':'No';   
         $slurry_filter_unit=$value['slurry_filter_unit']=1?'Yes':'No';  
         $purpose_biogas=$value['purpose_biogas']=1?'Cooking':'Lightening'; 
         $number_of_cattle=$value['number_of_cattle']=1?'Yes':'No';      

        $html.="<table class='table' style='background-color:#f1f1f1;'><tbody>";
        $html.="<tr><td>Application ID: <b>".$value['consumer_id']."</b></td><td>Status:  ".$status."</td></tr>";
        $html.="<tr><td colspan='2'>SNA Remarks: ".$value['sna_remarks']."</td></tr>";
        $html.="<tr><td colspan='2'>Forword to MNRE  Remarks: ".$value['mnre_remarks_by_sna']."</td></tr>";
        $html.="<tr><td>Name</td><td>".$value['name']."</td></tr>";
        $html.="<tr><td>Contact Number</td><td>".$value['phone']."</td></tr>";
        $html.="<tr><td>Email</td><td>".$value['email']."</td></tr>";
        $html.="<tr><td colspan='2'>Address Details</td></tr>";
        $html.="<tr><td>House No.and Name</td><td>".$value['house_no']."</td></tr>";
        if($value['ward_no']!="")
        $html.="<tr><td>Ward No</td><td>".$value['ward_name']."</td></tr>";
        $html.="<tr><td>Panchayat / Municipal Corporation</td><td>".$value['localbody_name']."</td></tr>";
        $html.="<tr><td>Village / Area</td><td>".$value['village_name']."</td></tr>";
        $html.="<tr><td>Localbody Type</td><td>".$localbody_type."</td></tr>";
        $html.="<tr><td>Block</td><td>".$value['blocks_name']."</td></tr>";
        $html.="<tr><td>Sub District</td><td>".$value['sub_districts_name']."</td></tr>";
        $html.="<tr><td>District</td><td>".$value['district_name']."</td></tr>";
        $html.="<tr><td>State</td><td>".$value['state_name']."</td></tr>";
        $html.="<tr><td>Other Details</td><td></td></tr>";
        $html.="<tr><td>Do you require toilet linked biogas plants?</td><td>".$toilet_linked."</td></tr>";
        $html.="<tr><td>Do you already have a biogas plant installed?</td><td>".$existing_biogas_plant."</td></tr>";
        $html.="<tr><td>Interested in taking loan from bank? </td><td>".$value['bank_loan']."</td></tr>";
        $html.="<tr><td>Has LPG connection?</td><td>".$lpg_connection."</td></tr>";
        $html.="<tr><td>Intrested in biogas for..</td><td>".$purpose_biogas."</td></tr>";
        $html.="<tr><td>Do you require biogas slurry filter unit?</td><td>".$slurry_filter_unit."</td></tr>";
        $html.="<tr><td>Number of cattle available </td><td>".$number_of_cattle."</td></tr>";
        $html.="<tr><td>Comment</td><td>".$value['comment']."</td></tr>";
        $html.="</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";

    }
  echo $html;
  die; 
}
public function viewMediumBiogasUpto10kwList(Request $request){

 $state = NULL; $status = NULL;$filters=[];

        // $consumers = Consumer::getAll($state, $status, $priority);
    if($request->isMethod('post')){
        if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
        if($request->filter['status']!=NULL) $status = $request->filter['status'];
        $filters = $request->filter;
    }
    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
 $mediumBiogasData = mediumBiogasPlantBelow10KW::select('medium_plant_upto10.*','states.name as state_name')
                    ->leftjoin('states','states.code','=','medium_plant_upto10.state_id');
        switch($status){
            case '0': $mediumBiogasData->where('medium_plant_upto10.status', 0); break;
            case '1': $mediumBiogasData->where('medium_plant_upto10.status', 1); break;
            case '2': $mediumBiogasData->where('medium_plant_upto10.status', 2); break;
            case '3': $mediumBiogasData->where('medium_plant_upto10.status', 3); break;
            case '4': $mediumBiogasData->where('medium_plant_upto10.status', 4); break;
        }
        if($state !== null)
            $mediumBiogasData->where('medium_plant_upto10.state_id', $state);

           $mediumBiogasData->where('medium_plant_upto10.final_submission', '1');
         $mediumBiogasData->orderBy("medium_plant_upto10.id",'DESC');
        $mediumBiogasData = $mediumBiogasData->get();
 return view('backend.common.viewMediumBiogasListBelow10KW', compact('mediumBiogasData','states','filters'));
}
public function viewPopupMediumBiogasUpto10List(Request $request){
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
             $cattles_details = json_decode($value['cattles_details']);
             $other_sources = json_decode($value['other_sources']);

        $html.="<table class='table' style='background-color:#f1f1f1;'><tbody>";
        $html.="<tr><td>Application Id: <b>".$value['application_id']."</b></td><td>Status:  ".$status."</td></tr>";
        $html.="<tr><td colspan='2'>SNA Remarks: ".$value['sna_remarks']."</td></tr>";
        $html.="<tr><td colspan='2'>Forword to mnre Remarks: ".$value['mnre_remarks_by_sna']."</td></tr>";
        $html.="<tr><td>
Name of state Govt. Nodal Deptt. / Nodal Agency / BDTC/ KVIC other Approved Organization</td><td>".$value['organization_name']."</td></tr>";
        $html.="<tr><td>Address of state Govt. Nodal Deptt./Nodal Agency/BDTC/ KVIC other Approved Organization</td><td>".$value['organization_address']."</td></tr>";
        $html.="<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_name']."</td></tr>";
          $html.="<tr><td>State</td><td>".$value['state_name']."</td></tr>";
          $html.="<tr><td>District</td><td>".$value['district_name']."</td></tr>";
          $html.="<tr><td>Sub District</td><td>".$value['sub_district_name']."</td></tr>";
        $html.="<tr><td>Address of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>".$value['project_address']."</td></tr>";
        $html.="<tr><td>Details of site indicating location and address with expected load and use of electricity or biogas for thermal applications</td><td>".$value['applications_details']."</td></tr>";
        $html.="<tr><td>Capacity of biogas plant (cubic meter per day/per hour)</td><td>".$value['capacity']."</td></tr>";
        $html.="<tr><td>Mention details of cattles</td><td>".' Adult:'. $cattles_details->age.' Age:'.$cattles_details->age.' Weight:'.$cattles_details->weight."</td></tr>";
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
        $html.="<tr><td>Upload Undertaking on Non- Judical Stamp/e -Stamp paper</td><td><a
                                    href='preview-docs-beneficiary/BioDocument/".$value['undertaking']."'>View</a></td></tr>";
        
        $html.="</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
    }
  echo $html;
  die;
    }
    public function viewMediumBiogasAbove10kwList(Request $request){
    $mediumBiogasData = mediumBiogasPlantAbove10KW::get();

$state = NULL; $status = NULL;$filters=[];

        
    if($request->isMethod('post')){
        if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
        if($request->filter['status']!=NULL) $status = $request->filter['status'];
        $filters = $request->filter;
    }
    $states = State::orderBy('name')->get();
    /*************************Audit Trail Start**********************************/
    $auditData = array('action_type'=>'1','description'=>'User Viewed consumer List','user_type'=>'1');
    $this->auditTrail($auditData);
    /*************************Audit Trail Start**********************************/
 $mediumBiogasData = mediumBiogasPlantAbove10KW::select('medium_plant_above10.*','states.name as state_name')
                    ->leftjoin('states','states.code','=','medium_plant_above10.state_id');
        switch($status){
            case '0': $mediumBiogasData->where('medium_plant_above10.status', 0); break;
            case '1': $mediumBiogasData->where('medium_plant_above10.status', 1); break;
            case '2': $mediumBiogasData->where('medium_plant_above10.status', 2); break;
            case '3': $mediumBiogasData->where('medium_plant_above10.status', 3); break;
            case '4': $mediumBiogasData->where('medium_plant_above10.status', 4); break;
        }
        if($state !== null)
            $mediumBiogasData->where('medium_plant_above10.state_id', $state);

            $mediumBiogasData->where('medium_plant_above10.final_submission', '1');
            $mediumBiogasData->orderBy("medium_plant_above10.id",'DESC');
            $mediumBiogasData = $mediumBiogasData->get();
        return view('backend.common.viewListMediumBiogasAbove10KW', compact('mediumBiogasData','states','filters'));
    }
    public function viewPopupMediumBiogasAbove10List(Request $request){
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
          $category=$value['category'];
          switch($category){
            case 'A': $category='General/SC/ST/Others';  break;
            case 'B': $category='Private'; break;
            case 'C': $category='Government'; break;
            case 'D': $category='Public Organization'; break;
            case 'Others': $category='Others'; break;
        }
        $cattles = json_decode($value['cattles']);
        $other_sources = json_decode($value['other_sources']);
    

        $html.="<table class='table' style='background-color:#f1f1f1;'><tbody>";
        $html.="<tr><td>Application Id: <b>".$value['application_id']."</b></td><td>Status:  ".$status."</td></tr>";
        $html.="<tr><td colspan='2'>SNA Remarks: ".$value['sna_remarks']."</td></tr>";
        $html.="<tr><td colspan='2'>Forword to mnre Remarks: ".$value['mnre_remarks_by_sna']."</td></tr>";
        $html.="<tr><td>Beneficiary name</td><td>".$value['beneficiary_name']."</td></tr>";
        $html.="<tr><td>Beneficiary Address</td><td>".$value['beneficiary_address']."</td></tr>";
        $html.="<tr><td>State</td><td>".$value['state_name']."</td></tr>";
        $html.="<tr><td>District</td><td>".$value['district_name']."</td></tr>";
        $html.="<tr><td>Sub District</td><td>".$value['sub_district_name']."</td></tr>";
        $html.="<tr><td>GPS of Plant site</td><td>".$value['gps']."</td></tr>";
      
        $html.="<tr><td>Contact Number of Plant site</td><td>".$value['contact_number']."</td></tr>";
        $html.="<tr><td>Name of address of the State Agency/BDTC who propose to undertake the work</td><td>".$value['state_agency_name']."</td></tr>";
        $html.="<tr><td>Category</td><td>".$category."</td></tr>";
        $html.="<tr><td>Proposed use of generated power with detailed configuration</td><td>".$value['generated_power']."</td></tr>";
        $html.="<tr><td>Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)</td><td>".$value['required_biogas']."</td></tr>";
        $html.="<tr><td>Proposed size of Biogas plant (m3)</td><td>".$value['plant_size']."</td></tr>";
        $html.="<tr><td>Available population of cattle</td><td>".' Number of Adults '.$cattles->adults.', Number of cattles smaller than 5 yrs '.$cattles->small.', Total number of dung in kg '.$cattles->dug_in_kg."</td></tr>";
        $html.="<tr><td>Any other source of waste like goats, pigs, poultry dairy effluent , food & kitchen , Agro/ Food processing waste etc</td><td>".$value['other_sources']."</td></tr>";
        $html.="<tr><td>Contact Number of Plant site</td><td>".$value['contact_number']."</td></tr>";
        
        $html.="<tr><td>Agricultural waste (in kg)</td><td>".$value['agricultural_waste']."</td></tr>";
        $html.="<tr><td>Upload file consisting of details of each raw material</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['raw_material_file']."''>View</a></td></tr>";
        $html.="<tr><td>Number of latrine attached</td><td>".$value['latrine_attached_no']."</td></tr>";
        $html.="<tr><td>Number of users</td><td>".$value['users_no']."</td></tr>";
        $html.="<tr><td>Availability of land for proposed biogas plant and housing generator</td><td>".$value['land_for_plant']."</td></tr>";

         $html.="<tr><td>Upload Procurement and commissioning details</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['commissioning_procurement_detail']."'>View</a></td></tr>";
        $html.="<tr><td>Estimated quantum of power to be generated through biogas plant, keeping in view the minimum 10 hours daily operation of the proposed power plant entirely based on Biogas generation</td><td>".$value['quantum_power']."</td></tr>";
         $html.="<tr><td>Proposed electrical load distribution with biogas power plant</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['power_documents']."'>View</a></td></tr>";
        $html.="<tr><td>Types of engine proposed for power generation</td><td>".$value['engine_type']."</td></tr>";
        $html.="<tr><td>Capacity of engine/dual fuel (used with bio fuel only)/Biogas micro turbines etc. (in kVA)</td><td>".$value['engine_capacity']."</td></tr>";
         $html.="<tr><td>Upload cost of 100% biogas engine or dual fuel engine, coupled with Genset, associated Central panel and power room etc and cost of internal transmission system used for electrification.</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['biogas_engine_file']."'>View</a></td></tr>";
        $html.="<tr><td>Cost of proposed biogas plant (in Rs)</td><td>".$value['plant_cost']."</td></tr>";
        $html.="<tr><td>Manure Management and Handling system including safe and neat disposal for sale of Bio-manure</td><td>".$value['manure_management']."</td></tr>";
        $html.="<tr><td>Approximate cost of electricity may be generated through Biogas (kWh/ day)</td><td>".$value['electricity_cost']."</td></tr>";
         $html.="<tr><td>Upload details of own funds, bank loan, central finance assistance and total cost.</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['project_funding']."'>View</a></td></tr>";
        $html.="<tr><td>Source of funds for meeting operation and maintenance cost of system</td><td>".$value['maintenance_funds']."</td></tr>";
         $html.="<tr><td>An undertaking to this effect from agency for procurement installation, operation and maintenance of the system on regular basis.</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['undertaking_nodal_ajency']."'>View</a></td></tr>";
        $html.="<tr><td>Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal</td><td>".$value['mechanism_to_transfer']."</td></tr>";
        $html.="<tr><td>Any other information regarding the project</td><td>".$value['project_information']."</td></tr>";
        $html.="<tr><td>Upload Undertaking on Non- Judical Stamp/e -Stamp paper</td><td><a
                                    href='preview-docs-beneficiary/BiogasAbove10KW/".$value['undertaking']."'>View</a></td></tr>";
        $html.="</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
    }
  echo $html;
  die; 
    }
    public function previewDocsBeneficiary($folder, $file, $maintenanceRegistryCode = NULL)
    {
        $filePath = 'systems/'.$folder.'/'.$file;
        // $filePath = empty($maintenanceRegistryCode) ? $filePath.'/'.$file : $filePath.'/'.$maintenanceRegistryCode.'/'.$file;
        return view('auth.preview', compact('filePath'));
    }
    public function feedback(Request $request){
        $from_date = NULL; $to_date = NULL;$filters=[];
        if($request->isMethod('post')){
            if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }
        $query = Feedback::select('feedback.*');
        if($from_date != '')
            { 
                $from_date =  date('Y-m-d',strtotime($from_date));
                $from_date=$from_date.' 00:00';
        }
        if($to_date != '')
            { 
             $to_date =  date('Y-m-d',strtotime($to_date));
             $to_date=$to_date.' 23:59';
             $query->whereBetween('created_date',[$from_date,$to_date]);
        }
       $query->orderBy("created_date",'DESC');
      $feedbacks=$query->get();
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type'=>'1','description'=>'User Viewed Feedvack List','user_type'=>'1');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/
        return view('backend.mnre.feedback', compact('feedbacks','filters')); 
    }
    
public function mediumUpto10KWBiogasStatusApplication(Request $request,$type){
        if($type=='rejected')
        {
          $status=3;  
        }

       $state = NULL;  $customer_type = NULL; $filters=[];
       
        if($request->isMethod('post')){
            if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
            $filters = $request->filter;
        }

       
        $query = mediumBiogasPlantBelow10KW::select('medium_plant_upto10.*','states.name as state_name')
                    ->join('states','states.code','medium_plant_upto10.state_id');
        switch($status){
            case '1': $query->where('medium_plant_upto10.status', 1); break;
            case '2': $query->where('medium_plant_upto10.status', 2); break;
            case '3': $query->where('medium_plant_upto10.status', 3); break;
            case '4': $query->where('medium_plant_upto10.status', 4); break;
            case '0': $query->where('medium_plant_upto10.status', 0); break;
        }
            $query->where('medium_plant_upto10.final_submission', '1');

        if($state != '')
            { 
            $query->where('medium_plant_upto10.state_id',$state);
        }
        
         $query->orderby('medium_plant_upto10.updated_date', 'DESC');
         $mediumBiogasData=$query->get();  
         $states = State::orderBy('name')->get();

        return view('backend.common.mediumBelowBiogasApplicationStatusList', compact('mediumBiogasData','states','filters'));
}
public function mediumAbove10KWBiogasStatusApplication(Request $request,$type){
        if($type=='rejected')
        {
          $status=3;  
        }

       $state = NULL;  $customer_type = NULL; $filters=[];
       
        if($request->isMethod('post')){
            if(!empty($request->filter['state']) && $request->filter['state'] != 'All') $state = $request->filter['state'];
            $filters = $request->filter;
        }
        $query = mediumBiogasPlantAbove10KW::select('medium_plant_above10.*','states.name as state_name')
                    ->join('states','states.code','medium_plant_above10.state_id');
        switch($status){
            case '1': $query->where('medium_plant_above10.status', 1); break;
            case '2': $query->where('medium_plant_above10.status', 2); break;
            case '3': $query->where('medium_plant_above10.status', 3); break;
            case '4': $query->where('medium_plant_above10.status', 4); break;
            case '0': $query->where('medium_plant_above10.status', 0); break;
        }
            $query->where('medium_plant_above10.final_submission', '1');

        if($state != '')
            { 
            $query->where('medium_plant_above10.state_id', $state);
        }
        
         $query->orderby('medium_plant_above10.updated_at', 'DESC');
         $mediumBiogasData=$query->get();  
        $states = State::orderBy('name')->get();

        return view('backend.common.mediumAboveBiogasApplicationStatusList', compact('mediumBiogasData','states','filters'));
}
function changeStatus(Request $request) {
    $id = $request->id;
    $status = $request->status;
    if ($status == 0) {
        $status = '1';
    } elseif ($status == 1) {
        $status = '0';
    }
    $test = $id . ',' . $status;
    $installer = StateImplementingAgencyUser::where('id', $request->id)->update(['status' => $status]);
    $text = '<a class="label label-primary" href="javascript:void(0)" data-text="remove this SNA from blacklist" onclick="changeStatus(' . $test . ')">';


    if ($status == 0) {
        $text .= '<span style="color:red"> Deactive</span></a>';

         //Audit Start
    $auditData = array('action_type'=>'3','description'=>'Deactive SNA Id '.$id,'user_type'=>'1');
    $this->auditTrail($auditData);
    //Audit End
    } else {
        $text .= '<span style="color:green"> Active</span></a>';
          //Audit Start
    $auditData = array('action_type'=>'3','description'=>'Active SNA Id '.$id,'user_type'=>'1');
    $this->auditTrail($auditData);
     //Audit End
    }
    echo $text; 
    die;
}
public function notificationList(Request $request){
        $user_id=Auth::user()->id;
        $notifications=Notification::notificationList();
        //Audit Start
    $auditData = array('action_type'=>'1','description'=>'View Notification List','user_type'=>'1');
    $this->auditTrail($auditData);
     //Audit End
         return view('backend.common.notification-list', compact('notifications'));
}
public function reportList(Request $request){
   
    $from_date = '2016-01-01'; $to_date = date('Y-m-d');$filters=[];
     $states = State::orderBy('name')->get();
        if($request->isMethod('post')){
            if(!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if(!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }

        if($from_date != '')
            { 
                $from_date =  date('Y-m-d',strtotime($from_date));
                $from_date=$from_date.' 00:00';
        }
        if($to_date != '')
            { 
             $to_date =  date('Y-m-d',strtotime($to_date));
             $to_date=$to_date.' 23:59';
            
        }
        $dashboard = new Dashboard();
        $data = $dashboard->getMNREDashboardData($from_date,$to_date);
        $auditData = array('action_type'=>'1','description'=>'User viewed MNRE Dashboard','user_type'=>'1');
        $this->auditTrail($auditData);
        return view('backend.mnre.dashboard_report', compact('data','filters','states'));
}

}