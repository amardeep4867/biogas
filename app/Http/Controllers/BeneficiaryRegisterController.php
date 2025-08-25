<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\District;
use App\Models\Otp;
use App\Traits\General;
use App\Models\Beneficiary;
use App\Models\Notification;
use App\Models\Mnre;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Hash;
use Session, Storage, File;
use DB;
use Carbon\Carbon;

class BeneficiaryRegisterController extends Controller
{
  use General, AuthenticatesUsers;

  public function userRegistration(Request $request)
  {
    $flag = false;
    $districts = [];
    if ($request->isMethod('post')) {
      $name = $request->input('name');
      $contact = $request->input('contact_number');
      $email = $request->input('email');
      $state_id = $request->input('state_id');
      $district_id = $request->input('district_id');
      if ($state_id)
        $districts = District::where('state_code', $state_id)->get()->toArray();
      $validatedData = $request->validate([
        'name' => 'required|regex:/^[a-zA-Z. ]+$/u',
        'contact_number' => 'required|max:10|min:10|unique:beneficiary',
        'state_id' => 'required|exists:states,code',
        'district_id' => 'required|exists:districts,code',
        // 'captcha' => 'required|captcha',
      ]);

      // ,['captcha.captcha'=>'Invalid captcha code.']

      $datetime = date('Y-m-d H:i:s');
      //$newDate = date('Y-m-d H:i:s', strtotime($datetime. ' +1 minutes'));
      $newDate = $datetime;
      $data = Beneficiary::where('contact_number', $contact)->first();
      if (!$data) {
        // $otpPhone=$this->generateOtp();
        //$otpPhone=rand(100000,999999);
        $otpPhone = 123456;
        $otpDataPhone = new Otp();
        $otpDataPhone->otp_title = $contact;
        $otpDataPhone->otp = $otpPhone;
        $otpDataPhone->generated_at = $newDate;
        $otpDataPhone->otp_type = 'BREG';
        $otpDataPhone->save();
        if ($otpDataPhone) {
          $flag = true;
          //// audit trails
          $massege = "Guest(Sent otp on mobile no " . $otpPhone . ") for beneficiary registration.";
          $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
          $this->auditTrail($auditData);

          //  $message="Dear user, Welcome to MNRE Biogas Portal Thank you for registration. ".$otpPhone." is the OTP for registration in Biogas Portal. your OTP is valid till ".$newDate;
          // $this->sendSandesOTP($message, $phone);
          //  if($email!="")
          //  {
          //     $this->sendMail('otp', ['otp' => $otpPhone,'email' => $email,'subject' => "Biogas: User OTP"], $email, 'OTP for registration');
          // }

          return redirect('/user-registration')->with('message', "OTP sent to your registered mobile number on sandes app, it's valid for 1 min")
            ->with('flag', $flag)
            ->with('name', $name)
            ->with('contact_number', $contact)
            ->with('email', $email)
            ->with('state_id', $state_id)
            ->with('district_id', $district_id)
            ->with('districts', $districts);
        }
        return response()->json(['status' => 'error', 'massage' => 'OTP not Send']);
      }
    }
    //// audit trails
    if ($request->isMethod('get')) {
      $massege = "Guest visit registration form";
      $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
      $this->auditTrail($auditData);
    }
    $stateData = State::orderby("name")->get();
    $districtData = District::orderby("name")->get();
    return view('userRegistration', compact('stateData', 'districtData'));
  }

  public function beneficiaryRegistration(Request $request)
  {
    $name = $request->input('name');
    $contact = $request->input('contact_number');
    $email = $request->input('email') ?? '';
    $state_id = $request->input('state_id');
    $district_id = $request->input('district_id');
    $otp = $request->input('otp');

    if ($request->isMethod('post')) {
      $validatedData = $request->validate([
        'name' => 'required|regex:/^[a-zA-Z. ]+$/u',
        'contact_number' => 'required|max:10|min:10|unique:beneficiary',
        'state_id' => 'required|exists:states,code',
        'district_id' => 'required|exists:districts,code',
        'otp' => 'required'
      ]);

      $districts = [];
      if ($state_id)
        $districts = District::where('state_code', $state_id)->get();

      //audit trail
      $massege = "Guest verify otp for mobile no." . $contact . " registration form";
      $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
      $this->auditTrail($auditData);

      $data = Otp::where('otp_title', $contact)->where('otp', $otp)->where('otp_type', 'BREG')->latest('generated_at')->first();
      if ($data) {
        $generated_at = $data->generated_at;
        $current_time = strtotime(date('Y-m-d H:i:s'));
        $newDate = date('Y-m-d H:i:s', strtotime(
          $generated_at . ' +1 minutes'
        ));
        $newDatetime = strtotime($newDate);
        if ($current_time > $newDatetime) {
          return redirect('/user-registration')->with('fail', 'OTP expired,otp time was valid only for 1 minutes')
            ->with('flag', true)
            ->with('name', $name)
            ->with('contact_number', $contact)
            ->with('email', $email)
            ->with('state_id', $state_id)
            ->with('district_id', $district_id)
            ->with('districts', $districts);
        }
        $developer = new Beneficiary();
        $developer->name = $name;
        $developer->contact_number = $contact;
        $developer->email = $email ?? '';
        $developer->password = Hash::make('123456');
        $developer->state_id = $state_id;
        $developer->district_id = $district_id;
        $developer->save();
        //notification 
        if ($developer->id) {
          $message = $name . ' New Benificiary is registered.';
          $data = Mnre::select('id')->where('email', 'devadmin@gmail.com')->get();
          //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
          foreach ($data as $value) {
            Notification::notifications($message, $developer->id, '6', $value->id, '1', '1');
          }
        }

         // ---------send sms --------------------------------------
        $template_id = 1107175076007715550;
        $message= "Your registration is successful for biogas plant. Please log in to submit your application. MNRE-GOI";
        // $resMsg = $this->sms_dlt($contact, $message, $template_id);

        return redirect('/user-registration')->with('message', 'Your account has been created successfully');
      } else {
        return redirect('/user-registration')->with('fail', 'OTP verification failed')
          ->with('flag', true)
          ->with('name', $name)
          ->with('contact_number', $contact)
          ->with('email', $email)
          ->with('state_id', $state_id)
          ->with('district_id', $district_id)
          ->with('districts', $districts);
      }
    }
  }
  public function sendOTP(Request $request)
  {

    $datetime = date('Y-m-d H:i:s');
    $newDate = $datetime;
    $phone = $request->get('mobile_no');
    Otp::where('otp_title', $phone)->delete();
    // $otpPhone=$this->generateOtp();
    //$otpPhone=rand(100000,999999);
    $otpPhone = 1234567;
    $otpDataPhone = new Otp();
    $otpDataPhone->otp_title = $phone;
    $otpDataPhone->otp = $otpPhone;
    $otpDataPhone->generated_at = $newDate;
    $otpDataPhone->otp_type = 'L';
    $otpDataPhone->save();

    /// update password
    Beneficiary::where('contact_number', $phone)->update(['otp' => $otpPhone]);



    //      if($otpDataPhone){
    //          //// audit trails
    //             $massege="Guest(Sent otp on mobile no ".$otpPhone.") for beneficiary registration.";
    //             $auditData = array('action_type'=>'1','description'=>$massege,'user_type'=>'0');
    //             $this->auditTrail($auditData);

    //      //  $message="Dear user, Welcome to MNRE Biogas Portal Thank you for registration. ".$otpPhone." is the OTP for registration in Biogas Portal. your OTP is valid till ".$newDate;
    //      // $this->sendSandesOTP($message, $phone);
    //      //  if($email!="")
    //      //  {
    //      //     $this->sendMail('otp', ['otp' => $otpPhone,'email' => $email,'subject' => "Biogas: User OTP"], $email, 'OTP for registration');
    //      // }

    //  return redirect('/user-registration')->with('message', 'OTP Sent, it is valid only for 15 mins');
    // }
    return response()->json(['status' => 'success', 'massage' => 'OTP Sent, it is valid only for 1 mins',]);
    //}
    //return response()->json(['status'=>'error','massage'=>'User already registered']); 
  }

  public function verifyOTP(Request $request)
  {
    $phone = $request->number;
    $otp = $request->otp;
    //audit trail
    $massege = "Guest verify otp for mobile no." . $phone . " registration form";
    $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
    $this->auditTrail($auditData);

    $data = Otp::where('otp_title', $phone)->where('otp', $otp)->first();
    if ($data) {
      $generated_at = $data->generated_at;
      $current_time = strtotime(date('Y-m-d H:i:s'));
      $newDate = date('Y-m-d H:i:s', strtotime(
        $generated_at . ' +1 minutes'
      ));
      $newDatetime = strtotime($newDate);
      if ($current_time > $newDatetime) {
        return response()->json(['status' => 'success', 'massage' => 'OTP expired,otp time was valid only for 15 minutes']);
      }
      return response()->json(['status' => 'success', 'massage' => 'OTP Verification successfully.']);
    }
    return response()->json(['status' => 'error', 'massage' => 'OTP  verification failed']);
  }


  public function loginOtp(Request $request)
  {
    $datetime = date('Y-m-d H:i:s');
    $newDate = date('Y-m-d H:i:s', strtotime($datetime . ' +15 minutes'));
    $phone = $request->number;
    $data = Beneficiary::where('contact_number', $phone)->first();
    if ($data) {

      $massege = "Sent otp for mobile no." . $phone . " login form";
      $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
      $this->auditTrail($auditData);

      Otp::where('otp_title', $phone)->delete();
      // $otpPhone=$this->generateOtp();
      //$otpPhone= rand(100000,999999);
      $otpPhone = 123456;
      $otpDataPhone = new Otp();
      $otpDataPhone->otp_title = $phone;
      $otpDataPhone->otp = $otpPhone;
      $otpDataPhone->otp_type = 'P';
      $otpDataPhone->save();
      $message = "Dear User, This is for MNRE Biogas Portal. Your OTP generated for login is " . $otpPhone . ", your OTP is valid till " . $newDate;
      //  $this->sendSandesOTP($message, $phone);
      return response()->json(['status' => 'success', 'massage' => 'OTP Sent, it is valid only for 15 min']);
    }
    return response()->json(['status' => 'error', 'massage' => 'User not registered']);
  }


  public function userOTPVerified(Request $request)
  {
    $phone = $request->number;
    $otp = $request->otp;
    $data = Otp::where('otp_title', $phone)->where('otp', $otp)->first();
    if ($data) {
      $massege = "Verified otp for mobile no." . $phone . " login form";
      $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
      $this->auditTrail($auditData);
      $generated_at = $data->generated_at;
      $current_time = strtotime(date('Y-m-d H:i:s'));
      $newDate = date('Y-m-d H:i:s', strtotime($generated_at . ' +15 minutes'));
      $newDatetime = strtotime($newDate);
      if ($current_time > $newDatetime) {
        return response()->json(['status' => 'fail', 'massage' => 'OTP expired,otp time was valid only for 15 minutes']);
      }
      Beneficiary::where('contact_number', $phone)->update(['otp' => $otp]);

      return response()->json(['status' => 'success', 'massage' => 'OTP Verification successfully']);
    }
    return response()->json(['status' => 'error', 'massage' => 'OTP  verification failed']);
  }

  public function UserLogIn(Request $request)
  {

    if ($request->isMethod('post')) {
      $datetime = date('Y-m-d H:i:s');
      $newDate = date('Y-m-d H:i:s', strtotime($datetime . ' +15 minutes'));

      // $validatedData = $request->validate([
      //           'contact_number'=>'required|max:10|min:10',
      //           'captcha' => 'required|captcha',
      //       ],['captcha.captcha' => 'Invalid captcha']);
      $validatedData = $request->validate([
        'contact_number' => 'required|max:10|min:10',
      ]);
      $phone = $request->contact_number;

      // Check for OTP attempts in last 4 hours
      $fourHoursAgo = now()->subHours(4);
      $otpAttemptsQuery = Otp::where('otp_title', $phone)
        ->where('otp_type', 'BLW')
        ->where('generated_at', '>=', $fourHoursAgo);

      $otpAttempts = $otpAttemptsQuery->count();

      if ($otpAttempts >= 10) {
        // User is blocked – calculate remaining time
        $firstAttempt = $otpAttemptsQuery->orderBy('generated_at', 'asc')->first();
        $nextAllowedTime = Carbon::parse($firstAttempt->generated_at)->addHours(4);
        $remainingTime = $nextAllowedTime->diffForHumans(null, true); // e.g., "2 hours 15 minutes"

        return redirect()->back()
          ->with("mobile_number", $phone)
          ->with("message", "Too many OTP requests. Please try again after $remainingTime.");
      }

      $data = Beneficiary::where('contact_number', $phone)->first();
      if ($data) {
        $massege = "Sent otp for mobile no." . $phone . " login form";
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //$otpPhone= rand(100000,999999);
        // $otpPhone= 123456;       
        // $otpPhone = $this->generateOtpUppercase();
         $otpPhone = 'ABC123';

        $template_id =  "1107174970822207626";
        $message = "Your OTP for verifying the biogas plant application or registration is $otpPhone. Please do not share this OTP with anyone. It is valid for 10 minutes. Thank you, Ministry of New and Renewable Energy, Govt. of India.";

        $otpDataPhone = new Otp();
        $otpDataPhone->otp_title = $phone;
        $otpDataPhone->otp = $otpPhone;
        $otpDataPhone->otp_type = 'BLW';
        $otpDataPhone->save();
        // $message = "Dear User, This is for MNRE Biogas Portal. Your OTP generated for login is " . $otpPhone . ", your OTP is valid till " . $newDate;
        //$this->sendSandesOTP($message, $phone);
        // return response()->json(['status'=>'success','massage'=>'OTP Sent, it is valid only for 15 min']);

        Beneficiary::where('contact_number', $phone)->update(['otp' => $otpPhone]);

        // $resMsg = $this->sms_dlt($phone, $message, $template_id);
        $resMsg = true;


        if ($resMsg == true) {

          return redirect('beneficiary-login')->with("mobile_number", $phone)->with("message", "OTP sent to your registered mobile number");

        } elseif ($resMsg == false) {

          return redirect('beneficiary-login')->with("mobile_number", $phone)->with("message", "something went wrong");

        } else {

         return redirect('beneficiary-login')->with("mobile_number", $phone)->with("message", $resMsg);
        }

        
      } else {
        $massege = "Mobile Number does not exist in our database";
        return redirect()->back()->with("message", $massege)->with("mobile_number", '');
      }
    }
    return view('userLogIn')->with("mobile_number", '');
  }
  public function beneficiaryLogin(Request $request)
  {
    return view('userLogInOtp');
  }
}
