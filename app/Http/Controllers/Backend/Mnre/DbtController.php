<?php

namespace App\Http\Controllers\Backend\Mnre;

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

class DbtController extends Controller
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
        
        $states = State::orderby('name')->get();
        $query=Dbt::select('id','month','financial_year','state_name','district_name','year','is_submitted');
        $query->where('user_type','final');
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
        $dbts=$query->get();
        return view('backend.mnre.dbt', compact('dbts','filters','states','districts'));
    }
    public function dbtMnreList(Request $request)
    {
          $mnre_id=Auth::user()->id;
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
        
        $states = State::orderby('name')->get();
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
         $query->where('user_type','mnre')->where('user_id',$mnre_id);
        $dbts=$query->get();
        return view('backend.mnre.dbtMnreList', compact('dbts','filters','states','districts'));
    }
    
    public function create(Request $request)
    {
        $states = State::orderby('name')->get();
        /*************************Audit Trail Start**********************************/
         // $auditData = array('action_type'=>'2','description'=>'Manage Target: open create page','user_type'=>'1');
         // $this->auditTrail($auditData);
        $editable='';
        /*************************Audit Trail End**********************************/
        return view('backend.mnre.createDBT', compact('states','editable'));
    }
    public function store(Request $request)
    {  
         $mnre_id=Auth::user()->id;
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
              'expenditure_inkind_authenticated_additional_state_x' => 'required|numeric',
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
            ->where('user_type','mnre')
            ->where('user_id',$mnre_id)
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
      $data->user_type='mnre';
      $data->user_id=$mnre_id;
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
      return redirect('mnre/dbtMnreList')->with("status",$message);
  }
}
public function dbtEdit(Request $request, $id) {
    $id = base64_decode($id);
    $mnre_id=Auth::user()->id;
    $dbt = Dbt::where('id',$id)->first();
    $sql = "SELECT code,name FROM districts WHERE state_code=$dbt->state_code AND code NOT IN (SELECT district_code FROM dbt WHERE user_type='mnre' and user_id=$mnre_id      AND state_code=$dbt->state_code AND financial_year='$dbt->financial_year' AND month=$dbt->month AND id!=$id) order by name";
    $districts = DB::select($sql);
    $states = State::orderby('name')->get();
    $editable = 'edit';
    return view('backend.mnre.createDBT', compact('dbt', 'states', 'editable', 'districts'));
}
public function dbtView(Request $request, $id) {
    $id = base64_decode($id);
    $dbt = Dbt::where('id',$id)->first();
    return view('backend.mnre.viewDBT', compact('dbt'));
}
public function sendDBT(Request $request) {
    if($request->isMethod('post')){
        $financial_year=$request->filter['financial_year'];
        $month=$request->filter['month'];
        $finYear=explode('-',$financial_year);               
        if($month>=4){      
            $myyear = $finYear[0];
        }else{
            $myyear = $finYear[1];
        }

        $id=$request->dbt_id;
        $dbt = Dbt::where('id',$id)->first();
    // //Data to encrypt 

        $districts=DB::table('districts')->get();
        $data['schemecode'] = 'AD990';
        $data['year'] = (int)$myyear;        
        $data['month'] = (int)$month;
        $i=0;
        foreach($districts as $district){
            $state_name=State::where('code',$district->state_code)->value('name');
            $schemeId='AD990';
            $finYear=$myyear;
            $distcode=$district->code;
            $month=$month;
            $data['scheme-details'][$i]['location']['state_code']=(int)$district->state_code;
            $data['scheme-details'][$i]['location']['state_name']=$state_name;
            $data['scheme-details'][$i]['location']['district_code']=(int)$district->code;
            $data['scheme-details'][$i]['location']['district_name']=$district->name;
            $data['scheme-details'][$i]['is_data_awaited']=0;
            // beneficiary-details
            $data['scheme-details'][$i]['beneficiary-details']['beneficiaries_total_x']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'beneficiaries_total_x');

            //$data['scheme-details'][$i]['beneficiary-details']['beneficiaries_state_additional_y']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'beneficiaries_state_additional_y');

            $data['scheme-details'][$i]['beneficiary-details']['beneficiaries_total']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'beneficiaries_total');

            $data['scheme-details'][$i]['beneficiary-details']['beneficiaries_digitised']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'beneficiaries_digitised');

            $data['scheme-details'][$i]['beneficiary-details']['beneficiaries_aadhaar_authenticated']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'beneficiaries_aadhaar_authenticated');

            $data['scheme-details'][$i]['beneficiary-details']['beneficiaries_mobile_seeded']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'beneficiaries_mobile_seeded');
            
                // fundtransfer-inkind
            $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_centre']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_centre');

                // $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_state']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_state');

                 // $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_additional_state_x']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_additional_state_x');

                  // $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_state_y']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_state_y');

            $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_total']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_total');

            $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_authenticated_centre']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_authenticated_centre');

                //    $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_authenticated_state']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_authenticated_state');


                  // $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_authenticated_additional_state_x']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_authenticated_additional_state_x');

                 // $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_authenticated_state_y']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_authenticated_state_y');

            $data['scheme-details'][$i]['fundtransfer-inkind']['expenditure_inkind_authenticated']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'expenditure_inkind_authenticated');

            $data['scheme-details'][$i]['fundtransfer-inkind']['quantity_transferred']=$this->getNonCumlativeData($schemeId,$finYear,$distcode,$month,'quantity_transferred');

            $data['scheme-details'][$i]['transaction-details']['transaction_inkind_authenticated']=$this->getCumlativeData($schemeId,$finYear,$distcode,$month,'transaction_inkind_authenticated');
            $i++;
        }
        $plain_data = json_encode($data);
        $encryption_key = 'BVzKrz4hrRa84X+QIWszPpE75GVauJHEQDiHYOoH8LE='; 
        $key = base64_decode($encryption_key);
        $method = 'AES-256-CBC';
        $ivlen = openssl_cipher_iv_length($method);
        $iv = substr($key, 0, $ivlen);
        $encrypted = base64_encode(openssl_encrypt($plain_data, $method, $key, OPENSSL_RAW_DATA, $iv));
        $data=array('scheme_code'=>'AD990','encrypted_data'=>$encrypted);
        // return [$data]; 
        $url = "https://api.dbtbharat.gov.in/center-scheme/pushdata";    
        $content = json_encode($data);      
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
        $json_response = curl_exec($curl); 
        // $json_response=json_decode($json_response);
      
        $err = curl_error($curl);
            
        curl_close($curl);
            
        if ($err) {
        echo "cURL Error #:" . $err." <br>";
        // echo "cURL json_response #:" . $json_response;
        } else {
        // $res = json_decode($response);
        $json_response = json_decode($json_response);
        }
        // return [$json_response];
        
        $pending_dates=[];

        $financial_year = NULL;$month = NULL;$state_code = NULL;$district_code = NULL;$filters=[];
    $districts=[];
   
        $filters = $request->filter;
        if(!empty($request->filter['financial_year'])) $financial_year = $request->filter['financial_year'];
        if(!empty($request->filter['month'])) $month = $request->filter['month'];
        $message='';


    if(@$json_response->status_code==201)
    {  
       $message=$json_response->message;
       return view('backend.mnre.generate-dbt-data', compact('filters','message'));
   }else{
     $message=$json_response->message;
      return view('backend.mnre.generate-dbt-data', compact('filters','message'));
  }
    }
}
public function getDBTData(Request $request){

    $content =['scheme_code'=>'AD990'];
    $url = "https://api.dbtbharat.gov.in/central-scheme/getdate";  
    $content=json_encode($content);
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
    $json_response = curl_exec($curl); 
    $json_response=json_decode($json_response);
    $pending_dates=[];
//only for staging server
 return view('backend.mnre.dbtMonth', compact('pending_dates'));

    if($json_response->status_code==200)
    {  
       $pending_dates=$json_response->pending_dates;
       return view('backend.mnre.dbtMonth', compact('pending_dates'));
   }else{
      return view('backend.mnre.dbtMonth', compact('pending_dates'));
  }
}
public function getCumlativeData($schemeId,$finYear,$distcode,$month,$columnName){
        // return 0;
    DB::enableQueryLog();
    $finYear=explode('-',$finYear);
    $finYearStartDate=$finYear[0]."-04-01";
    if($month>=4){      
        $currentMonth=date('Y')."-0".($month)."-01";
        $last_day=date('t',strtotime($currentMonth));
    }else{
        $currentMonth=$finYear[1]."-0".$month."-01";
        $last_day=date('t',strtotime($currentMonth));
    }
    $currentMonth=date('Y')."-0".($month)."-".$last_day;
    $getDataSum=DB::table('dbt')
    ->where('district_code',$distcode)
    ->where('month_year','>',$finYearStartDate)
    ->where('month_year','<=',$currentMonth)
    ->sum($columnName);
        // dd($getDataSum);
        // dd(DB::getQueryLog());
    return (int)$getDataSum;
}
public function getNonCumlativeData($schemeId,$finYear,$distcode,$month,$columnName){
        // return (float)2.3;
        // DB::enableQueryLog();

    $finYear=explode('-',$finYear);     
    if($month>=4){ 
        $startDate=date('Y')."-0".$month."-01";
        $currentMonth=date('Y')."-0".($month)."-01";
        $last_day=date('t',strtotime($currentMonth));
    }else{
        $startDate=$finYear[1]."-0".$month."-01";
        echo $currentMonth=$finYear[1]."-0".$month."-01";
        $last_day=date('t',strtotime($currentMonth));           
    }
    $currentMonth=date('Y')."-0".($month)."-".$last_day;
    $getDataSum=DB::table('dbt')
    ->where('district_code',$distcode)
    ->where('month_year','>=',$startDate)
    ->where('month_year','<=',$currentMonth)
    ->sum($columnName);
        // dd(DB::getQueryLog());
    return (float)$getDataSum;
}
public function generateDBTData(Request $request){
    $financial_year = NULL;$month = NULL;$state_code = NULL;$district_code = NULL;$filters=[];
    $districts=[];
    if($request->isMethod('post')){
        $filters = $request->filter;
        if(!empty($request->filter['financial_year'])) $financial_year = $request->filter['financial_year'];
        if(!empty($request->filter['month'])) $month = $request->filter['month'];
        if(!empty($request->filter['state_code'])) $state_code = $request->filter['state_code'];
        if(!empty($request->filter['district_code'])) $district_code = $request->filter['district_code'];
        $districts = District::select('code','name')->where('state_code',$state_code)->get();
    }

    $states = State::All();
    $message='';
    return view('backend.mnre.generate-dbt-data',   compact('filters','states','districts','message'));
}
public function insertData(Request $request){

   $financial_year = NULL;$month = NULL;$filters=[];
   $districts=[];
   if($request->isMethod('post')){
    $filters = $request->filter;
    if(!empty($request->filter['financial_year'])) $financial_year = $request->filter['financial_year'];
    if(!empty($request->filter['month'])) $month = $request->filter['month'];

    if($month==10 || $month==11 || $month==12)
    {
        $mon=$month;
    }else{
     $mon='0'.$month; 
 }
 $date = date('Y-m-d H:i:s');
 $districts=DB::table('districts')->get();
 $total=0;
  $finYear=explode('-',$financial_year);               
        if($month>=4){      
            $myyear = $finYear[0];
        }else{
            $myyear = $finYear[1];
        }

 foreach($districts as $district){
    $check=Dbt::where('district_code',$district->code)->where('month',$month)->where('year',$myyear)->first();
    if($check){
        continue;
    }
    $state_name=State::where('code',$district->state_code)->value('name');
    $postdata['scheme_code'] = "AD990";
    $postdata['state_code'] = $district->state_code;
    $postdata['state_name'] = $state_name;
    $postdata['district_code'] = $district->code;
    $postdata['district_name'] = $district->name;
    $postdata['financial_year'] = $financial_year;
    $postdata['month'] = $month;
    $postdata['year'] = $myyear;

    $postdata['month_year'] = "2023-".$mon."-06";

    $postdata['beneficiaries_total_x'] = 0;
    $postdata['beneficiaries_state_additional_y'] = 0;
    $postdata['beneficiaries_total'] = 0;
    $postdata['beneficiaries_digitised'] = 0;
    $postdata['beneficiaries_aadhaar_authenticated'] = 0;
    $postdata['beneficiaries_mobile_seeded'] = 0;
    $postdata['expenditure_inkind_centre'] = 0;
    $postdata['expenditure_inkind_state'] = 0;
    $postdata['expenditure_inkind_additional_state_x'] = 0;
    $postdata['expenditure_inkind_state_y'] = 0;
    $postdata['expenditure_inkind_total'] = 0;
    $postdata['expenditure_inkind_authenticated_centre'] = 0;
    $postdata['expenditure_inkind_authenticated_state'] = 0;
    $postdata['expenditure_inkind_authenticated_additional_state_x'] = 0;
    $postdata['expenditure_inkind_authenticated_state_y'] = 0;
    $postdata['expenditure_inkind_authenticated'] = 0;
    $postdata['transaction_inkind_authenticated'] = 0;
    $postdata['quantity_transferred'] = 0;
    $postdata['is_data_awaited'] = 0;
    $postdata['is_submitted'] = 1;
    $postdata['submitted_date'] = date('Y-m-d');
    DB::table('dbt')->insert($postdata);
    $total=$total+1;
} 
$message="Total Row inserted: ".$total; 
return redirect('mnre/dbt-insert-data')->with("status",$message);
}
$status='';
return view('backend.mnre.dbt-insert-data',compact('filters','status'));
}
public function dbtDownload(Request $request){
   $financial_year=$request->get('financial_year');
   $month=$request->get('month');
   $state_id=$request->get('state_id');
   $district_id=$request->get('district_id');
        $query=Dbt::select('*');
        $query->where('user_type','final');
        if($financial_year !== null){
            $query->where('financial_year', $financial_year);
        }
        if($month !== null){
            $query->where('month', $month);
        }
        if($state_id !== null){
            $query->where('state_code', $state_id);
        }

        if($district_id !== null){
            $query->where('district_code', $district_id);
        }
        $dbts=$query->get()->toArray();
       // view()->share('targets',$dbts);  
       // $headers = header("Content-Type: application/pdf");
           // $pdf = PDF::loadView('backend.mnre.pdf.reportDbtPdf')->setPaper('a5', 'landscape');
          // Storage::put('public/dbt.pdf', $pdf->output());
           // return $pdf->download('dbt.pdf',$headers);

$returnHTML = view('backend.mnre.pdf.reportDbtPdf',compact('dbts'))->render();
return response()->json(['status' => 'success','result'=>$returnHTML]);
}
public function getDistrictByStateDBT(Request $request){
    $state_code=$request->get('state');
    $financial_year=$request->get('financial_year');
    $month=$request->get('month');
    $mnre_id=Auth::user()->id;
   $sql = "SELECT code,name FROM districts WHERE state_code=$state_code AND code NOT IN (SELECT district_code FROM dbt WHERE user_type='mnre' and user_id=$mnre_id AND state_code=$state_code AND financial_year='$financial_year' AND month=$month) order by name";
    $districts = DB::select($sql);
    return response()->json(['status' => 'success', 'data' =>$districts], 200);
}
}
