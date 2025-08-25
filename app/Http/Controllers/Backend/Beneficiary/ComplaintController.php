<?php

namespace App\Http\Controllers\Backend\Beneficiary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\State;
use App\Models\Mnre;
use App\Models\Program;
use App\Models\Consumer;
use App\Models\Complain;
use App\Traits\General;
use Symfony\Component\Console\Input\Input;
use App\Exports\ExportUser;
use App\Models\PasswordHistoryLog;
use DB, URL, Auth, Hash, Storage,Session, Validator, Config;


class ComplaintController extends Controller
{
   public function complaintList(Request $request){
      $id = Auth::id();
      $state = NULL; $status = NULL; $filters=[];
      $complains=Complain::where('beneficiary_id',$id)->orderBy('complain_date','desc')->get();
      $workingStatus=Config::get('constants.working_status');
      $complainReasons=Config::get('constants.complain_reasons');
      $complainType=Config::get('constants.complain_type');
    return view('backend.beneficiary.complain.complainList',compact('complains','workingStatus','complainReasons','complainType'));
   }
   public function complainCreate(Request $request){
      
       $id = Auth::id();
        if($request->isMethod('get')){
            $workingStatus=Config::get('constants.working_status');
            $complainReasons=Config::get('constants.complain_reasons');
            $complainType=Config::get('constants.complain_type');
            return view('backend.beneficiary.complain.create-complain',compact('workingStatus','complainReasons','complainType'));
        }
        elseif($request->isMethod('post')){
        $consumer=Consumer::select('id as application_id','consumer_id as application_no','installer_id')->where('beneficiary_id',$id)->first();
               $validatedData = $request->validate([
                'working_status' => 'required|in:1,2',
                'complain_reasons' => 'required|in:1,2,3,4,5,6,7',
                'complain_type' => 'required|in:1,2',
                'site_visit_date' => 'required',
                'site_visit_time' => 'required',
                'contact_number' => 'required|digits:10',
                    ]);

            $complain=new Complain();
            $complain->application_id=$consumer->application_id;
            $complain->application_no=$consumer->application_no;
            $complain->installer_id=$consumer->installer_id;
            $complain->biogas_type='small';
            $complain->beneficiary_id=$id;
            $complain->complain_date=date('Y-m-d');
            $complain->working_status=$request->input('working_status');
            $complain->complain_reasons=$request->input('complain_reasons');
            $complain->issue_comment=$request->input('issue_comment');
            $complain->complain_type=$request->input('complain_type');
            $complain->site_visit_date_time=$request->input('site_visit_date').' '.$request->input('site_visit_time');
            $complain->contact_number=$request->input('contact_number');
            $complain->comments=$request->input('comments');
            $complain->save(); 

             return redirect('beneficiary/complaint-list')->with("status", "Complain successfully updated successfully !");

            }
   }
   public function complainDetail(Request $request){
    $complain_id=$request->get('complain_id');
    $complain=Complain::where('id',$complain_id)->first();
     $workingStatus=Config::get('constants.working_status');
    $complainReasons=Config::get('constants.complain_reasons');
    $complainType=Config::get('constants.complain_type');
    return view('backend.beneficiary.complain.complain-detail',compact('complain','workingStatus','complainReasons','complainType'));
   }
}
