<?php

namespace App\Http\Controllers\Backend\SIA;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\Program;
use App\Traits\General;
use App\Models\Consumer;
use App\Models\District;
use App\Models\Inspector;
use App\Models\Installer;
use App\Models\SubDistrict;
use App\Models\Installation;
use App\Models\AuditTrail;
use App\Models\InstallationReviewLog;
use App\Models\BiogasModel;
use App\Models\InstallationCapacity;
use App\Models\LocalbodyUser;
use App\Models\Beneficiary;
use App\Models\Inspection;
use App\Models\Notification;
use App\Models\StateImplementingAgencyUser;
use App\Models\MaintenanceRegistry;
use App\Models\SiaInspectorAssociation;
use App\Models\SiaInstallerAssociation;
use App\Http\Controllers\Controller;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\FormValidator;
use App\Utils\EmailSmsNotifications;
use App\Models\ConsumerLog;
use App\Models\mediumBiogasPlantBelow10KW;
use App\Models\mediumBiogasPlantAbove10KW;
use App\Models\MediumPlantBelowLog;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Models\PasswordHistoryLog;
use App\Models\BankDetail;
use App\Models\SiaStateMapping;
use App\Models\InstallerStateMapping;
use App\Models\InspectorStateMapping;
use DB, URL, Auth, Hash, Storage, Validator, Config, Gate, PDF, File;
use Session;

class MainController extends Controller
{

    use General;

    public function __construct()
    {
        $this->emailSmsNotifications = new EmailSmsNotifications();
    }

    public function index(Request $request)
    {
        $from_date = '2016-01-01 00:00';
        $to_date = date('Y-m-d h:i');
        $filters = [];
        if ($request->isMethod('post')) {
            if (!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if (!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }

        if ($from_date != '') {
            $from_date =  date('Y-m-d', strtotime($from_date));
            $from_date = $from_date . ' 00:00';
        }
        if ($to_date != '') {
            $to_date =  date('Y-m-d', strtotime($to_date));
            $to_date = $to_date . ' 23:59';
        }
        $dashboard = new Dashboard();
        $data = $dashboard->getSIADashboardData($from_date, $to_date);
        /*************************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User viewed Dashboard  ', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start********************************* */
        return view('backend.state-implementing-agency.dashboard', compact('data'));
    }

    public function installerList(Request $request)
    {

        $name = NULL;
        $installer_id = NULL;
        $phone = NULL;
        $status = NULL;
        $filters = [];
        if ($request->isMethod('post')) {

            if (!empty($request->filter['name']))
                $name = $request->filter['name'];
            if (!empty($request->filter['installer_id']))
                $installer_id = $request->filter['installer_id'];
            if (!empty($request->filter['phone']))
                $phone = $request->filter['phone'];
            if (!empty($request->filter['status']))
                $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $installers = Installer::getAll($name, $installer_id, $phone, $status);

        /*************************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User viewed Installer', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start********************************* */
        $states = State::orderBy('name')->get();
        return view('backend.common.installerList', compact('installers', 'states', 'filters'));
    }

    public function createInstaller(Request $request)
    {
        if ($request->isMethod('get')) {
            $siaState = $this->getSiaState();
            $states = State::orderBy('name')->get();
            $programs = Program::all();
            $districts = [];
            /*************************Audit Trail Start********************************* */
            $auditData = array('action_type' => '1', 'description' => 'User Viewed  Create Installer ', 'user_type' => '2');
            $this->auditTrail($auditData);
            /*************************Audit Trail End********************************* */
            return view('backend.state-implementing-agency.createInstaller', compact('states', 'programs', 'siaState', 'districts'));
        }
        if ($request->isMethod('post')) {

             $encryptedPan = $request->pan;
            // dd($encryptedAccount);

            $pan = $this->decrypt($encryptedPan);

             $encryptedAccount = $request->bank_account_no;
            // dd($encryptedAccount);

            $bank_account_no = $this->decrypt($encryptedAccount);

            // dd($bank_account_no);

            if (!$pan) {
                return redirect()->back()->withErrors(['pan' => 'Invalid or tampered account number.']);
            }

            // Now run validation (note: pass decrypted value manually)
            $request->merge(['pan' => $pan]);

            if (!$bank_account_no) {
                return redirect()->back()->withErrors(['bank_account_no' => 'Invalid or tampered account number.']);
            }

            // Now run validation (note: pass decrypted value manually)
            $request->merge(['bank_account_no' => $bank_account_no]);


            if (!$request->has('id')) {
                $validatedData = $request->validate([
                    'name' => 'required|regex:/^[a-zA-Z ]+$/u',
                    'category' => 'required',
                    'phone' => 'required|numeric|digits:10',
                    // 'email' => 'required|email|regex:/^[a-zA-Z.-]+@\w+([\.-]?\w+)*(\.\w{2,4})+$/',
                    'email' => 'required|email|regex:/^^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    'pan' => 'required',
                    'gst' => 'required',
                    'address' => 'required',
                    'state_id' => 'required|array|min:1',
                    'pincode' => 'required|regex:/\b\d{6}\b/',
                    'contact_person' => 'required',
                    'bdtc_biogas_training_certificate_no' => 'required',
                    'installation_experiance' => 'required',
                    'total_biogas_plant_installed' => 'required',
                    'installer_bear_smart_phone' => 'required',
                    'installer_registered_sandes_app' => 'required',
                    'bdtc_biogas_training_certificate' => 'required|mimes:pdf|max:1048',
                    'incorporation_certificate' => 'required|mimes:pdf|max:1048',
                    'experience_certificate' => 'required|mimes:pdf|max:1048',
                    //  'picture' => 'required|image|max:1048',
                ]);
            } else {
                $validatedData = $request->validate([
                    'name' => 'required|regex:/^[a-zA-Z ]+$/u',
                    'phone' => 'required|numeric|digits:10',
                    // 'email' => 'required|email|regex:/^[a-zA-Z.-]+@\w+([\.-]?\w+)*(\.\w{2,4})+$/',
                    'email' => 'required|email|regex:/^^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    'address' => 'required',
                    'state_id' => 'required|array|min:1',
                    'pincode' => 'required|regex:/\b\d{6}\b/',
                    'bdtc_biogas_training_certificate' => 'mimes:pdf|max:1048',
                    'incorporation_certificate' => 'mimes:pdf|max:1048',
                    'experience_certificate' => 'mimes:pdf|max:1048',
                ]);
            }

            $check1 = Installer::where('email', $request->email)->where('id', '!=', $request->id)->first();
            if ($check1)
                return redirect()->back()->withInput()->with("error", "Email already Exist");

            if (!$request->has('id')) {
                $data = new Installer();
                $uniqueId = $this->generateIdForStakeholders('INT', $request->state_id);
                $data->installer_id = $uniqueId;
                $data->date_of_reg = date('Y-m-d');
                $data->password = Hash::make('123456');
                $data->sna_id = Auth::user()->id;
                ///Audit Trail
                $auditData = array('action_type' => '2', 'description' => ' Created new Installer ', 'user_type' => '2');
                $this->auditTrail($auditData);
                ///Audit Trail End
            } else {
                $data = Installer::find($request->id);
                $uniqueId = $data->installer_id;
                ///Audit Trail
                $auditData = array('action_type' => '3', 'description' => ' Updated Installer,Installer id: ' . $request->id, 'user_type' => '2');
                $this->auditTrail($auditData);
                ///Audit Trail End
            }
            $data->name = $request->name;
            $data->category = $request->category;
            $data->email = $request->email;
            $data->phone = $request->phone;
            $data->address = $request->address;
            $data->pan = $request->pan;
            $data->gst = $request->gst;
            $data->pincode = $request->pincode;
            $data->contact_person = $request->contact_person;
            $data->bdtc_biogas_training_certificate_no = $request->bdtc_biogas_training_certificate_no;
            $data->installation_experiance = $request->installation_experiance;
            $data->total_biogas_plant_installed = $request->total_biogas_plant_installed;
            $data->installer_bear_smart_phone = $request->installer_bear_smart_phone;
            $data->installer_registered_sandes_app = $request->installer_registered_sandes_app;
            $data->alternative_mobile_no = $request->alternative_mobile_no;
            $data->company_reg_no = $request->company_reg_no;

            if ($request->hasFile('bdtc_biogas_training_certificate')) {
                $file = $request->file('bdtc_biogas_training_certificate');

                $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                $filename = time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path() . '/images/installers/' . $uniqueId . '/certificate/';
                if (file_exists($destinationPath . $data->bdtc_biogas_training_certificate)) {
                    @unlink($destinationPath . $data->bdtc_biogas_training_certificate);
                }
                $file->move($destinationPath, $filename);
                $data->bdtc_biogas_training_certificate = $filename;
            }


            if ($request->hasFile('incorporation_certificate')) {
                $file = $request->file('incorporation_certificate');

                $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                $filename = time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path() . '/images/installers/' . $uniqueId . '/incorporation_certificate/';
                if (file_exists($destinationPath . $data->incorporation_certificate)) {
                    @unlink($destinationPath . $data->incorporation_certificate);
                }
                $file->move($destinationPath, $filename);
                $data->incorporation_certificate = $filename;
            }
            if ($request->hasFile('experience_certificate')) {
                $file = $request->file('experience_certificate');

                $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                $filename = time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path() . '/images/installers/' . $uniqueId . '/experience_certificate/';
                if (file_exists($destinationPath . $data->experience_certificate)) {
                    @unlink($destinationPath . $data->experience_certificate);
                }
                $file->move($destinationPath, $filename);
                $data->experience_certificate = $filename;
            }
            $data->save();


            if (!$request->has('id')) {
                $message = "Dear Installer";
                //$this->sendSandesOTP($message, $data->phone);
                $this->emailSmsNotifications->notifyInstallerRegistration($data->email, '123456', $uniqueId, $data->name, $data->phone);
            }

            //INSTALLER STATE MAPPING
            InstallerStateMapping::where('installer_id', $data->id)->delete();
            $stateData = $request->state_id;
            foreach ($stateData as $key => $state) {
                $installerState = new InstallerStateMapping();
                $installerState->installer_id = $data->id;
                $installerState->state_id = $stateData[$key];
                $installerState->save();
            }

            if (!$request->has('bankDetail_id')) {
                $bank = new BankDetail();
                $bank->installer_id = $data->id;
                $bank->user_type = 'installer';
            } else {
                $bank = BankDetail::find($request->bankDetail_id);
            }
            $bank->bank_user_name = $request->bank_user_name;
            $bank->bank_name = $request->bank_name;
            $bank->branch_address = $request->branch_address;
            $bank->bank_account_no = $request->bank_account_no;
            $bank->account_seeded_to_aadhar = $request->account_seeded_to_aadhar;
            $bank->ifsc_code = $request->ifsc_code;
            $bank->micr_code = $request->micr_code;
            $bank->save();

            return redirect('state-implementing-agency/installer-list')->with("status", "Installer updated successfully !");
        }
    }

    public function installerDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $installer = Installer::getById1(null, $id);
        $bankDetail = BankDetail::where('installer_id', $id)->where('user_type', 'installer')->first();
        $state_name = State::where('code', $installer->state_id)->value('name');
        $district_name = District::where('code', $installer->district_id)->value('name');
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '1', 'description' => 'User Viewed Installer Details', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
        return view('backend.mnre.createInstaller', compact('installer', 'state_name', 'district_name', 'bankDetail'));
    }

    public function installerEdit(Request $request, $id)
    {
        $id = base64_decode($id);
        $installerStates = $this->getInstallerState($id);
        $installer = Installer::getById(null, $id);
        $siaState = $this->getSiaState();
        $bankDetail = BankDetail::getById($id, 'installer');

        //if(Gate::denies('installerEdit', $installer)){ abort(403); }
        $states = State::orderBy('name')->get();
        $editable = 'edit';

        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '1', 'description' => 'User Viewed Installer Edit', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/

        return view('backend.state-implementing-agency.createInstaller', compact('installer', 'states', 'editable', 'bankDetail', 'installerStates', 'siaState'));
    }



    public function inspectorList(Request $request)
    {
        $status = NULL;
        $filters = [];
        if ($request->isMethod('post')) {
            if (!empty($request->filter['status']))
                $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $states = State::orderBy('name')->get();
        $inspectors = Inspector::getAll(Auth::user()->state_id, $status);
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '1', 'description' => 'User Viewed Inspector List', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
        return view('backend.common.inspectorList', compact('inspectors', 'states', 'filters'));
    }

    public function inspectorDetail(Request $request, $id)
    {

        $id = base64_decode($id);
        $inspector = Inspector::getById1($id);
        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '1', 'description' => 'User Viewed Inspector detail', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
        // if (Gate::denies('inspectordetail', $inspector)) {
        //     abort(403);
        // }
        $states = State::orderBy('name')->get();

        return view('backend.common.inspectorDetail', compact('inspector', 'states'));
    }

    public function createInspector(Request $request)
    {


        if ($request->isMethod('get')) {
            $states = State::orderBy('name')->get();
            $siaState = $this->getSiaState();
            $programs = Program::all();
            /*                 * ***********************Audit Trail Start********************************* */
            $auditData = array('action_type' => '1', 'description' => 'User Viewed create Inspector Form ', 'user_type' => '1');
            $this->auditTrail($auditData);
            /*                 * ***********************Audit Trail Start********************************* */
            return view('backend.state-implementing-agency.createInspector', compact('states', 'programs', 'siaState'));
        }

        if ($request->isMethod('post')) {

            if (!$request->has('id')) {
                $validatedData = $request->validate([
                    'name' => 'required',
                    'department' => 'required',
                    'designation' => 'required',
                    'phone' => 'required',
                    'state_id' => 'required|array|min:1',
                    'smart_mobile_phone' => 'required',
                    'sandes_app' => 'required',
                    // 'email' => 'required|email|regex:/^[a-zA-Z.-]+@\w+([\.-]?\w+)*(\.\w{2,4})+$/|unique:inspectors',
                    'email' => 'required|email|regex:/^^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:inspectors',
                    'biogas_training_attended' => 'required',
                    'bdtc_staff_course' => 'required',
                    'biogas_programee' => 'required',
                    'picture' => 'image'
                ]);


                $dataArray = [
                    'name' => $request->name,
                    'department' => $request->department,
                    'designation' => $request->designation,
                    'phone' => $request->phone,
                    'smart_mobile_phone' => $request->smart_mobile_phone,
                    'sandes_app' => $request->sandes_app,
                    'email' => $request->email,
                    'biogas_training_attended' => $request->biogas_training_attended,
                    'bdtc_staff_course' => $request->bdtc_staff_course,
                    'biogas_programee' => $request->biogas_programee,
                ];

                $check2 = Inspector::where('email', $request->email)->where('id', '!=', $request->id)->first();
                if ($check2)
                    return redirect()->back()->withInput()->with("error", "Email already Exist");

                $uniqueId = $this->generateIdForStakeholders('INP', $request->state_id);
                $dataArray['inspector_id'] = $uniqueId;
                $dataArray['sna_id'] = Auth::user()->id;

                if ($request->hasFile('picture')) {
                    $file = $request->file('picture');

                    $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/inspectors/' . $uniqueId . '/picture/';
                    $file->move($destinationPath, $filename);
                    $dataArray['picture'] = $filename;
                }
                //$password = $this->generateRandomString(10);              
                $dataArray['password'] = Hash::make('123456');
                $dataArray['date_of_reg'] = date('d-m-Y');
                $inspector = Inspector::create($dataArray);
                $stateData = $request->state_id;
                foreach ($stateData as $key => $state) {
                    $inspectorState = new InspectorStateMapping();
                    $inspectorState->inspector_id = $inspector->id;
                    $inspectorState->state_id = $stateData[$key];
                    $inspectorState->save();
                }
                //email & OTP
                $message = "Dear Inspector";
                //$this->sendSandesOTP($message, $dataArray['phone']);
                $this->emailSmsNotifications->notifyInpectorRegistration($dataArray['email'], '123456', $uniqueId, $dataArray['name'], $dataArray['phone']);
                //Email & OTP End
                /*************************Audit Trail Start**********************************/
                $auditData = array('action_type' => '2', 'description' => 'User Insert Inspector', 'user_type' => '2');
                $this->auditTrail($auditData);
                /*************************Audit Trail End**********************************/

                return redirect('state-implementing-agency/inspector-list')->with("status", "Inspector added successfully !");
            } else {
                $validatedData = $request->validate([
                    'name' => 'required',
                    'department' => 'required',
                    'designation' => 'required',
                    'phone' => 'required',
                    'state_id' => 'required|array|min:1',
                    'smart_mobile_phone' => 'required',
                    'sandes_app' => 'required',
                    'email' => 'required|email|regex:/^^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:inspectors',
                    'biogas_training_attended' => 'required',
                    'bdtc_staff_course' => 'required',
                    'biogas_programee' => 'required'
                ]);
                $dataArray = [
                    'name' => $request->name,
                    'department' => $request->department,
                    'designation' => $request->designation,
                    'phone' => $request->phone,
                    'state_id' => $request->state_id,
                    'smart_mobile_phone' => $request->smart_mobile_phone,
                    'sandes_app' => $request->sandes_app,
                    'email' => $request->email,
                    'biogas_training_attended' => $request->biogas_training_attended,
                    'bdtc_staff_course' => $request->bdtc_staff_course,
                    'biogas_programee' => $request->biogas_programee,
                ];

                // if($validation->fails())
                //  return redirect()->back()->withInput()->with("error","Some invalid entries!");

                $check1 = Inspector::where('email', $request->email)->where('id', '!=', $request->id)->first();
                if ($check1)
                    return redirect()->back()->withInput()->with("error", "Email already Exist");

                $inspector = Inspector::where('id', $request->id)->first();

                if ($request->hasFile('picture')) {
                    $file = $request->file('picture');

                    $contents = file_get_contents($file->getRealPath());

                    if (preg_match('/<\?php/i', $contents)) {
                        return back()->withErrors(['file' => 'The uploaded file contains PHP code and is not allowed.']);
                    }

                    $filename = time() . '.' . $file->getClientOriginalExtension();
                    $destinationPath = public_path() . '/images/inspectors/' . $inspector->inspector_id . '/picture/';
                    if (file_exists($destinationPath . $inspector->picture)) {
                        @unlink($destinationPath . $inspector->picture);
                    }
                    $file->move($destinationPath, $filename);
                    $dataArray['picture'] = $filename;
                }

                Inspector::where('id', $request->id)->update($dataArray);
                InspectorStateMapping::where('inspector_id', $request->id)->delete();
                $stateData = $request->state_id;
                foreach ($stateData as $key => $state) {
                    $installerState = new InspectorStateMapping();
                    $installerState->inspector_id = $inspector->id;
                    $installerState->state_id = $stateData[$key];
                    $installerState->save();
                }
                /*                     * ***********************Audit Trail Start********************************* */
                $auditData = array('action_type' => '3', 'description' => 'User updated Inspector Form ', 'user_type' => '2');
                $this->auditTrail($auditData);
                /*                     * ***********************Audit Trail Start********************************* */
                return redirect('state-implementing-agency/inspector-list')->with("status", "Inspector updated successfully !");
            }
        }
    }

    public function inspectorEdit(Request $request, $id)
    {
        $id = base64_decode($id);
        $inspector = Inspector::getById(null, $id);
        $siaState = $this->getSiaState();
        $inspectorStates = $this->getInspectorState($id);
        $states = State::orderBy('name')->get();

        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '3', 'description' => 'User View Inspector Edit Page', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/

        return view('backend.state-implementing-agency.createInspector', compact('inspector', 'states', 'inspectorStates', 'siaState'));
    }

    public function consumerList(Request $request)
    {

        $status = NULL;
        $priority = NULL;
        $filters = [];
        if ($request->isMethod('post')) {
            if (!empty($request->filter['status']))
                $status = $request->filter['status'];
            if (!empty($request->filter['priority']) && $request->filter['priority'] != 'All')
                $priority = $request->filter['priority'];
            $filters = $request->filter;
        }

        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '1', 'description' => 'User View Customer List', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/

        $consumers = Consumer::getAll(Auth::user()->state_id, $status, $priority);
        return view('backend.common.consumerList', compact('consumers', 'filters'));
    }

    public function consumerDetail(Request $request, $id)
    {
        $id = base64_decode($id);
        $consumer = Consumer::getById(null, null, $id);
        if (Gate::denies('siaconsumers', $consumer)) {
            abort(403);
        }

        $consumer['number_of_cattle'] = json_decode($consumer['number_of_cattle'], true);
        $editable = 'disabled';
        $installers = SiaInstallerAssociation::getAssociatedInstallers(Auth::id());


        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '1', 'description' => 'User View Customer Detail', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/


        return view('backend.common.consumerDetail', compact('consumer', 'editable', 'installers'));
    }

    public function previewDocs($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
        $filePath = 'systems/' . base64_decode($consumerId) . '/' . base64_decode($folder);
        $filePath = empty($maintenanceRegistryCode) ? $filePath . '/' . $file : $filePath . '/' . $maintenanceRegistryCode . '/' . $file;
        return view('auth.preview', compact('filePath'));
    }

    public function downloadDoc($consumerId, $folder, $file, $maintenanceRegistryCode = NULL)
    {
        $filePath = 'systems/' . base64_decode($consumerId) . '/' . base64_decode($folder);
        $filePath = empty($maintenanceRegistryCode) ? $filePath . '/' . $file : $filePath . '/' . $maintenanceRegistryCode . '/' . $file;
        return Storage::disk('filestore')->download($filePath);
    }

    public function editProfile(Request $request)
    {
        $user = Auth::user();
        $states = State::orderBy('name')->get();
        if ($request->isMethod('get')) {
            /*************************Audit Trail Start**********************************/
            $auditData = array('action_type' => '1', 'description' => 'User View profile Edit page', 'user_type' => '2');
            $this->auditTrail($auditData);
            /*************************Audit Trail Start**********************************/

            return view('backend.state-implementing-agency.editProfile', compact('user', 'states'));
        }

        $user->state_id = $request->state_id;
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->contact_person = $request->contact_person;
        $user->nodal = $request->nodal;
        $user->address = $request->address;
        $user->short_info = $request->short_info;
        $isSaved = $user->save();

        /*************************Audit Trail Start**********************************/
        $auditData = array('action_type' => '3', 'description' => 'User Uodate profile', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start**********************************/

        if ($isSaved) {
            return redirect()->back()->with("status", "Profile edited successfully !");
        }
    }

    public function changePassword(Request $request)
    {
        try {
            if ($request->isMethod('get')) {
                $submitUrl = URL::to('/state-implementing-agency/change-password');
                /*************************Audit Trail Start********************************* */
                $auditData = array('action_type' => '1', 'description' => ' SNA User View Change Password ', 'user_type' => '2');
                $this->auditTrail($auditData);
                /*************************Audit Trail End**********************************/
                return view('backend.common.changePassword', compact('submitUrl'));
            }

            // Decrypt Password
            // $random_session_id1 = Session::get('random_session_id1');
            // $random_session_id2 = Session::get('random_session_id2');
            $random_session_id1 = $request->session()->get('random_session_id1', 'default');
            $random_session_id2 = $request->session()->get('random_session_id2', 'default');
            $key = hex2bin("0123456789abcdef0123456789abcdef");
            $iv = hex2bin("abcdef9876543210abcdef9876543210");
            $current_password = openssl_decrypt($request->current_password, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
            $current_password = trim($current_password);
            $current_password =  str_replace($random_session_id1, "", $current_password);
            $current_password =  str_replace($random_session_id2, "", $current_password);

            $new_password = openssl_decrypt($request->new_password, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
            $new_password = trim($new_password);
            $new_password =  str_replace($random_session_id1, "", $new_password);
            $new_password =  str_replace($random_session_id2, "", $new_password);

            $new_password_confirmation = openssl_decrypt($request->new_password_confirmation, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
            $new_password_confirmation = trim($new_password_confirmation);
            $new_password_confirmation =  str_replace($random_session_id1, "", $new_password_confirmation);
            $new_password_confirmation =  str_replace($random_session_id2, "", $new_password_confirmation);


            if (!(Hash::check($current_password, Auth::user()->password))) {

                /*                 * ***********************Audit Trail Start********************************* */
                $auditData = array('action_type' => '1', 'description' => ' MNRE User  Match Password ', 'user_type' => '1');
                $this->auditTrail($auditData);
                /*                 * ***********************Audit Trail Start********************************* */
                // The passwords matches
                return redirect()->back()->with("error", "Your current password does not matches with the password you provided. Please try again.");
            }

            if ($new_password != $new_password_confirmation) {
                $error = 'New Password and Confirm Password not match';
                /*                 * ***********************Audit Trail Start********************************* */
                $auditData = array('action_type' => '1', 'description' => 'New Password and Confirm Password not match', 'user_type' => '1');
                $this->auditTrail($auditData);
                /*                 * ***********************Audit Trail Start********************************* */
                return redirect()->back()->with("error", $error);
            }

            if ((strpos($new_password, Auth::user()->name) !== false)) {
                return redirect()->back()->with("error", "Password not match as well as name");
            }

            $user_type = Auth::getDefaultDriver();
            $user_id = Auth::user()->id;

            $histories = PasswordHistoryLog::select('password')->where('user_id', $user_id)->where('user_type', 'sna')->get();
            foreach ($histories as $history) {
                if ((Hash::check($new_password, $history->password))) {
                    return redirect()->back()->with("error", "This password already used previously");
                }
            }



            if (!$this->passwordPolicyTest($new_password)) {
                $error = 'Failed strong password policy!';
                /*                 * ***********************Audit Trail Start********************************* */
                $auditData = array('action_type' => '1', 'description' => ' MNRE User Test password Policy  ', 'user_type' => '1');
                $this->auditTrail($auditData);
                /*                 * ***********************Audit Trail Start********************************* */
                return redirect()->back()->with("error", $error);
            }

            $user = Auth::user();
            $user->password = Hash::make($new_password);
            $user->save();
            $passwordLog = new PasswordHistoryLog();
            $passwordLog->user_type = 'sna';
            $passwordLog->user_id = Auth::user()->id;
            $passwordLog->password = Hash::make($new_password);
            $passwordLog->created_by = Auth::user()->id;
            $passwordLog->save();
            /*             * ***********************Audit Trail Start********************************* */
            $auditData = array('action_type' => '2', 'description' => ' SNA User Inserted new password  ', 'user_type' => '1');
            $this->auditTrail($auditData);
            /*             * ***********************Audit Trail Start********************************* */
            return redirect()->back()->with("status", "Password changed successfully !");
            // } catch (\Throwable $th) {
            //     return redirect()->back()->with("error","Server Error !");
            // }
        } catch (Exception $e) {
            echo 'Message: ' . $e->getMessage();
            die;
        }
    }

    //post function main where condition m entry_date ko between use kr apply kiya
    /*     * ****************************25/08/2022*********** */
    public function smallBiogasList(Request $request)
    {

        $siaState = $this->getSiaState();

        $month = NULL;
        $year = NULL;
        $status = NULL;
        $customer_type = NULL;
        $filters = [];
        $tab = $request->query('tab');

        if ($tab == 'Installation') {
            $status = 'Installation';
        }
        if ($tab == 'Inspection') {
            $status = 'Installed and Verified';
        }
        if ($tab == 'To be Verified') {
            $status = 'To be Verified';
        }
        if ($tab == 'Verified') {
            $status = 'Verified';
        }
        if ($tab == 'Subsidy Pending') {
            $status = 'Subsidy Pending';
        }
        if ($tab == 'Subsidy Disbursed') {
            $status = 'Subsidy Disbursed';
        }
        if ($tab == 'Rejected') {
            $status = 'Rejected';
        }

        if ($request->isMethod('post')) {
            if (!empty($request->filter['month'])) $month = $request->filter['month'];
            if (!empty($request->filter['year'])) $year = $request->filter['year'];
            if (!empty($request->filter['status'])) $status = $request->filter['status'];
            if (!empty($request->filter['customer_type']))
                $customer_type = $request->filter['customer_type'];
            $filters = $request->filter;
        }

        $states = State::orderBy('name')->get();
        /*         * ***********************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User Viewed consumer List  ', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*         * ***********************Audit Trail End********************************* */
        $smallBiogasData = Consumer::getSmallBiogasDataSNA($month, $year, $status, $customer_type, $siaState);
        if ($tab == 'Installation') {
            $status = 'Installed';
        }
        if ($tab == 'Inspection') {
            $status = 'Inspected';
        }
        return view('backend.common.smallBiogasList', compact('smallBiogasData', 'states', 'filters', 'status'));
    }

    public function displaysmallBiogasData(Request $request, $id)
    {

        $sna_id = Auth::user()->id;
        $id = base64_decode($id);
        $consumer = Consumer::smallgetById($id);

        $installerdetail = Installer::select('name', 'phone', 'email')->where('id', $consumer->installer_id)->first();

        $inspectordetail = Inspector::select('name', 'phone', 'email')->where('id', $consumer->inspector_id)->first();
        $inspection = Inspection::where('application_id', $id)->first();
        $inspectors = Inspector::select('inspectors.*')->join('inspector_state_mapping', 'inspector_state_mapping.inspector_id', 'inspectors.id')
            ->join('states', 'states.code', 'inspector_state_mapping.state_id')->where('states.code', $consumer->state_id)->get();
        $installers = Installer::select('installers.*')->join('installer_state_mapping', 'installer_state_mapping.installer_id', 'installers.id')
            // ->join('states', 'states.code', 'installer_state_mapping.state_id')
            ->join('state_dist_subdist_block_villages', 'state_dist_subdist_block_villages.state_code', 'installer_state_mapping.state_id')->where('state_dist_subdist_block_villages.state_code', $consumer->state_id)->groupBy('installers.id')->get();

        // return dump($installers);
        $bankDetail = BankDetail::where('beneficiary_id', $consumer->beneficiary_id)->first();

        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'View Proposal for Small Biogas Plants', 'user_type' => '1');
        $this->auditTrail($auditData);
        $consumer['number_of_cattles'] = json_decode($consumer->number_of_cattle, true);
        $SmallBiogasPlantInformation = \App\Models\SmallBiogasPlantInformation::where('application_id', $id)->first();

        $workingStatus = Config::get('constants.working_status');
        $complainReasons = Config::get('constants.complain_reasons');
        $complainType = Config::get('constants.complain_type');
        $complains = \App\Models\Complain::where('application_id', $id)->get();

        ////// audit log
        $auditData = array('action_type' => '1', 'description' => 'Proposal for Small Biogas Plants', 'user_type' => '1');
        $this->auditTrail($auditData);

        ///////////
        return view('backend.common.smallBiogasPlantDisplay', compact('consumer', 'installers', 'SmallBiogasPlantInformation', 'installerdetail', 'inspectors', 'inspectordetail', 'inspection', 'bankDetail', 'complains', 'workingStatus', 'complainReasons', 'complainType'));
    }

    public function mediumBiogasListBelow10KW()
    {

        $state_id = Auth::user()->state_id;
        if ($state_id != 100) {
            $mediumBiogasData = mediumBiogasPlantBelow10KW::where('state_id', $state_id)->get();
        } else {
            $mediumBiogasData = mediumBiogasPlantAbove10KW::get();
        }
        return view('backend.common.mediumBiogasListBelow10KW', compact('mediumBiogasData'));
    }

    public function viewAbove10KW()
    {
        $state_id = Auth::user()->state_id;
        if ($state_id != 100) {
            $mediumBiogasData = mediumBiogasPlantAbove10KW::where('state_id', $state_id)->get();
        } else {
            $mediumBiogasData = mediumBiogasPlantAbove10KW::get();
        }
        return view('backend.common.listMediumBiogasAbove10KW', compact('mediumBiogasData'));
    }

    public function displayBiogasAbove10KW(Request $request, $id)
    {
        $id = base64_decode($id);
        $consumer = mediumBiogasPlantAbove10KW::getById($id);
        $consumer_log = MediumBiogasPlantAbove10KWLog::getByIdSNALog($id);
        $consumer['cattles'] = json_decode($consumer['cattles'], true);

        // $editable = 'disabled';
        return view('backend.common.mediumBiogasAbove10KWDisplay', compact('consumer', 'consumer_log'));
    }

    public function displayBiogasBelow10KW(Request $request, $id)
    {

        $id = base64_decode($id);
        $consumer_log = MediumPlantBelowLog::getByIdSNALog($id);
        $consumer = mediumBiogasPlantBelow10KW::getById($id);
        $consumer['cattles_details'] = json_decode($consumer['cattles_details'], true);

        // $editable = 'disabled';
        return view('backend.common.mediumBiogasBelow10KWDisplay', compact('consumer', 'consumer_log'));
    }

    //sanjeev coding/////
    public function assignInstallerSmallBiogas(Request $request)
    {
        $installer_id = $request->get('installer_id');
        $user_id = Auth::user()->id;
        $id = $request->get('small_biogas_id');
        $data = Consumer::find($request->small_plant_id);
        $data->installer_id = $installer_id;
        $data->installer_assigned_date = date('Y-m-d');
        $data->status = '1';
        $data->sna_id = $user_id;
        $update = $data->save();

        $installer = Installer::getById($state = null, $installer_id);
        // ---------send sms to beneficiary--------------------------------------
        $template_id = 1107175076072481039;
        $message= "Installer $installer->name Phone No: $installer->phone has been assigned to your application $data->consumer_id of biogas plant. - MNRE-GOI";
        $resMsg = $this->sms_dlt($request->input('phone'), $message, $template_id);
        // ---------send sms to installer--------------------------------------
         $template_id = 1107175076080365262;
        $message= "You have been assigned a new application $data->consumer_id for biogas plant installation. - MNRE-GOI";
        $resMsg = $this->sms_dlt($installer->phone, $message, $template_id);

        //notification 
        $message = 'New Application No.: ' . $data->consumer_id . ' assigned';
        //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
        Notification::notifications($message, $user_id, '2', $installer_id, '4', '2');

        //email & OTP
        $message = "Dear " . $installer->name . ", you have assign new application " . $data->consumer_id . " for inspection";

        //$this->sendSandesOTP($message, $installer->phone);
        $this->emailSmsNotifications->notifyInstallerAssign($installer->name, $installer->email, $data->installer_assigned_date, $data->consumer_id);

        if (filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            return $check = $this->emailSmsNotifications->notifyInstallerAssignToBeneficiary($data->name, $data->email, $data->consumer_id, $installer, $data->installer_assigned_date);
        }
        //Email & OTP End

        // customer log
        $this->ConsumerLog('1', $request->small_plant_id, $data->beneficiary_id, $user_id, 0, 0);
        return redirect('state-implementing-agency/small-biogas-list')->with('status', 'Assign Installer Updated Successfully');
    }
    public function assignInspectorSmallBiogas(Request $request)
    {
        $inspector_id = $request->get('inspector_id');
        $user_id = Auth::user()->id;
        $id = $request->get('small_biogas_id');
        $data = Consumer::find($request->small_plant_id);
        $data->inspector_id = $inspector_id;
        $data->inspector_assign_date = date('Y-m-d');
        $data->inspector_status = '7';
        $data->sna_id = $user_id;
        $update = $data->save();

        $inspector = Inspector::getById($state = null, $inspector_id);
        // ---------send sms --------------------------------------
        $template_id = 1107175076086564708;
        $message= "You have been assigned a new application $data->consumer_id for physical verification of the installed biogas plant site. - MNRE-GOI";
        $resMsg = $this->sms_dlt($inspector->phone, $message, $template_id);

        //notification 
        $message = 'New Application No.:' . $data->consumer_id . ' assigned';
        //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
        Notification::notifications($message, $user_id, '2', $inspector_id, '5', '3');

        //Email Start
        $this->emailSmsNotifications->notifyInspectorAssign($inspector->name, $inspector->email, $data->inspector_assigned_date, $data->consumer_id);
        if (filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            $this->emailSmsNotifications->notifyInspectorAssignToBeneficiary($data->name, $data->email, $data->consumer_id, $inspector, $data->inspector_assigned_date);
        }
        //Email End
        // customer log
        $this->ConsumerLog('7', $request->small_plant_id, $data->beneficiary_id, $user_id, 0, 0);
        return redirect('state-implementing-agency/small-biogas-list')->with('status', 'Assign Inspector Updated Successfully');
    }

    public function saveRemarks(Request $request)
    {
        $user_id = Auth::user()->id;
        $id = $request->get('small_biogas_id');
        $data = Consumer::find($id);
        $data->status = $request->get('status');
        $data->mnre_remarks_by_sna = $request->get('mnre_remarks_by_sna');
        $update = $data->save();

        $data1 = new ConsumerLog();
        $data1->application_id = $id;
        $data1->user_id = $user_id;
        $data1->status = $request->input('status');
        $data1->mnre_remarks_by_sna = $request->input('mnre_remarks_by_sna');
        $data1->save();
        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'remarks Forwarded to mnre  by SNA', 'user_type' => '1');
        $this->auditTrail($auditData);
        echo $id;
        die;
    }

    public function addRemarksBelow(Request $request)
    {

        $user_id = Auth::user()->id;
        $data_log = new MediumPlantBelowLog();
        $data_log->user_id = $user_id;
        $data_log->user_state_id = $request->input('user_state_id') != NULL ? 1 : 0;
        $data_log->application_id = $request->input('medium_below_plant_id');
        $data_log->organization_name = $request->input('organization_name') != NULL ? 1 : 0;
        $data_log->state_id = $request->input('state_id') != NULL ? 1 : 0;
        $data_log->district_id = $request->input('district_id') != NULL ? 1 : 0;
        $data_log->sub_district_id = $request->input('sub_district_id') != NULL ? 1 : 0;
        $data_log->organization_address = $request->input('organization_address') != NULL ? 1 : 0;
        $data_log->project_name = $request->input('project_name') != NULL ? 1 : 0;

        $data_log->project_address = $request->input('project_address') != NULL ? 1 : 0;
        $data_log->applications_details = $request->input('applications_details') != NULL ? 1 : 0;
        $data_log->capacity = $request->input('capacity') != NULL ? 1 : 0;
        $data_log->manufacturer_name = $request->input('manufacturer_name') != NULL ? 1 : 0;
        $data_log->required_daily_power = $request->input('required_daily_power') != NULL ? 1 : 0;
        $data_log->biogas_generation = $request->input('biogas_generation') != NULL ? 1 : 0;
        $data_log->no_of_plants = $request->input('no_of_plants') != NULL ? 1 : 0;
        $data_log->cattles_details = $request->input('cattles_details') != NULL ? 1 : 0;
        $data_log->other_sources = $request->input('other_sources') != NULL ? 1 : 0;
        $data_log->actual_cost = $request->input('actual_cost') != NULL ? 1 : 0;
        $data_log->operational_hours = $request->input('operational_hours') != NULL ? 1 : 0;
        $data_log->project_cost = $request->input('project_cost') != NULL ? 1 : 0;
        $data_log->amount_of_cfa = $request->input('amount_of_cfa') != NULL ? 1 : 0;
        $data_log->status = $request->input('status');
        $data_log->sna_remarks = $request->input('comment');

        $data_log->category = $request->input('category') != NULL ? 1 : 0;
        $data_log->caste_certificate = $request->input('caste_certificate') != NULL ? 1 : 0;
        $data_log->plant_layout = $request->input('plant_layout') != NULL ? 1 : 0;
        $data_log->land_document = $request->input('land_document') != NULL ? 1 : 0;
        $data_log->bank_manadate_form = $request->input('bank_manadate_form') != NULL ? 1 : 0;
        $data_log->save();

        $id = $request->input('medium_below_plant_id');
        $data = mediumBiogasPlantBelow10KW::find($id);
        $data->status = $request->input('status');
        $data->sna_id = $user_id;
        $data->sna_remarks = $request->input('comment');
        $data->save();
        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'Remarks status by SNA For Medium', 'user_type' => '1');
        $this->auditTrail($auditData);
        ///////////
        return redirect()->back()->with('status', 'SNA Status Updated Successfully');
    }

    public function saveBelowRemarks(Request $request)
    {
        $user_id = Auth::user()->id;
        $id = $request->get('small_biogas_id');
        $data = mediumBiogasPlantBelow10KW::find($id);
        $data->status = $request->get('status');
        $data->mnre_remarks_by_sna = $request->get('mnre_remarks_by_sna');
        $update = $data->save();

        $data1 = new MediumPlantBelowLog();
        $data1->application_id = $id;
        $data1->user_id = $user_id;
        $data1->status = $request->input('status');
        $data1->mnre_remarks_by_sna = $request->input('mnre_remarks_by_sna');
        $data1->save();
        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'remarks Forwarded to mnre  by SNA', 'user_type' => '1');
        $this->auditTrail($auditData);
        echo $id;
        die;
    }

    public function addRemarksAbove(Request $request)
    {

        $user_id = Auth::user()->id;
        $data_log = new MediumBiogasPlantAbove10KWLog();
        $data_log->user_id = $user_id;
        $data_log->beneficiary_address = $request->input('beneficiary_address') != NULL ? 1 : 0;
        $data_log->user_state_id = $request->input('user_state_id') != NULL ? 1 : 0;
        $data_log->application_id = $request->input('medium_above_plant_id');
        $data_log->beneficiary_name = $request->input('beneficiary_name') != NULL ? 1 : 0;
        $data_log->state_id = $request->input('state_id') != NULL ? 1 : 0;
        $data_log->district_id = $request->input('district_id') != NULL ? 1 : 0;
        $data_log->sub_district_id = $request->input('sub_district_id') != NULL ? 1 : 0;
        $data_log->gps = $request->input('gps') != NULL ? 1 : 0;
        $data_log->contact_number = $request->input('contact_number') != NULL ? 1 : 0;

        $data_log->category = $request->input('category') != NULL ? 1 : 0;
        $data_log->generated_power = $request->input('generated_power') != NULL ? 1 : 0;
        $data_log->required_biogas = $request->input('required_biogas') != NULL ? 1 : 0;
        $data_log->plant_size = $request->input('plant_size') != NULL ? 1 : 0;
        $data_log->agricultural_waste = $request->input('agricultural_waste') != NULL ? 1 : 0;
        $data_log->raw_material_file = $request->input('raw_material_file') != NULL ? 1 : 0;
        $data_log->latrine_attached_no = $request->input('latrine_attached_no') != NULL ? 1 : 0;
        $data_log->users_no = $request->input('users_no') != NULL ? 1 : 0;
        $data_log->land_for_plant = $request->input('land_for_plant') != NULL ? 1 : 0;
        $data_log->commissioning_procurement_detail = $request->input('commissioning_procurement_detail') != NULL ? 1 : 0;
        $data_log->quantum_power = $request->input('quantum_power') != NULL ? 1 : 0;

        $data_log->power_documents = $request->input('power_documents') != NULL ? 1 : 0;
        $data_log->engine_type = $request->input('engine_type') != NULL ? 1 : 0;
        $data_log->plant_cost = $request->input('plant_cost') != NULL ? 1 : 0;
        $data_log->manure_management = $request->input('manure_management') != NULL ? 1 : 0;
        $data_log->maintenance_funds = $request->input('maintenance_funds') != NULL ? 1 : 0;
        $data_log->undertaking_nodal_ajency = $request->input('undertaking_nodal_ajency') != NULL ? 1 : 0;
        $data_log->mechanism_to_transfer = $request->input('mechanism_to_transfer') != NULL ? 1 : 0;
        $data_log->project_information = $request->input('project_information') != NULL ? 1 : 0;
        $data_log->undertaking = $request->input('undertaking') != NULL ? 1 : 0;
        $data_log->state_agency_name = $request->input('state_agency_name') != NULL ? 1 : 0;

        $data_log->cattles = $request->input('cattles') != NULL ? 1 : 0;
        $data_log->other_sources = $request->input('other_sources') != NULL ? 1 : 0;
        $data_log->biogas_engine_file = $request->input('biogas_engine_file') != NULL ? 1 : 0;
        $data_log->project_funding = $request->input('project_funding') != NULL ? 1 : 0;
        $data_log->engine_capacity = $request->input('engine_capacity') != NULL ? 1 : 0;
        $data_log->electricity_cost = $request->input('electricity_cost') != NULL ? 1 : 0;

        $data_log->category = $request->input('category') != NULL ? 1 : 0;
        $data_log->caste_certificate = $request->input('caste_certificate') != NULL ? 1 : 0;
        $data_log->plant_layout = $request->input('plant_layout') != NULL ? 1 : 0;
        $data_log->land_document = $request->input('land_document') != NULL ? 1 : 0;
        $data_log->bank_manadate_form = $request->input('bank_manadate_form') != NULL ? 1 : 0;

        $data_log->status = $request->input('status');
        $data_log->sna_remarks = $request->input('comment');
        $data_log->save();

        $id = $request->input('medium_above_plant_id');
        $data = mediumBiogasPlantAbove10KW::find($id);
        $data->sna_id = $user_id;
        $data->status = $request->input('status');
        $data->sna_remarks = $request->input('comment');
        $data->save();
        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'Remarks status by SNA For Medium', 'user_type' => '1');
        $this->auditTrail($auditData);
        ///////////
        return redirect()->back()->with('status', 'SNA Status Updated Successfully');
    }

    public function saveAboveRemarks(Request $request)
    {
        $user_id = Auth::user()->id;
        $id = $request->get('small_biogas_id');
        $data = mediumBiogasPlantAbove10KW::find($id);
        $data->status = $request->get('status');
        $data->mnre_remarks_by_sna = $request->get('mnre_remarks_by_sna');
        $update = $data->save();

        $data1 = new MediumBiogasPlantAbove10KWLog();
        $data1->application_id = $id;
        $data1->user_id = $user_id;
        $data1->status = $request->input('status');
        $data1->mnre_remarks_by_sna = $request->input('mnre_remarks_by_sna');
        $data1->save();
        ////// audit log
        $auditData = array('action_type' => '3', 'description' => 'remarks Forwarded to mnre  by SNA', 'user_type' => '1');
        $this->auditTrail($auditData);
        echo $id;
        die;
    }

    public function smallBiogasStatusApplication(Request $request, $type)
    {
        if ($type == 'rejected') {
            $status = 3;
        }

        $state = NULL;
        $customer_type = NULL;
        $filters = [];
        // $consumers = Consumer::getAll($state, $status, $priority);
        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            $filters = $request->filter;
        }

        $user_state_id = Auth::user()->state_id;
        $query = Consumer::select('consumers.*', 'states.name as state_name')
            ->join('states', 'states.code', 'consumers.state_id');
        $query->where('consumers.status', '2');
        $query->orWhere('consumers.inspector_status', '12');

        if ($user_state_id != '') {
            $query->where('consumers.state_id', $user_state_id);
        }

        $query->orderby('consumers.updated_at', 'DESC');
        $smallBiogasData = $query->get();
        $states = State::orderBy('name')->get();
        return view('backend.common.smallBiogasApplicationStatusList', compact('smallBiogasData', 'states', 'filters'));
    }

    public function mediumUpto10KWBiogasStatusApplication(Request $request, $type)
    {
        if ($type == 'rejected') {
            $status = 3;
        }

        $state = NULL;
        $customer_type = NULL;
        $filters = [];

        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            $filters = $request->filter;
        }

        $user_state_id = Auth::user()->state_id;
        $state_id = Auth::user()->state_id;
        $query = mediumBiogasPlantBelow10KW::select('medium_plant_upto10.*', 'states.name as state_name')
            ->join('states', 'states.code', 'medium_plant_upto10.state_id');
        switch ($status) {
            case '1':
                $query->where('medium_plant_upto10.status', 1);
                break;
            case '2':
                $query->where('medium_plant_upto10.status', 2);
                break;
            case '3':
                $query->where('medium_plant_upto10.status', 3);
                break;
            case '4':
                $query->where('medium_plant_upto10.status', 4);
                break;
            case '0':
                $query->where('medium_plant_upto10.status', 0);
                break;
        }
        $query->where('medium_plant_upto10.final_submission', '1');

        if ($user_state_id != '') {
            $query->where('medium_plant_upto10.state_id', $user_state_id);
        }

        $query->orderby('medium_plant_upto10.updated_date', 'DESC');
        $mediumBiogasData = $query->get();
        $states = State::orderBy('name')->get();

        return view('backend.common.mediumBelowBiogasApplicationStatusList', compact('mediumBiogasData', 'states', 'filters'));
    }

    public function mediumAbove10KWBiogasStatusApplication(Request $request, $type)
    {
        if ($type == 'rejected') {
            $status = 3;
        }

        $state = NULL;
        $customer_type = NULL;
        $filters = [];

        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            $filters = $request->filter;
        }

        $user_state_id = Auth::user()->state_id;
        $state_id = Auth::user()->state_id;
        $query = mediumBiogasPlantAbove10KW::select('medium_plant_above10.*', 'states.name as state_name')
            ->join('states', 'states.code', 'medium_plant_above10.state_id');
        switch ($status) {
            case '1':
                $query->where('medium_plant_above10.status', 1);
                break;
            case '2':
                $query->where('medium_plant_above10.status', 2);
                break;
            case '3':
                $query->where('medium_plant_above10.status', 3);
                break;
            case '4':
                $query->where('medium_plant_above10.status', 4);
                break;
            case '0':
                $query->where('medium_plant_above10.status', 0);
                break;
        }
        $query->where('medium_plant_above10.final_submission', '1');

        if ($user_state_id != '') {
            $query->where('medium_plant_above10.state_id', $user_state_id);
        }

        $query->orderby('medium_plant_above10.updated_at', 'DESC');
        $mediumBiogasData = $query->get();
        $states = State::orderBy('name')->get();

        return view('backend.common.mediumAboveBiogasApplicationStatusList', compact('mediumBiogasData', 'states', 'filters'));
    }

    public function beneficiaryList(Request $request)
    {
        $state = NULL;
        $status = NULL;
        $filters = [];
        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']))
                $state = $request->filter['state'];
            if (!empty($request->filter['status']))
                $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $beneficiaries = Beneficiary::getAll($state, $status);
        $states = State::orderBy('name')->get();
        /*         * ***********************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User Viewed beneficary List', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*         * ***********************Audit Trail Start********************************* */
        return view('backend.common.beneficiaryList', compact('beneficiaries', 'states', 'filters'));
    }

    public function viewSmallBiogasOldList(Request $request)
    {
        $state = NULL;
        $status = NULL;
        $customer_type = NULL;
        $filters = [];

        // $consumers = Consumer::getAll($state, $status, $priority);
        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            if ($request->filter['status'] != NULL)
                $status = $request->filter['status'];
            if (!empty($request->filter['customer_type']))
                $customer_type = $request->filter['customer_type'];
            $filters = $request->filter;
        }

        $states = State::orderBy('name')->get();
        /*         * ***********************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User Viewed consumer List  ', 'user_type' => '1');
        $this->auditTrail($auditData);
        /*         * ***********************Audit Trail Start********************************* */
        $smallBiogasData = Consumer::getSmallBiogasDataOld($state, $status, $customer_type);
        return view('backend.common.viewSmallBiogasList', compact('smallBiogasData', 'states', 'filters'));
    }

    public function viewPopupSmallBiogasList(Request $request)
    {
        $user_id = Auth::user()->id;
        $ids = $request->get('ids');

        $data = Consumer::getSmallBiogasDataReportPrivew($ids);

        $html = "";

        foreach ($data as $value) {
            if ($value['status'] == '1') {
                $status = '<span style="color:green">Verified</span>';
            } elseif ($value['status'] == '2') {
                $status = '<span style="color: #9b35ce;">Partial Approved</span>';
            } elseif ($value['status'] == '3') {
                $status = '<span style="color:red">Rejected</span>';
            } elseif ($value['status'] == '4') {
                $status = '<span style="color:blue">Forwarded</span>';
            } else {
                $status = '<span>Pending</span>';
            }
            $localbody_type = $value['localbody_type'] = 1 ? 'RURAL' : 'URBAN';
            $toilet_linked = $value['toilet_linked'] = 1 ? 'Yes' : 'No';
            $existing_biogas_plant = $value['existing_biogas_plant'] = 1 ? 'Yes' : 'No';
            $lpg_connection = $value['lpg_connection'] = 1 ? 'Yes' : 'No';
            $slurry_filter_unit = $value['slurry_filter_unit'] = 1 ? 'Yes' : 'No';
            $purpose_biogas = $value['purpose_biogas'] = 1 ? 'Cooking' : 'Lightening';
            $number_of_cattle = $value['number_of_cattle'] = 1 ? 'Yes' : 'No';

            $html .= "<table class='table' style='background-color:#f1f1f1;'><tbody>";
            $html .= "<tr><td>Application ID: <b>" . $value['consumer_id'] . "</b></td><td>Status:  " . $status . "</td></tr>";
            $html .= "<tr><td colspan='2'>SNA Remarks: " . $value['sna_remarks'] . "</td></tr>";
            $html .= "<tr><td colspan='2'>Forword to MNRE  Remarks: " . $value['mnre_remarks_by_sna'] . "</td></tr>";
            $html .= "<tr><td>Name</td><td>" . $value['name'] . "</td></tr>";
            $html .= "<tr><td>Contact Number</td><td>" . $value['phone'] . "</td></tr>";
            $html .= "<tr><td>Email</td><td>" . $value['email'] . "</td></tr>";
            $html .= "<tr><td colspan='2'>Address Details</td></tr>";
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
            $html .= "<tr><td>Other Details</td><td></td></tr>";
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

    public function viewSmallBiogasList(Request $request)
    {
        $state = NULL;
        $status = NULL;
        $customer_type = NULL;
        $filters = [];

        // $consumers = Consumer::getAll($state, $status, $priority);
        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            if ($request->filter['status'] != NULL)
                $status = $request->filter['status'];
            if (!empty($request->filter['customer_type']))
                $customer_type = $request->filter['customer_type'];
            $filters = $request->filter;
        }

        $states = State::orderBy('name')->get();
        /*         * ***********************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User Viewed consumer List  ', 'user_type' => '1');
        $this->auditTrail($auditData);
        /*         * ***********************Audit Trail Start********************************* */
        $smallBiogasData = Consumer::getSmallBiogasData($state, $status, $customer_type);
        //getSmallBiogasData y function model m bnaya hai 
        return view('backend.common.viewSmallBiogasList', compact('smallBiogasData', 'states', 'filters'));
    }

    public function viewMediumBiogasUpto10kwList(Request $request)
    {
        $user_state_id = Auth::user()->state_id;
        $state = NULL;
        $status = NULL;
        $filters = [];

        // $consumers = Consumer::getAll($state, $status, $priority);
        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            if ($request->filter['status'] != NULL)
                $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $states = State::orderBy('name')->get();
        /*         * ***********************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User Viewed consumer List', 'user_type' => '1');
        $this->auditTrail($auditData);
        /*         * ***********************Audit Trail Start********************************* */
        $mediumBiogasData = mediumBiogasPlantBelow10KW::select('medium_plant_upto10.*', 'states.name as state_name')
            ->leftjoin('states', 'states.code', '=', 'medium_plant_upto10.state_id');
        switch ($status) {
            case '0':
                $mediumBiogasData->where('medium_plant_upto10.status', 0);
                break;
            case '1':
                $mediumBiogasData->where('medium_plant_upto10.status', 1);
                break;
            case '2':
                $mediumBiogasData->where('medium_plant_upto10.status', 2);
                break;
            case '3':
                $mediumBiogasData->where('medium_plant_upto10.status', 3);
                break;
            case '4':
                $mediumBiogasData->where('medium_plant_upto10.status', 4);
                break;
        }
        if ($state !== null)
            $mediumBiogasData->where('medium_plant_upto10.state_id', $state);

        if ($user_state_id != '') {
            $mediumBiogasData->where('medium_plant_upto10.state_id', $user_state_id);
        }

        $mediumBiogasData->where('medium_plant_upto10.final_submission', '1');
        $mediumBiogasData->orderBy("medium_plant_upto10.id", 'DESC');
        $mediumBiogasData = $mediumBiogasData->get();
        return view('backend.common.viewMediumBiogasListBelow10KW', compact('mediumBiogasData', 'states', 'filters'));
    }

    public function viewMediumBiogasAbove10kwList(Request $request)
    {
        $user_state_id = Auth::user()->state_id;

        $state = NULL;
        $status = NULL;
        $filters = [];

        if ($request->isMethod('post')) {
            if (!empty($request->filter['state']) && $request->filter['state'] != 'All')
                $state = $request->filter['state'];
            if ($request->filter['status'] != NULL)
                $status = $request->filter['status'];
            $filters = $request->filter;
        }
        $states = State::orderBy('name')->get();
        /*         * ***********************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User Viewed consumer List', 'user_type' => '1');
        $this->auditTrail($auditData);
        /*         * ***********************Audit Trail Start********************************* */
        $mediumBiogasData = mediumBiogasPlantAbove10KW::select('medium_plant_above10.*', 'states.name as state_name')
            ->leftjoin('states', 'states.code', '=', 'medium_plant_above10.state_id');
        switch ($status) {
            case '0':
                $mediumBiogasData->where('medium_plant_above10.status', 0);
                break;
            case '1':
                $mediumBiogasData->where('medium_plant_above10.status', 1);
                break;
            case '2':
                $mediumBiogasData->where('medium_plant_above10.status', 2);
                break;
            case '3':
                $mediumBiogasData->where('medium_plant_above10.status', 3);
                break;
            case '4':
                $mediumBiogasData->where('medium_plant_above10.status', 4);
                break;
        }
        if ($state !== null)
            $mediumBiogasData->where('medium_plant_above10.state_id', $state);

        if ($user_state_id != '') {
            $mediumBiogasData->where('medium_plant_above10.state_id', $user_state_id);
        }

        $mediumBiogasData->where('medium_plant_above10.final_submission', '1');
        $mediumBiogasData->orderBy("medium_plant_above10.id", 'DESC');
        $mediumBiogasData = $mediumBiogasData->get();
        return view('backend.common.viewListMediumBiogasAbove10KW', compact('mediumBiogasData', 'states', 'filters'));
    }

    public function viewPopupMediumBiogasAbove10List(Request $request)
    {
        $user_id = Auth::user()->id;
        $ids = $request->get('ids');
        $data = mediumBiogasPlantAbove10KW::getMediumAboveReportPrivew($ids);

        $html = "";
        foreach ($data as $value) {
            if ($value['status'] == '1') {
                $status = '<span style="color:green">Verified</span>';
            } elseif ($value['status'] == '2') {
                $status = '<span style="color: #9b35ce;">Partial Approved</span>';
            } elseif ($value['status'] == '3') {
                $status = '<span style="color:red">Rejected</span>';
            } elseif ($value['status'] == '4') {
                $status = '<span style="color:blue">Forwarded</span>';
            } else {
                $status = '<span>Pending</span>';
            }
            $category = $value['category'];
            switch ($category) {
                case 'A':
                    $category = 'General/SC/ST/Others';
                    break;
                case 'B':
                    $category = 'Private';
                    break;
                case 'C':
                    $category = 'Government';
                    break;
                case 'D':
                    $category = 'Public Organization';
                    break;
                case 'Others':
                    $category = 'Others';
                    break;
            }
            $cattles = json_decode($value['cattles']);
            $other_sources = json_decode($value['other_sources']);

            $html .= "<table class='table' style='background-color:#f1f1f1;'><tbody>";
            $html .= "<tr><td>Application Id: <b>" . $value['application_id'] . "</b></td><td>Status:  " . $status . "</td></tr>";
            $html .= "<tr><td colspan='2'>SNA Remarks: " . $value['sna_remarks'] . "</td></tr>";
            $html .= "<tr><td colspan='2'>Forword to mnre Remarks: " . $value['mnre_remarks_by_sna'] . "</td></tr>";
            $html .= "<tr><td>Beneficiary name</td><td>" . $value['beneficiary_name'] . "</td></tr>";
            $html .= "<tr><td>Beneficiary Address</td><td>" . $value['beneficiary_address'] . "</td></tr>";
            $html .= "<tr><td>State</td><td>" . $value['state_name'] . "</td></tr>";
            $html .= "<tr><td>District</td><td>" . $value['district_name'] . "</td></tr>";
            $html .= "<tr><td>Sub District</td><td>" . $value['sub_district_name'] . "</td></tr>";
            $html .= "<tr><td>GPS of Plant site</td><td>" . $value['gps'] . "</td></tr>";

            $html .= "<tr><td>Contact Number of Plant site</td><td>" . $value['contact_number'] . "</td></tr>";
            $html .= "<tr><td>Name of address of the State Agency/BDTC who propose to undertake the work</td><td>" . $value['state_agency_name'] . "</td></tr>";
            $html .= "<tr><td>Category</td><td>" . $category . "</td></tr>";
            $html .= "<tr><td>Proposed use of generated power with detailed configuration</td><td>" . $value['generated_power'] . "</td></tr>";
            $html .= "<tr><td>Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)</td><td>" . $value['required_biogas'] . "</td></tr>";
            $html .= "<tr><td>Proposed size of Biogas plant (m3)</td><td>" . $value['plant_size'] . "</td></tr>";
            $html .= "<tr><td>Available population of cattle</td><td>" . ' Number of Adults ' . $cattles->adults . ', Number of cattles smaller than 5 yrs ' . $cattles->small . ', Total number of dung in kg ' . $cattles->dug_in_kg . "</td></tr>";
            $html .= "<tr><td>Any other source of waste like goats, pigs, poultry dairy effluent , food & kitchen , Agro/ Food processing waste etc</td><td>" . $value['other_sources'] . "</td></tr>";
            $html .= "<tr><td>Contact Number of Plant site</td><td>" . $value['contact_number'] . "</td></tr>";

            $html .= "<tr><td>Agricultural waste (in kg)</td><td>" . $value['agricultural_waste'] . "</td></tr>";
            $html .= "<tr><td>Upload file consisting of details of each raw material</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['raw_material_file'] . "''>View</a></td></tr>";
            $html .= "<tr><td>Number of latrine attached</td><td>" . $value['latrine_attached_no'] . "</td></tr>";
            $html .= "<tr><td>Number of users</td><td>" . $value['users_no'] . "</td></tr>";
            $html .= "<tr><td>Availability of land for proposed biogas plant and housing generator</td><td>" . $value['land_for_plant'] . "</td></tr>";

            $html .= "<tr><td>Upload Procurement and commissioning details</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['commissioning_procurement_detail'] . "'>View</a></td></tr>";
            $html .= "<tr><td>Estimated quantum of power to be generated through biogas plant, keeping in view the minimum 10 hours daily operation of the proposed power plant entirely based on Biogas generation</td><td>" . $value['quantum_power'] . "</td></tr>";
            $html .= "<tr><td>Proposed electrical load distribution with biogas power plant</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['power_documents'] . "'>View</a></td></tr>";
            $html .= "<tr><td>Types of engine proposed for power generation</td><td>" . $value['engine_type'] . "</td></tr>";
            $html .= "<tr><td>Capacity of engine/dual fuel (used with bio fuel only)/Biogas micro turbines etc. (in kVA)</td><td>" . $value['engine_capacity'] . "</td></tr>";
            $html .= "<tr><td>Upload cost of 100% biogas engine or dual fuel engine, coupled with Genset, associated Central panel and power room etc and cost of internal transmission system used for electrification.</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['biogas_engine_file'] . "'>View</a></td></tr>";
            $html .= "<tr><td>Cost of proposed biogas plant (in Rs)</td><td>" . $value['plant_cost'] . "</td></tr>";
            $html .= "<tr><td>Manure Management and Handling system including safe and neat disposal for sale of Bio-manure</td><td>" . $value['manure_management'] . "</td></tr>";
            $html .= "<tr><td>Approximate cost of electricity may be generated through Biogas (kWh/ day)</td><td>" . $value['electricity_cost'] . "</td></tr>";
            $html .= "<tr><td>Upload details of own funds, bank loan, central finance assistance and total cost.</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['project_funding'] . "'>View</a></td></tr>";
            $html .= "<tr><td>Source of funds for meeting operation and maintenance cost of system</td><td>" . $value['maintenance_funds'] . "</td></tr>";
            $html .= "<tr><td>An undertaking to this effect from agency for procurement installation, operation and maintenance of the system on regular basis.</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['undertaking_nodal_ajency'] . "'>View</a></td></tr>";
            $html .= "<tr><td>Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal</td><td>" . $value['mechanism_to_transfer'] . "</td></tr>";
            $html .= "<tr><td>Any other information regarding the project</td><td>" . $value['project_information'] . "</td></tr>";
            $html .= "<tr><td>Upload Undertaking on Non- Judical Stamp/e -Stamp paper</td><td><a
        href='preview-docs-beneficiary/BiogasAbove10KW/" . $value['undertaking'] . "'>View</a></td></tr>";
            $html .= "</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
        }
        echo $html;
        die;
    }

    public function viewPopupMediumBiogasUpto10List(Request $request)
    {
        $user_id = Auth::user()->id;
        $ids = $request->get('ids');
        $data = mediumBiogasPlantBelow10KW::getMediumBelowReportPrivew($ids);

        $html = "";
        foreach ($data as $value) {
            if ($value['status'] == '1') {
                $status = '<span style="color:green">Verified</span>';
            } elseif ($value['status'] == '2') {
                $status = '<span style="color: #9b35ce;">Partial Approved</span>';
            } elseif ($value['status'] == '3') {
                $status = '<span style="color:red">Rejected</span>';
            } elseif ($value['status'] == '4') {
                $status = '<span style="color:blue">Forwarded</span>';
            } else {
                $status = '<span>Pending</span>';
            }
            $cattles_details = json_decode($value['cattles_details']);
            $other_sources = json_decode($value['other_sources']);

            $html .= "<table class='table' style='background-color:#f1f1f1;'><tbody>";
            $html .= "<tr><td>Application Id: <b>" . $value['application_id'] . "</b></td><td>Status:  " . $status . "</td></tr>";
            $html .= "<tr><td colspan='2'>SNA Remarks: " . $value['sna_remarks'] . "</td></tr>";
            $html .= "<tr><td colspan='2'>Forword to mnre Remarks: " . $value['mnre_remarks_by_sna'] . "</td></tr>";
            $html .= "<tr><td>
        Name of state Govt. Nodal Deptt. / Nodal Agency / BDTC/ KVIC other Approved Organization</td><td>" . $value['organization_name'] . "</td></tr>";
            $html .= "<tr><td>Address of state Govt. Nodal Deptt./Nodal Agency/BDTC/ KVIC other Approved Organization</td><td>" . $value['organization_address'] . "</td></tr>";
            $html .= "<tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>" . $value['project_name'] . "</td></tr>";
            $html .= "<tr><td>State</td><td>" . $value['state_name'] . "</td></tr>";
            $html .= "<tr><td>District</td><td>" . $value['district_name'] . "</td></tr>";
            $html .= "<tr><td>Sub District</td><td>" . $value['sub_district_name'] . "</td></tr>";
            $html .= "<tr><td>Address of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>" . $value['project_address'] . "</td></tr>";
            $html .= "<tr><td>Details of site indicating location and address with expected load and use of electricity or biogas for thermal applications</td><td>" . $value['applications_details'] . "</td></tr>";
            $html .= "<tr><td>Capacity of biogas plant (cubic meter per day/per hour)</td><td>" . $value['capacity'] . "</td></tr>";
            $html .= "<tr><td>Mention details of cattles</td><td>" . ' Adult:' . $cattles_details->age . ' Age:' . $cattles_details->age . ' Weight:' . $cattles_details->weight . "</td></tr>";
            $html .= "<tr><td>Any other source of waste (goats, pigs, poultry diary effluent, food, kitchen, Agro/ Food processing waste etc.)</td><td>" . $value['other_sources'] . "</td></tr>";
            $html .= "<tr><td>Name of manufacturer/supplier and cost of 100% biogas engines, DG-Genset and associated control panel etc')</td><td>" . $value['manufacturer_name'] . "</td></tr>";
            $html .= "<tr><td>Required daily demand /power in KWh/day')</td><td>" . $value['required_daily_power'] . "</td></tr>";
            $html .= "<tr><td>Required amount of biogas generation daily( in cubic metre) including cooking/ heating/cooling etc.(Kcal requirement per day for thermal energy applications)</td><td>" . $value['biogas_generation'] . "</td></tr>";
            $html .= "<tr><td>No. of biogas plants units with capacity of each cubic metre proposed</td><td>" . $value['no_of_plants'] . "</td></tr>";

            $html .= "<tr><td>Estimated actual cost worked out by concerned user agency /manufacturer and verified by concerned SND / SNA / KVIC /BDTC etc</td><td>" . $value['operational_hours'] . "</td></tr>";
            $html .= "<tr><td>Do you already have a biogas plant installed?</td><td>" . $value['operational_hours'] . "</td></tr>";
            $html .= "<tr><td>Proposed operational hours per day entirely based on Biogas (100% biogas utilization basis)</td><td>" . $value['actual_cost'] . "</td></tr>";
            $html .= "<tr><td>Total estimated project cost (in Rs.)</td><td>" . $value['project_cost'] . "</td></tr>";
            $html .= "<tr><td>Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)</td><td>" . $value['amount_of_cfa'] . "</td></tr>";
            $html .= "<tr><td>Upload Undertaking on Non- Judical Stamp/e -Stamp paper</td><td><a
        href='preview-docs-beneficiary/BioDocument/" . $value['undertaking'] . "'>View</a></td></tr>";

            $html .= "</tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>";
        }
        echo $html;
        die;
    }

    function changeStatus(Request $request)
    {
        $id = $request->id;
        $status = $request->status;
        $type = $request->type;

        if ($status == 0) {
            $blacklist = 1;
        } elseif ($status == 1) {
            $blacklist = 0;
        }
        $test = $id . ',' . $blacklist . ',' . $type;
        if ($type == 4) {
            $update = Installer::where('id', $request->id)->update(['blacklist' => $blacklist]);
        } elseif ($type == 5) {
            $update = Inspector::where('id', $request->id)->update(['blacklist' => $blacklist]);
        }

        $text = '<a class="label label-primary" href="javascript:void(0)" onclick="changeStatus(' . $test . ')">';
        if ($blacklist == 0) {
            $text .= '<span style="color:red"> Deactive</span></a>';
        } else {
            $text .= '<span style="color:green"> Active</span></a>';
        }
        echo $text;
        die;
    }

    public function notAuthorized(Request $req)
    {
        return view('errors.not-authorize');
    }

    public function installerDistrictByList(Request $request)
    {
        $user_id = Auth::user()->id;
        $application_id = $request->get('application_id');
        $installers = Installer::get();
        $html = "";
        $html .= "<table class='table' style='background-color:#f1f1f1;'><tbody>";
        $html .= "<tr><td>Assign Installer</td><td><select class='form-control' onchange=assignInstallerBiogas(this.value," . $application_id . ",'small')>";
        $html .= "<option value=''>-- Assign Installer -- </option>";
        foreach ($installers as $installer) {
            //  $selected=$value['installer_id']==$installer->id?'selected':'';
            $selected = '';
            $html .= "<option value=" . $installer->id . " " . $selected . "> " . $installer->name . ' (' . $installer->email . ')' . "  </option>";
        }
        $html .= "</select></td></tr>";
        $html .= "</tbody></table>";
        echo $html;
        die;
    }
    public function ajaxInstallerListDistrictWise(Request $request)
    {
        $district_id = $request->get('district_id');
        $installers = Installer::select('id', 'name', 'email')->where('district_id', $district_id)->get();
        return response()->json(['status' => 'success', 'data' => $installers], 200);
    }
    public function downloadSmallBiogasApplicationPDF(Request $request, $id)
    {
        $sna_id = Auth::user()->id;
        $consumer = Consumer::smallgetById($id);
        $installerdetail = Installer::select('name', 'phone', 'email')->where('id', $consumer->installer_id)->first();
        $inspectordetail = Inspector::select('name', 'phone', 'email')->where('id', $consumer->inspector_id)->first();
        $districts = District::select('code', 'name')->where('state_code', $consumer->state_id)->get();
        $bankDetail = BankDetail::where('beneficiary_id', $consumer->beneficiary_id)->first();
        $consumer['number_of_cattles'] = json_decode($consumer->number_of_cattle, true);
        ////// audit log
        $auditData = array('action_type' => '1', 'description' => 'Proposal for Small Biogas Plants', 'user_type' => '1');
        $this->auditTrail($auditData);
        $filters = [];
        // $consumer=ManageTarget::getManageTargetData($consumer);
        view()->share(compact('consumer', 'bankDetail', 'installerdetail', 'inspectordetail'));
        $headers = header("Content-Type: application/pdf");
        if ($request->has('download')) {
            $pdf = PDF::loadView('backend.state-implementing-agency.pdf.beneficiaryDetailPDF')->setPaper('a4', 'landscape');
            //Storage::put('public/targets.pdf', $pdf->output());
            return $pdf->download('application.pdf', $headers);
        }
    }
    public function complainDetail(Request $request)
    {
        $complain_id = $request->get('complain_id');
        $complain = \App\Models\Complain::where('id', $complain_id)->first();
        $workingStatus = Config::get('constants.working_status');
        $complainReasons = Config::get('constants.complain_reasons');
        $complainType = Config::get('constants.complain_type');

        /*************************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => '  User View Complain detail', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/

        return view('backend.beneficiary.complain.complain-detail', compact('complain', 'workingStatus', 'complainReasons', 'complainType'));
    }
    public function notificationList(Request $request)
    {
        $user_id = Auth::user()->id;
        $notifications = Notification::notificationList();
        /*************************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => '  User View Notification List', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail End**********************************/
        return view('backend.common.notification-list', compact('notifications'));
    }
    public function verifyBySna(Request $request)
    {
        $user_id = Auth::user()->id;
        $id = $request->small_plant_id;
        $is_verified = $request->is_verified;
        $data = Consumer::find($id);
        $data->is_verified = $is_verified;
        if ($is_verified == 2) {
            $data->application_completed_date = date('y-m-d');
        }
        if ($request->hasFile('verification_doc')) {
            $file = $request->file('verification_doc');
            //$filename = time() . '.' . $file->getClientOriginalExtension();
            $filename = rand(1, 10);
            $dir_path = 'systems\\smallBiogas\\' . $id . '\\SNA\\Verification\\';
            $dir_path1 = 'documents\\systems\\smallBiogas\\' . $id . '\\SNA\\Verification\\';
            $path = storage_path($dir_path1 . $data->verification_doc);
            if (file_exists($path)) {
                @unlink($path);
            }
            Storage::disk('filestore')->makeDirectory($dir_path);
            $file = $this->uploadFile($request->file('verification_doc'), $dir_path);
            $data->verification_doc = $file['name'];
        }

        if ($request->rejection_reason) {
            $data->sna_return_reasons = $request->rejection_reason;
        } elseif ($request->other_reason_text) {
            $data->sna_return_reasons = $request->other_reason_text;
        }
        if ($is_verified == 4) {
            $data->inspector_status = '11';
            $data->sna_return_count = 1;
        }
        $update = $data->save();

        //notification 
        //$is_verified_action = ($is_verified == 1) ? "To be Verified" : (($is_verified == 2) ? "Verified" : ($is_verified == 3) ? "Rejected" : "Pending");

        if ($is_verified == 1) {
            $is_verified_action = "To be Verified";
            $is_verified_log = '11';
        } elseif ($is_verified == 2) {
            $is_verified_action = "Verified";
            $is_verified_log = '12';

        // ---------send sms --------------------------------------
        $template_id = 1107175076099198136;
        $message= "Your biogas plant application $data->consumer_id has been approved by implementing agency. - MNRE-GOI";
        $resMsg = $this->sms_dlt($data->phone, $message, $template_id);

        } elseif ($is_verified == 3) {
            $is_verified_action = "Rejected";
            $is_verified_log = '13';

        // ---------send sms --------------------------------------
        $template_id = 1107175076117698101;
        $message= "Your application $data->consumer_id has been rejected by the implementing agency. Kindly apply for a new application. - MNRE-GOI";
        $resMsg = $this->sms_dlt($data->phone, $message, $template_id);
            
        } elseif ($is_verified == 4) {            // newly (return to inspector) added on 28 march 2025
            $is_verified_action = "Returned to Inspector";
            $is_verified_log = '17';              // newly (return to inspector) added on 28 march 2025
        } else {
            $is_verified_action = "Pending";
            $is_verified_log = '14';
        }
        $message = 'Application No.:' . $data->consumer_id . ' ' . $is_verified_action;
        //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
        // Notification::notifications($message,$user_id,'2',$inspector_id,'5','3');
        // customer log
        $this->ConsumerLog($is_verified_log, $request->small_plant_id, $data->beneficiary_id, $user_id, 0, 0);
        $message = "SNA verification: " . $is_verified_action;
        return redirect('state-implementing-agency/small-biogas-list')->with('status', $message);
    }
    public function subsidyBySna(Request $request)
    {
        $user_id = Auth::user()->id;
        $id = $request->small_plant_id;
        $is_subsidy = $request->is_subsidy;
        $data = Consumer::find($id);
        $data->is_subsidy = $is_subsidy;
        $update = $data->save();
        //notification 
        //$is_verified_action = ($is_verified == 1) ? "To be Verified" : (($is_verified == 2) ? "Verified" : ($is_verified == 3) ? "Rejected" : "Pending");

        if ($is_subsidy == 0) {
            $is_subsidy_action = "Subsidy Pending";
            $is_subsidy_log = '15';
        } elseif ($is_subsidy == 1) {
            $is_subsidy_action = "Subsidy Disbursed";
            $is_subsidy_log = '16';

        // ---------send sms --------------------------------------
        $bankDetail = BankDetail::where('beneficiary_id',$data->beneficiary_id)->first();
        $template_id = 1107175076106231336;
        $message= "Eligible CFA for your application $data->consumer_id has been released and credited to your account $bankDetail->bank_account_no. - MNRE-GOI";
        $resMsg = $this->sms_dlt($data->phone, $message, $template_id);

        }
        $message = 'Application No.:' . $data->consumer_id . ' ' . $is_subsidy_action;
        //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
        // Notification::notifications($message,$user_id,'2',$inspector_id,'5','3');
        // customer log
        $this->ConsumerLog($is_subsidy_log, $request->small_plant_id, $data->beneficiary_id, $user_id, 0, 0);
        $message = "SNA Subsidy: " . $is_subsidy_action;
        return redirect('state-implementing-agency/small-biogas-list')->with('status', $message);
    }


    public function reportSNAList(Request $request)
    {
        $from_date = '2016-01-01 00:00';
        $to_date = date('Y-m-d h:i');
        $filters = [];
        $sia_id = Auth::user()->id;
        $states = State::rightJoin('sia_state_mapping', 'sia_state_mapping.state_id', 'states.code')->where('sia_state_mapping.sia_id', $sia_id)->orderBy('states.name')->get();
        if ($request->isMethod('post')) {
            if (!empty($request->filter['from_date']) && $request->filter['from_date'] != '') echo $from_date = date("Y-m-d", strtotime($request->filter['from_date']));
            if (!empty($request->filter['to_date']) && $request->filter['to_date'] != '') $to_date = date("Y-m-d", strtotime($request->filter['to_date']));
            $filters = $request->filter;
        }

        if ($from_date != '') {
            $from_date =  date('Y-m-d', strtotime($from_date));
            $from_date = $from_date . ' 00:00';
        }
        if ($to_date != '') {
            $to_date =  date('Y-m-d', strtotime($to_date));
            $to_date = $to_date . ' 23:59';
        }
        $dashboard = new Dashboard();
        $data = $dashboard->getSIADashboardData($from_date, $to_date);
        /*************************Audit Trail Start********************************* */
        $auditData = array('action_type' => '1', 'description' => 'User viewed Dashboard  ', 'user_type' => '2');
        $this->auditTrail($auditData);
        /*************************Audit Trail Start********************************* */
        return view('backend.state-implementing-agency.dashboard_report', compact('data', 'states'));
    }

     public function decrypt($encrypted)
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
