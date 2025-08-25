<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Otp;
use App\Traits\General;
use App\Models\Installer;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Session, Storage, File,DB,Hash;
class InstallerController extends Controller
{
    use General,AuthenticatesUsers;
    public function installerLogIn(Request $request){
       
     if($request->isMethod('post')){        
      $datetime = date('Y-m-d H:i:s');
      $newDate = date('Y-m-d H:i:s', strtotime($datetime. ' +15 minutes'));    
      $validatedData = $request->validate([
                'phone'=>'required|max:10|min:10',
            ]);
    $phone=$request->phone;
    $data=Installer::where('phone',$phone)->first();  
    if($data){
         if($data->blacklist==0){
            return redirect()->back()->with('fail',"You are not authorize for login, please contact SNA");
        } 
        
        
       $massege="Sent otp for mobile no.".$phone." login form";
       $auditData = array('action_type'=>'1','description'=>$massege,'user_type'=>'0');
        $this->auditTrail($auditData);
        Otp::where('otp_title', $phone)->delete();        
        //$otpPhone= rand(100000,999999);
        $otpPhone= 123456;       
        $otpDataPhone= new Otp();
        $otpDataPhone->otp_title=$phone;
        $otpDataPhone->otp=$otpPhone;
        $otpDataPhone->otp_type='P';
        $otpDataPhone->save();
        $message="Dear User, This is for MNRE Biogas Portal. Your OTP generated for login is ".$otpPhone.", your OTP is valid till ".$newDate;
       //$this->sendSandesOTP($message, $phone);
       // return response()->json(['status'=>'success','massage'=>'OTP Sent, it is valid only for 15 min']);

          Installer::where('phone',$phone)->update(['otp'=>$otpPhone]);
         return redirect('installer-login')->with("mobile_number",$phone)->with("flag",1)->with("message","OTP sent on your registered mobile number");
    }
    else{
     $massege="Mobile Number does not exist in our database";
     return redirect()->back()->with("fail",$massege)->with("mobile_number",'')->with("flag",0);   
    }    
     }
    return view('installerLogIn')->with("mobile_number",'')->with("flag",0);   
}

}
