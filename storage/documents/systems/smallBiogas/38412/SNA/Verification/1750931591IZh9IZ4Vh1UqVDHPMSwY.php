<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\District;
use App\Models\Otp;
use App\Traits\General;
use App\Models\Beneficiary;
use App\Models\NoticeBoard;
use Illuminate\Support\Facades\Validator;

use Hash,Mail,DB;

class beneficiaryRegisterController extends Controller
{
    use General;
    
    public function userRegistration(Request $request)
    {
       
        if($request->isMethod('post')){
            //$rules['captcha'] = 'required|captcha';
            $validatedData = $request->validate([
                'first_name'=>'required',
                'contact_number'=>'required|unique:beneficiary',
                'email'=>'required|unique:beneficiary',
                 'captcha'=>'required|captcha',
                
            ],[
                'captcha.captcha' => 'Captcha Validation failed.',
            ]);

          
            //validate the request.
            //$request->validate($rules, $validatedData);

          try {
            if(!empty($request->input('email')))
            {
            

//print_r($_POST);die;

           /* $password = htmlspecialchars($_POST["password"]);


            $keys = hex2bin("0123456789abcdef0123456789abcdef");
            $ivs =  hex2bin("abcdef9876543210abcdef9876543210");
            $password = openssl_decrypt($password, 'AES-128-CBC', $keys, OPENSSL_ZERO_PADDING, $ivs);
            $password = trim($password);*/



            $key = hex2bin('0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef');

            // Encrypted data and IV from POST request
      
            $encryptedPassword = htmlspecialchars($_POST["password"]);
            $ivBase64 = $_POST['iv'];
        
            // Decode the base64 IV
            $iv = base64_decode($ivBase64);
           

            $passwordenc = openssl_decrypt(base64_decode($encryptedPassword), 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
            $str2 = substr($passwordenc, 16); 
            $password= substr($str2, 0, -15);
            $password = trim($password);






        

           
            $f=0;
            $passwordError="";
            if (strlen($password) < 8) {
                $passwordError .= "Password must have 8 characters at least.\n";
                $f=1;
            }
            elseif (!preg_match("#[0-9]+#", $password)) {
                $passwordError .= "Password must have 1 Number at least.\n";
                $f=1;
            }
            elseif (!preg_match("#[A-Z]+#", $password)) {
                $passwordError = "Password must have 1 uppercase letter at least.\n";
                $f=1;
            }
            elseif (!preg_match("#[a-z]+#", $password)) {
                $passwordError = "Password must have 1 lowercase letter at least.\n";
                $f=1;
            }
//echo $f;die;
         if($f===1)
         {
            return redirect('/user-registration')->with('errors1',  $passwordError);

           // return redirect('/user-registration')->with('errors', $passwordError);
         }


            }
            else{
           $password = Hash::make('123456');
            }
            $email=$request->input('email');
            $contact=$request->input('contact_number');
            if($email==''){
                $value =  $contact.'@nic.in';
                $email= $value;
            }
           $exist= Beneficiary::where('contact_number',$request->input('contact_number'))->orwhere('email',$email)->first();
if(empty($exist))
{


    $key = hex2bin('0123456789abcdef0123456789abcdef0123456789abcdef0123456789abcdef');

    // Encrypted data and IV from POST request

    $encryptedPassword = htmlspecialchars($_POST["password"]);
    $ivBase64 = $_POST['iv'];

    // Decode the base64 IV
    $iv = base64_decode($ivBase64);
   

    $passwordenc = openssl_decrypt(base64_decode($encryptedPassword), 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);
    $str2 = substr($passwordenc, 16); 
    $password= substr($str2, 0, -15);
    $password = trim($password);

    //echo  $password;die;
   // $password = openssl_decrypt($request->password, 'AES-128-CBC', $keys, OPENSSL_ZERO_PADDING, $ivs);
    //$password = trim($password);
    //echo $password;die;
    $password = Hash::make($password);
   // $password = Hash::make($request->input('password'));
            $developer=new Beneficiary();
            $developer->first_name= $request->input('first_name');
            $developer->last_name= $request->input('last_name');
            $developer->user_type= $request->input('user_type');
            $developer->emp_code= $request->input('emp_code');
            $developer->designation= $request->input('designation');
            $developer->contact_number=$request->input('contact_number');
            $developer->email= $email;
            $developer->password= $password;
            //$developer->state_id=$request->input('state_id');
           // $developer->district_id=$request->input('district_id');



            $developer->save();

            $auditData = array('action_type'=>'2','description'=>'  User registered ','user_type'=>' ');
            $this->auditTrail($auditData);


            // print_r($_POST);die;
            return redirect('/user-registration')->with('message', 'Your account has been created successfully');
}
else{
    return redirect('/user-registration')->with('message', 'Email or Mobile already exist');
}
          } catch (\Throwable $th) {
                //throw $th;
                 dd($th->getMessage());
         }
    }
    $auditData = array('action_type'=>'1','description'=>' View User register ','user_type'=>' ');
    $this->auditTrail($auditData);
            return view('userRegistration');

    }





    public function sendOTP(Request $request){

            $phone=$request->number;
            $email=$request->email;
            //echo $phone;
           // echo $email;
            //die;
            $data=Beneficiary::where('contact_number',$phone)->first();
            if(!$data){
                    Otp::where('otp_title', $phone)->delete();
                    $otpPhone=$this->generateOtp();
                   //$otpPhone='123456';
                    $otpDataPhone= new Otp();
                    $otpDataPhone->otp_title=$phone;
                    $otpDataPhone->otp=$otpPhone;
                    $otpDataPhone->otp_type='P';
                    $otpDataPhone->save();
                   
// done for email notification on 24/11/2022

   
   // $data['mail_to'] = 'manoj.sh1989@gmail.com';
    $data['mail_to'] = $email;
        $data['subject'] = 'OTP';
       
        $data['otp'] =$otpPhone;
        $emailFile='otpEmailForRegistration';
    Mail::send('emails.'.$emailFile, $data, function($mail) use ($data) {
        $mail->to($data['mail_to'])
                ->subject($data['subject']);
        $mail->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
    });


if($otpDataPhone){
    // $message="OTP is ".$otpPhone." for registration";
    // $this->sendSms($message, $phone);
    return response()->json(['status'=>'success','massage'=>'OTP Send']);
}


//end for email notification


                return response()->json(['status'=>'error','massage'=>'OTP not Send']);  
            }
           return response()->json(['status'=>'error','massage'=>'User already registered']);  
            

    }

    public function verifyOTP(Request $request){
        $phone=$request->number;
        $otp=$request->otp;
        $data=Otp::where('otp_title',$phone)->where('otp',$otp)->first();
        if($data){
            return response()->json(['status'=>'success','massage'=>'OTP Verification successfull. Please submit now']);
        }
        return response()->json(['status'=>'error','massage'=>'OTP  verification failed']); 
    }

    
    public function loginOtp(Request $request){
        $phone=$request->number;
        $data=Beneficiary::where('contact_number',$phone)->first();
        if($data){
            Otp::where('otp_title', $phone)->delete();
           // $otpPhone=$this->generateOtp();
           $otpPhone='123456';
            $otpDataPhone= new Otp();
            $otpDataPhone->otp_title=$phone;
            $otpDataPhone->otp=$otpPhone;
            $otpDataPhone->otp_type='P';
            $otpDataPhone->save();
            return response()->json(['status'=>'success','massage'=>'OTP Send']);
        }
        return response()->json(['status'=>'error','massage'=>'User not registered']); 

    }


    public function userOTPVerified(Request $request){
        $phone=$request->number;
        $otp=$request->otp;
        $data=Otp::where('otp_title',$phone)->where('otp',$otp)->first();
        if($data){
            
            return response()->json(['status'=>'success','massage'=>'OTP Verification successfull']);
        }
        return response()->json(['status'=>'error','massage'=>'OTP  verification failed']); 
    }
    
    public function UserLogIn(){
        
        $auditData = array('action_type'=>'1','description'=>' View User Login ','user_type'=>' ');
        $this->auditTrail($auditData);
        return view('userLogIn');
    }

    public function playVideos($id)
    {
        
        $auditData = array('action_type'=>'1','description'=>'Play Video' ,'user_type'=>'2');
        $this->auditTrail($auditData);
        return view('playTutorialVideo',compact('id'));
    }
   
    public function noticeBoard(Request $request)
    {
        $posted_by = $request->posted_by;
        $strt_date = $request->strt_date;
        $end_date = $request->end_date;

        if(!empty($request->id) && empty($request->posted_by)){
            $id = $request->id;
            $notice_creator = NoticeBoard::leftJoin('users as sender', 'sender.id', '=', 'notices.user_id')
            ->select('notices.*',
            DB::raw('CONCAT(sender.first_name, " ", sender.last_name) as user_full_name'))
            ->where('notices.status', '1')
            ->where('notices.id', $id)
            ->get();
    
            $notices = NoticeBoard::leftJoin('users as sender', 'sender.id', '=', 'notices.user_id')
                ->leftJoin('users as tagged', function ($join) {
                    $join->on(DB::raw('FIND_IN_SET(tagged.id, notices.tagged_users_id)'), '>', DB::raw('0'));
                })
                ->select(
                    'notices.*',
                    DB::raw('CONCAT(sender.first_name, " ", sender.last_name) as user_full_name'),
                    DB::raw('COALESCE(GROUP_CONCAT(CONCAT(tagged.first_name, " ", tagged.last_name) SEPARATOR ", "), "") as tagged_user_names'),
                    DB::raw('COALESCE(GROUP_CONCAT(CONCAT(tagged.email) SEPARATOR ", "), "") as email')
                )
                ->where('notices.status', '1')
                ->where('notices.id', $id)
                // ->when(!empty($posted_by), function ($query) use ($posted_by) {
                // $query->where('notices.user_id', $posted_by);
                // })
                // ->when(!empty($strt_date) && !empty($end_date), function ($query) use ($strt_date, $end_date) {
                //     $query->whereDate('notices.updated_at', '>=', $strt_date)
                //         ->whereDate('notices.updated_at', '<=', $end_date);
                // })
                ->groupBy('notices.id')
                ->orderBy('notices.updated_at', 'desc')
                ->get();
                $posted_by = $notices[0]->user_id;
        }
        else{
        $notice_creator = NoticeBoard::leftJoin('users as sender', 'sender.id', '=', 'notices.user_id')
        ->select('notices.*',
        DB::raw('CONCAT(sender.first_name, " ", sender.last_name) as user_full_name'))
        ->where('notices.status', '1')
        ->get();

        $notices = NoticeBoard::leftJoin('users as sender', 'sender.id', '=', 'notices.user_id')
            ->leftJoin('users as tagged', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(tagged.id, notices.tagged_users_id)'), '>', DB::raw('0'));
            })
            ->select(
                'notices.*',
                DB::raw('CONCAT(sender.first_name, " ", sender.last_name) as user_full_name'),
                DB::raw('COALESCE(GROUP_CONCAT(CONCAT(tagged.first_name, " ", tagged.last_name) SEPARATOR ", "), "") as tagged_user_names'),
                DB::raw('COALESCE(GROUP_CONCAT(CONCAT(tagged.email) SEPARATOR ", "), "") as email')
            )
            ->where('notices.status', '1')
            ->when(!empty($posted_by), function ($query) use ($posted_by) {
                $query->where('notices.user_id', $posted_by);
            })
            ->when(!empty($strt_date) && !empty($end_date), function ($query) use ($strt_date, $end_date) {
                $query->whereDate('notices.updated_at', '>=', $strt_date)
                    ->whereDate('notices.updated_at', '<=', $end_date);
            })
            ->groupBy('notices.id')
            ->orderBy('notices.updated_at', 'desc')
            ->get();
        }
            $auditData = array('action_type'=>'1','description'=>' View Notice Board ','user_type'=>' ');
            $this->auditTrail($auditData);
        return view('noticeBoard',compact('notices','notice_creator','posted_by'));
    }

    public function getNoticeDescription($id){
        /*$notice_description=NoticeBoard::where('id',$id)->First();
        $str='';
        $str.="<h4>".$notice_description->title."</h4>";
        $str.="<p>".$notice_description->description."</p>";
        echo $str;*/

        $notice=NoticeBoard::where('id',$id)->First();
        $str='';
        $str="<h2 style='font-size: 14px;''>Title : ".$notice->title."</h2><hr>";
        $str.="<p>Description : ".$notice->description."</p>";
        echo $str;

    }

}