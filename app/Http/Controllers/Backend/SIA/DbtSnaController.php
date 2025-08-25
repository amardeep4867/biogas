<?php

namespace App\Http\Controllers\Backend\SIA;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\District;
use App\Traits\General;
use App\Models\AuditTrail;
use App\Models\Dbt;
use App\Models\ManageTarget;
use App\Utils\Dictionary;
use App\Utils\Dashboard;
use App\Utils\FormValidator;
use DB, URL, Auth, Hash, Storage, Validator, Config;
use PDF;

class DbtSnaController extends Controller
{
     use General;
    public function index(Request $request)
    {
        $financial_year = NULL;$month = NULL;$state_code = NULL;$district_code = NULL;$filters=[];
        $districts=[];
        if($request->isMethod('post')){
            $filters = $request->filter;
            if(!empty($request->filter['financial_year'])) $financial_year = $request->filter['financial_year'];
            if(!empty($request->filter['month'])) $month = $request->filter['month'];
            if(!empty($request->filter['state_code'])) $state_code = $request->filter['state_code'];
            if(!empty($request->filter['district_code'])) $district_code = $request->filter['district_code'];
            $districts = District::select('code','name')->where('state_code',$state_code)->orderby('name')->get();
        }
        $siaState=$this->getSiaState();
         $sna_id=Auth::user()->id;
        $states = State::whereIn('code',$siaState)->orderby('name')->get();
        $query=Dbt::select('id','month','financial_year','state_name','district_name','year','is_submitted');
        if($financial_year !== null){
            $query->where('financial_year', $financial_year);
        }
        if($month !== null){
            $query->where('month', $month);
        }
        if($state_code !== null){
            $query->where('state_code', $state_code);
        }

        if($district_code !== null){
            $query->where('district_code', $district_code);
        }
        $query->where('user_type','sna')->where('user_id',$sna_id);
        $dbts=$query->get();
        return view('backend.state-implementing-agency.dbt', compact('dbts','filters','states','districts'));
    }
    public function create(Request $request)
    {
        $siaState=$this->getSiaState();
        $states = State::orderby('name')->whereIn('code',$siaState)->get();
        /*************************Audit Trail Start**********************************/
         // $auditData = array('action_type'=>'2','description'=>'Manage Target: open create page','user_type'=>'1');
         // $this->auditTrail($auditData);
        $editable='';
        /*************************Audit Trail End**********************************/
        return view('backend.state-implementing-agency.createDBT', compact('states','editable'));
    }
    public function store(Request $request)
    {  
        $sna_id=Auth::user()->id;
        if($request->isMethod('post')){
            $this->validate($request, [
              'state_name' => 'required',
              'district_name' => 'required',
              'financial_year' => 'required',
              'month' => 'required|between:1,12',
              'beneficiaries_total_x' => 'required|integer',
              'beneficiaries_state_additional_y' => 'required|integer',
              'beneficiaries_total' => 'required|integer',
              'beneficiaries_digitised' => 'required|integer',
              'beneficiaries_aadhaar_authenticated' => 'required|integer',
              'beneficiaries_mobile_seeded' => 'required|integer',
              'expenditure_inkind_centre' => 'required|numeric',
              'expenditure_inkind_state' => 'required|numeric',
              'expenditure_inkind_additional_state_x' => 'required|numeric',
              'expenditure_inkind_state_y' => 'required|numeric',
              'expenditure_inkind_total' => 'required|numeric',
              'expenditure_inkind_authenticated_centre' => 'required|numeric',
              'expenditure_inkind_authenticated_state' => 'required|numeric',
              'expenditure_inkind_authenticated_additional_state_x' => 'required',
              'expenditure_inkind_authenticated_state_y' => 'required|numeric',
              'expenditure_inkind_authenticated' => 'required|regex:/^\d*(\.\d{1,2})?$/',
              'transaction_inkind_authenticated' => 'required|integer',
              'quantity_transferred' => 'required|integer',
              'is_data_awaited' => 'required|integer',
          ],
          [
            'year.required'=>'',
        ]);
            $state_code=$request->state_code;
            $state_name=$request->state_name;
            $district_code=$request->district_code;
            $district_name=$request->district_name;  
            $financial_year=$request->financial_year;
            $month=$request->month;
            $years=explode('-',$financial_year);
            if($month>=4){       
                $year=$years[0];
            }else{
                $year=$years[1];
            }
            $date = date('Y-m-d H:i:s');
            if($month>=4){      
                $date=date('Y')."-0".$month."-05";
            }else{
                $date=$years[1]."-0".$month."-05";                    
            }


            $number_of_groups_shg=$request->number_of_groups_shg;
            $beneficiaries_total_x=$request->beneficiaries_total_x;
            $beneficiaries_state_additional_y=$request->beneficiaries_state_additional_y;
            $beneficiaries_total=$request->beneficiaries_total;
            $beneficiaries_digitised=$request->beneficiaries_digitised;
            $beneficiaries_aadhaar_authenticated=$request->beneficiaries_aadhaar_authenticated;
            $beneficiaries_mobile_seeded=$request->beneficiaries_mobile_seeded;
            $expenditure_inkind_centre=$request->expenditure_inkind_centre;
            $expenditure_inkind_state=$request->expenditure_inkind_state;
            $expenditure_inkind_additional_state_x=$request->expenditure_inkind_additional_state_x;
            $expenditure_inkind_state_y=$request->expenditure_inkind_state_y;

            $expenditure_inkind_total=$request->expenditure_inkind_total;
            $expenditure_inkind_authenticated_centre=$request->expenditure_inkind_authenticated_centre;
            $expenditure_inkind_authenticated_state=$request->expenditure_inkind_authenticated_state;
            $expenditure_inkind_authenticated_additional_state_x=$request->expenditure_inkind_authenticated_additional_state_x;
            $expenditure_inkind_authenticated_state_y=$request->expenditure_inkind_authenticated_state_y;


            $expenditure_inkind_authenticated=$request->expenditure_inkind_authenticated;
            $transaction_inkind_authenticated=$request->transaction_inkind_authenticated;
            $quantity_transferred=$request->quantity_transferred;
            $is_data_awaited=$request->is_data_awaited;
            $dbt_id=$request->dbt_id;

            $checkExistingReport=Dbt::where('financial_year',$financial_year) 
            ->where('month',$month)
            ->where('id','!=',$dbt_id)
            ->where('state_code',$state_code)
            ->where('district_code',$district_code)
            ->where('user_type','sna')
            ->where('user_id',$sna_id)
            ->first();
            if($checkExistingReport){
               return redirect()->back()->with("error",'Data already submitted for this month');
           }
           if($request->dbt_id!='')
           {
               $data = Dbt::find($request->dbt_id);         
           }else{
            $data = new Dbt();
        }
        if(isset($request->submit))
        {
          $data->is_submitted='1';
          $data->submitted_date=date('y-m-d h:i');
          $message='Data submitted successfully';  
      }elseif(isset($request->draft))
      { 
          $message='Data draft successfully';  
          $data->is_submitted='0';  
      }
      $data->user_type='sna';
      $data->user_id=$sna_id;
      $data->state_code=$state_code;
      $data->state_name=$state_name;
      $data->district_code=$district_code;
      $data->district_name=$district_name;
      $data->financial_year=$financial_year;
      $data->year=$year;
      $data->month=$month;
      $data->month_year=$date;
      $data->beneficiaries_total_x=$beneficiaries_total_x;
      $data->beneficiaries_state_additional_y=$beneficiaries_state_additional_y;
      $data->beneficiaries_total=$beneficiaries_total;
      $data->beneficiaries_digitised=$beneficiaries_digitised;
      $data->beneficiaries_aadhaar_authenticated=$beneficiaries_aadhaar_authenticated;
      $data->beneficiaries_mobile_seeded=$beneficiaries_mobile_seeded;
      $data->expenditure_inkind_centre=$expenditure_inkind_centre;

      $data->expenditure_inkind_state=$expenditure_inkind_state;
      $data->expenditure_inkind_additional_state_x=$expenditure_inkind_additional_state_x;
      $data->expenditure_inkind_state_y=$expenditure_inkind_state_y;


      $data->expenditure_inkind_total=$expenditure_inkind_total;
      $data->expenditure_inkind_authenticated_centre=$expenditure_inkind_authenticated_centre;

      $data->expenditure_inkind_authenticated_state=$expenditure_inkind_authenticated_state;

      $data->expenditure_inkind_authenticated_additional_state_x=$expenditure_inkind_authenticated_additional_state_x;

      $data->expenditure_inkind_authenticated_state_y=$expenditure_inkind_authenticated_state_y;

      $data->expenditure_inkind_authenticated=$expenditure_inkind_authenticated;
      $data->transaction_inkind_authenticated=$transaction_inkind_authenticated;
      $data->quantity_transferred=$quantity_transferred;
      $data->is_data_awaited=$is_data_awaited;
     $data->save();
      /////////////////Final Entry/////////////////////////////
     if(isset($request->submit))
        {
      $checkExistingReport=Dbt::finalDbtInsertRow($financial_year,$month,$state_code,$district_code,$_POST);
  }
      /*************************Audit Trail End**********************************/
      return redirect('state-implementing-agency/dbt')->with("status",$message);
  }
}
public function dbtEdit(Request $request, $id) {
    $id = base64_decode($id);
    $dbt = Dbt::where('id',$id)->first();
    $sna_id=Auth::user()->id;

    $sql = "SELECT code,name FROM districts WHERE state_code=$dbt->state_code AND code NOT IN (SELECT district_code FROM dbt WHERE user_type='sna' and user_id=$sna_id AND state_code=$dbt->state_code AND financial_year='$dbt->financial_year' AND month=$dbt->month AND id!=$id) order by name";
    $districts = DB::select($sql);
    $states = State::all();
    $editable = 'edit';
    return view('backend.state-implementing-agency.createDBT', compact('dbt', 'states', 'editable', 'districts'));
}
public function dbtView(Request $request, $id) {
    $id = base64_decode($id);
    $dbt = Dbt::where('id',$id)->first();
    return view('backend.mnre.viewDBT', compact('dbt'));
}
public function getDistrictByStateDBT(Request $request){
    $state_code=$request->get('state');
    $financial_year=$request->get('financial_year');
    $month=$request->get('month');
    $sna_id=Auth::user()->id;
   $sql = "SELECT code,name FROM districts WHERE state_code=$state_code AND code NOT IN (SELECT district_code FROM dbt WHERE user_type='sna' and user_id=$sna_id AND state_code=$state_code AND financial_year='$financial_year' AND month=$month) order by name";
    $districts = DB::select($sql);
    return response()->json(['status' => 'success', 'data' =>$districts], 200);
}
}
