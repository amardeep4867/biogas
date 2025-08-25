<?php

namespace App\Http\Controllers\Auth;

use App\Models\FinancialInstitution;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use App\Traits\General;
use App\Traits\EmailSMS;
use App\Models\RegistrationOtp;
use App\Models\Developer;
use Session, Storage, File;
use DB;

class RegisterController extends Controller
{
    use RegistersUsers, General, EmailSMS;
    
    public function __construct()
    {
        $this->middleware('guest');
        $this->middleware('guest:MNRE');
        $this->middleware('guest:DEV');
    }
    
	
    public function register(Request $request)
    {
		
        if($request->isMethod('get')){
            return view('Auth.register');
        }
        elseif($request->isMethod('post')){
            $this->validate($request, [
                'name'   => 'required',
                'contact' => 'required|min:10|numeric',
                'email' => 'required|email',
                'password' => 'required',
                'captcha' => 'required|captcha',
                'sigstamp' => 'image'
            ]);
			//dd($request->all());
            if(!$this->passwordPolicyTest($request->password)){
                $errors = ['Failed strong password policy!'];
                return redirect('register')->withErrors($errors);
            }
            if(Developer::where('email', $request->email)->first()){
                $errors = ['Email already exists'];
                return redirect('register')->withErrors($errors);
            }
            $REQ = $request->toArray();
            $imagename = '';
            if($request->hasfile('sigstamp')){
                $imagename = $this->generateRandomString().'.'.$request->sigstamp->getClientOriginalExtension();
                Storage::disk('filestore')->putFileAs('tmp', $request->sigstamp, $imagename);
            }
            $REQ['sigstamp'] = $imagename;

            $otp_phone = rand(100000, 1000000);
            $otp_email = rand(100000, 1000000);
			//dd('Thank you for registering with MNRE. Your OTP for registration is '.$otp_phone);
			$reposnse = 	$this->sendSandesOTP('Thank you for registering with MNRE. Your OTP for registration is '.$otp_phone, $REQ['contact']);
			
			//dd($reposnse);
            try{
			
			if ($reposnse['status']==='error') {
				Session::flash('msg', ['status' => 'Failure', 'msg' => $reposnse['message']]);
				return redirect('register');
			}
			else {
				RegistrationOtp::create([
					'entry' => "+91".$REQ['contact'],
					'type' => 'M',
					'otp' => $otp_phone,
					'expiry' => $this->addMinsToTime(10)
				]);
				$this->sendMail('Emails.otp', ['otp' => $otp_email], $REQ['email'], 'OTP for registration');
				RegistrationOtp::create([
					'entry' => $REQ['email'],
					'type' => 'E',
					'otp' => $otp_email,
					'expiry' => $this->addMinsToTime(10)
				]);
				session(['new_regis_data' => $REQ]);
				return view('Auth.registerStep2');
			}   
            }
            catch(\Exception $e){
                Session::flash('msg', ['status' => 'Failure', 'msg' => "Somethings' not right, Please try again!"]);
                return redirect('register');
            }
        }
    }
    
	public function registerConfirm(Request $request)
    { 
		//dd(session('new_regis_data')['password']);
		
//		DB::table('developers')->insert(
//		[
//			          	'name' => session('new_regis_data')['name'],
//			            'signstamp' => session('new_regis_data')['sigstamp'],
//			            'email' => session('new_regis_data')['email'],
//			            'password' => Hash::make(session('new_regis_data')['password']),
//			            'phone_no' => session('new_regis_data')['contact']
//			        ]
//		);
		//dd(session('new_regis_data')['contact']);
        Developer::create([
            'name' => session('new_regis_data')['name'],
            'signstamp' => session('new_regis_data')['sigstamp'],
            'email' => session('new_regis_data')['email'],
            'password' => Hash::make(session('new_regis_data')['password']),
            'phone_no' => session('new_regis_data')['contact']
        ]);
        try{
            if(!empty(session('new_regis_data')['sigstamp'])){
                File::move(storage_path('documents/tmp/'.session('new_regis_data')['sigstamp']), public_path('images/Developers/'.session('new_regis_data')['sigstamp']));
            }
            $this->notifyRegistrationSuccess(session('new_regis_data')['name'], session('new_regis_data')['contact'], session('new_regis_data')['email']);
        }
        catch(\Exception $e){}
//echo Hash::make(session('new_regis_data')['password'];
        Session::flash('msg', ['status' => 'Success', 'msg' => "Your account has been successfully created."]);
        return redirect()->intended('login');
    }

    public function register1(Request $request)
    {
            return view('Auth.register1'); 
    }
    public function sandes(Request $request)
    {
            return view('Auth.sandes'); 
    }
}
