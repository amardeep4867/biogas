<?php

namespace App\Http\Controllers\Backend\Mnre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Traits\General;
use App\Models\AuditTrail;
use App\Models\ManageTarget;
use App\Models\ManageTargetLog;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\FormValidator;
use App\Models\StateImplementingAgencyUser;
use App\Models\Year;
use App\Utils\EmailSmsNotifications;
use DB, URL, Auth, Hash, Storage, Validator, Config;
use PDF;


class ManageTargetController extends Controller
{
     use General;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $state = NULL; $filters=[];
        if($request->isMethod('post') && $request->filter['state'] != 'All'){
            if(!empty($request->filter['state'])) $state = $request->filter['state'];
            $filters = $request->filter;
        }
       
        $states = State::All();
        $targets=ManageTarget::getManageTargetData($filters);
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'1','description'=>'Manage Target SNA LIST','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
        return view('backend.mnre.manageTargetList', compact('targets','states','filters'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    { 
        $states = State::All();
        $years = Year::All();
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'2','description'=>'Manage Target: open create page','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
        return view('backend.mnre.createManageTarget', compact('states','years'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $state_id=$request->input('state_id');
         
         $this->validate($request, [
          'state_id' => 'required',
          'state_pia' => 'required|unique:manage_target,state_pia',
          'general' => 'required|integer|min:0',
          'sc' => 'required|integer|min:0',
          'st' => 'required|integer|min:0',
          'bgp_sanitary_toilet' => 'required|integer|min:0'
       ]);
         
        
       $user_id=Auth::user()->id;
       $data = new ManageTarget();
       $data->state_id=$request->input('state_id');
       $data->year_id=$request->input('year');
       $data->state_pia=$request->input('state_pia');
       $data->consumer_interest_type=1;
       $data->general=$request->input('general');
       $data->sc=$request->input('sc');
       $data->st=$request->input('st');
       $data->total=$request->input('general')+$request->input('sc')+$request->input('st');
       $data->bgp_sanitary_toilet=$request->input('bgp_sanitary_toilet');
       $data->mnre_user_id=$user_id;
       $data->save();
        /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'3','description'=>'Manage Target Inserted','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
      return redirect()->back()->with("status","Manage Target added successfully !");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $target = ManageTarget::find($id);
        $sna_name = StateImplementingAgencyUser::where('id',$target->state_pia)->value('name');
        $states = State::All();
        $years = Year::where('id',$target->year_id)->value('financial_year');
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'7','description'=>'Manage Target Open edit page','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail Start**********************************/
        return view('backend.mnre.editManageTarget', compact('states','target','sna_name','years'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        $state_id=$request->input('state_id');
       $this->validate($request, [
          //'state_id' => 'required',
          //'state_pia' => 'required|unique:manage_target,state_pia,'.$id,
          'general' => 'required|integer|min:0',
          'sc' => 'required|integer|min:0',
          'st' => 'required|integer|min:0',
          'bgp_sanitary_toilet' => 'required|integer|min:0'
       ]);
       
       $user_id=Auth::user()->id;
       $data = ManageTarget::find($id);
       //$data->state_id=$request->input('state_id');
       //$data->state_pia=$request->input('state_pia');
       $data->general=$request->input('general');
       $data->sc=$request->input('sc');
       $data->st=$request->input('st');
       $data->total=$request->input('general')+$request->input('sc')+$request->input('st');
       $data->bgp_sanitary_toilet=$request->input('bgp_sanitary_toilet');
       $data->mnre_user_id=$user_id;
       $data->save();
        /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'3','description'=>'Manage Target updated','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
         return redirect()->back()->with("status","Manage Target updated successfully !");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id=$request->get('id');
        $delete=ManageTarget::where('id',$id)->delete();
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'4','description'=>'Manage Target Deleted','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
        echo $delete;
        die;
    }
    public function getSNA(Request $request){
        $state_id=$request->get('state_id');
        $sna=StateImplementingAgencyUser::select('state_implementing_agency_users.id','state_implementing_agency_users.name')->join('sia_state_mapping','sia_state_mapping.sia_id','state_implementing_agency_users.id')->where('sia_state_mapping.state_id',$state_id)->get(); 
         return response()->json(['status' => 'success', 'data' =>$sna], 200);
        
    }
    public function downloadPDF(Request $request)
    {
         /*************************Audit Trail Start**********************************/
         $auditData = array('action_type'=>'6','description'=>'Manage Target PDF Downloaded','user_type'=>'1');
         $this->auditTrail($auditData);
         /*************************Audit Trail End**********************************/
       $filters=[];
        $targets=ManageTarget::getManageTargetData($filters);
        view()->share('targets',$targets);
        $headers = header("Content-Type: application/pdf");
        if($request->has('download')){
            $pdf = PDF::loadView('backend.mnre.manageTargetPDF')->setPaper('a4', 'landscape');
           Storage::put('public/invoice1.pdf', $pdf->output());
            return $pdf->download('targets.pdf',$headers);
        }
    }
}
