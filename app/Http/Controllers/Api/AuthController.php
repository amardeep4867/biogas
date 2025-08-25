<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Utils\Responder;
use App\Utils\Authenticator;
use App\Models\Inspector;
use App\Models\Installer;
use App\Models\Mnre;
use App\Models\Beneficiary;
use App\Models\Otp;
use App\Models\PasswordHistoryLog;
use App\Models\Notification;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Traits\General;
use App\Utils\EmailSmsNotifications;
use DB, URL, Auth, Hash, Storage, Validator, Config, Gate;

class AuthController extends Controller
{

    use General;

    private $responder, $forgotPassword;

    public function __construct()
    {
        $this->responder = new Responder();
        $this->authenticator = new Authenticator();
        $this->forgotPassword = new ForgotPasswordController();
        $this->emailSmsNotifications = new EmailSmsNotifications();
    }

    public function login(Request $request)
    {
        $userType = $request->is('*/installer/*') ? true : false;
        try {
            $attempter;
            $attempterType;
            if ($userType) {
                $attempter = Installer::where('email', $request->email)->first();
                if (!$attempter)
                    //Audit Start
                    $auditData = array('action_type' => '2', 'description' => 'API: Guest Insert Email Id - ' . $request->email . ' for login as a installer,but email does not exist', 'device' => 'Mobile API', 'user_type' => '0');
                $this->auditTrail($auditData);
                //Audit End
                return $this->responder->makeResult(false, 1002, []);

                $attempterType = 'INST';
                $imageUrl = !empty($attempter->picture) ? url('public/images/installers/' . $attempter->installer_id . '/picture/' . $attempter->picture) : NULL;
            } else {
                $attempter = Inspector::where('email', $request->email)->first();
                if (!$attempter)
                    //Audit Start
                    $auditData = array('action_type' => '2', 'description' => 'API: Guest Insert Email Id - ' . $request->email . ' for login as a inspector,but email does not exist', 'device' => 'Mobile API', 'user_type' => '0');
                $this->auditTrail($auditData);
                //Audit End
                return $this->responder->makeResult(false, 1002, []);

                $attempterType = 'INSP';
                $imageUrl = !empty($attempter->picture) ? url('public/images/inspectors/' . $attempter->inspector_id . '/picture/' . $attempter->picture) : NULL;
            }

            if (!Hash::check($request->password, $attempter->password))
                //Audit Start
                $auditData = array('action_type' => '2', 'description' => 'API: Guest Insert Email Id - ' . $request->email . ' for login,but password does not match', 'device' => 'Mobile API', 'user_type' => '0');
            $this->auditTrail($auditData);
            //Audit End
            return $this->responder->makeResult(false, 1003, []);

            $token = $this->authenticator->generateAuthToken($attempter->id, $attempterType);
            $response = [
                'auth_token' => $token,
                'user' => [
                    'id' => $attempter->id,
                    'type' => $attempterType,
                    'name' => $attempter->name,
                    'email' => $attempter->email,
                    'phone' => $attempter->phone,
                    'image' => $imageUrl
                ]
            ];
            //Audit Start
            $auditData = array('action_type' => '2', 'description' => 'API: Guest Insert Email Id - ' . $request->email . ' for login,Successfully attempt', 'device' => 'Mobile API', 'user_type' => '0');
            $this->auditTrail($auditData);
            //Audit End 
            return $this->responder->makeResult(true, 1000, $response);
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }

    public function beneficiarylogin(Request $request)
    {
        $userType = $request->is('*/beneficiary/*') ? true : false;
        try {
            $attempter;
            $attempterType;

            if ($userType) {

                $attempter = Otp::join('beneficiary', 'beneficiary.contact_number', 'otps.otp_title')->where('otps.otp_title', $request->contact_number)->where('beneficiary.otp', $request->otp)->where('otps.otp', $request->otp)->where('otps.otp_type', 'BL')->orderBy('otps.generated_at', 'desc')->first();

                if (!$attempter) {
                    $auditData = array('action_type' => '2', 'description' => 'API: User insert mobile no - ' . $request->contact_number . ' and  OTP - ' . $request->otp . ' for login as a beneficiary, does not match', 'device' => 'Mobile API', 'user_type' => '0');
                    $this->auditTrail($auditData);
                    return $this->responder->makeResult(false, 1031, []);
                } else {
                    $generated_at = $attempter->generated_at;
                    $current_time = strtotime(date('Y-m-d H:i:s'));
                    $newDate = date('Y-m-d H:i:s', strtotime(
                        $generated_at . ' +5 minutes'
                    ));
                    $newDatetime = strtotime($newDate);
                    if ($current_time > $newDatetime) {
                        return $this->responder->makeResult(false, 1090, []);
                    }
                    $beneficiary = Beneficiary::where('contact_number', $request->contact_number)->first();
                    if (!$beneficiary) {
                        $auditData = array('action_type' => '2', 'description' => 'API: User insert mobile no - ' . $request->contact_number . ' for login,but failed, does not exist', 'device' => 'Mobile API', 'user_type' => '0');
                        $this->auditTrail($auditData);
                        return $this->responder->makeResult(false, 10021, []);
                    }


                    $attempterType = 'BENEFICIARY';
                    $token = $this->authenticator->generateAuthToken($attempter->id, $attempterType);
                    $response = [
                        'auth_token' => $token,
                        'user' => [
                            'id' => $beneficiary->id,
                            'type' => $attempterType,
                            'name' => $beneficiary->name,
                            'email' => $beneficiary->email,
                            'phone' => $beneficiary->contact_number
                        ]
                    ];

                    $auditData = array('action_type' => '2', 'description' => 'API: User insert mobile no - ' . $request->contact_number . ' for login,Successfully attempt', 'device' => 'Mobile API', 'user_type' => '6');
                    $this->auditTrail($auditData);
                    return $this->responder->makeResult(true, 1000, $response);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }



    public function logout(Request $request)
    {
        try {
            if ($this->authenticator->logoutSession($request->header('authorizationtoken'))) {
                $auditData = array('action_type' => '2', 'description' => 'API: user id' . $request->header('user_id') . '  Logout Successfully', 'device' => 'Mobile API', 'user_id' => $request->header('user_id'), 'user_type' => '1');
                $this->auditTrail($auditData);
                return $this->responder->makeResult(true, 1025, []);
            } else {
                return $this->responder->makeResult(true, 1026, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }

    public function opts(Request $request)
    {

        $userType = $request->is('*/beneficiary/*') ? true : false;

        $validator = $this->regValidation($request);
        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $beneficiary;
            $attempterType;
            if ($userType) {
                $datetime = date('Y-m-d H:i:s');
                $newDate = date('Y-m-d H:i:s', strtotime($datetime . ' +15 minutes'));
                $phone = $request->contact_number;
                //$email=$request->email;
                $beneficiary = Beneficiary::where('contact_number', $request->contact_number)->first();
                if ($beneficiary) {
                    return $this->responder->makeResult(false, 1029, []);
                } else {
                    Otp::where('otp_title', $phone)->delete();
                    //$otpPhone=rand(100000,999999);
                    $otp = rand(100000, 999999);
                    $otpDataPhone = new Otp();
                    $otpDataPhone->otp_title = $phone;
                    $otpDataPhone->otp = $otp;
                    $otpDataPhone->generated_at = $datetime;
                    $otpDataPhone->otp_type = 'NBRL';
                    $otpDataPhone->save();
                    if ($otpDataPhone) {
                        //// audit trails
                        $massege = "API: Guest(Sent otp on mobile no " . $otp . ") for beneficiary registration.";
                        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
                        $this->auditTrail($auditData);
                    }
                    $response = [
                        'otp' => $otp,
                        'data' => [
                            'name' => $request->name,
                            'contact_number' => $request->contact_number,
                            'email' => $request->email,
                            'state_id' => $request->state_id,
                            'district_id' => $request->district_id
                        ]
                    ];
                    //// audit trails
                    $massege = "API:Sent otp on mobile no " . $phone . " for beneficiary registration.";
                    $auditData = array('action_type' => '1', 'description' => $massege, 'device' => 'Mobile API', 'user_type' => '0');
                    $this->auditTrail($auditData);

                    return $this->responder->makeResult(true, 1030, $response);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }

    public function regValidation($request)
    {
        $messages = array(
            'name.required' => " Name is required",
            'contact_number.required' => "Mobile no. is required",
            'contact_number.unique' => "For this mobile number, registraion process is already exist",
            'state_id.required' => "State is required",
            'state_id.exists' => "State does not exists in our database",
            'district_id.required' => " District is required",
            'district_id.exists' => "District does not exists in our database",
        );
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'contact_number' => 'required|numeric|digits:10|unique:beneficiary',
            'email' => 'nullable|email',
            'state_id' => 'required|exists:states,code',
            'district_id' => 'required|exists:districts,code',
        ], $messages);
        return $validator;
    }

    public function userRegistration(Request $request)
    {
        $userType = $request->is('*/beneficiary/*') ? true : false;
        $validator = $this->regValidation($request);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());
        try {
            $beneficiary;
            $attempterType;
            if ($userType) {
                $datetime = date('Y-m-d H:i:s');
                $newDate = date('Y-m-d H:i:s', strtotime($datetime . ' +15 minutes'));
                $name = $request->name;
                $contact_number = $request->contact_number;
                $email = $request->email ?? '';
                $state_id = $request->state_id;
                $district_id = $request->district_id;
                $password = Hash::make('123456');
                $otp = $request->otp;
                $beneficiary = Beneficiary::where('contact_number', $contact_number)->first();
                if ($beneficiary) {
                    $auditData = array('action_type' => '2', 'description' => 'API: Guest insert mobile no - ' . $request->contact_number . ' for registration,but its already exist', 'device' => 'Mobile API', 'user_type' => '0');
                    return $this->responder->makeResult(false, 1029, []);
                } else {

                    $data = Otp::where('otp_title', $contact_number)->where('otp', $otp)->first();
                    if ($data) {
                        $user = new Beneficiary();
                        $user->name = $name;
                        $user->contact_number = $contact_number;
                        $user->email = $email;
                        $user->password = $password;
                        $user->state_id = $state_id;
                        $user->district_id = $district_id;
                        $user->save();

                        //notification 
                        $message = $name . ' New Benificiary is registered.';
                        $data = Mnre::select('id')->where('email', 'devadmin@gmail.com')->get();
                        //notification_message,from_user_id,from_user_type,to_user_id,to_user_type,notification_type
                        foreach ($data as $value) {
                            Notification::notifications($message, $user->id, '6', $value->id, '1', '1');
                        }

                        // ---------send sms --------------------------------------
                        $template_id = 1107175076007715550;
                        $message= "Your registration is successful for biogas plant. Please log in to submit your application. MNRE-GOI";
                        $resMsg = $this->sms_dlt($contact_number, $message, $template_id);

                        $attempterType = 'BENEFICIARY';
                        $token = $this->authenticator->generateAuthToken($user->id, $attempterType);
                        $auditData = array('action_type' => '2', 'description' => 'API: User insert data for beneficiary registration,Successfully attempt', 'device' => 'Mobile API', 'user_type' => '0');
                        $this->auditTrail($auditData);
                        $response = [
                            'auth_token' => $token,
                            'user' => [
                                'id' => $user->id,
                                'type' => $attempterType,
                                'name' => $name,
                                'email' => $email,
                                'phone' => $contact_number
                            ]
                        ];
                        return $this->responder->makeResult(false, 1032, $response);
                    } else {
                        //// audit trails
                        $massege = "API: Guest(Sent otp wrong otp " . $otp . ") for beneficiary registration.";
                        $auditData = array('action_type' => '2', 'description' => $massege, 'user_type' => '0');
                        $this->auditTrail($auditData);
                        $response = [
                            'otp' => $otp
                        ];
                        return $this->responder->makeResult(false, 1031, $response);
                    }
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }

    public function beneficiaryotp(Request $request)
    {
        $userType = $request->is('*/beneficiary/*') ? true : false;

        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|numeric|digits:10',
        ]);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $beneficiary;
            $attempterType;
            if ($userType) {
                $datetime = date('Y-m-d H:i:s');
                //$newDate = date('Y-m-d H:i:s', strtotime($datetime . ' +15 minutes'));
                $phone = $request->contact_number;
                $beneficiary = Beneficiary::where('contact_number', $phone)->first();
                if ($beneficiary) {

                    // $otp = rand(100000, 999999);
                    // $otp = $this->generateOtpUppercase();
                    $otp = 'ABC123';

                    $template_id =  "1107174970822207626";

                    $message = "Your OTP for verifying the biogas plant application or registration is $otp. Please do not share this OTP with anyone. It is valid for 10 minutes. Thank you , Ministry of New and Renewable Energy, Govt. of India.";

                    $updateOTPBeneficiary = Beneficiary::find($beneficiary->id);
                    $updateOTPBeneficiary->otp = $otp;
                    $updateOTPBeneficiary->save();
                    $otpDataPhone = new Otp();
                    $otpDataPhone->otp_title = $phone;
                    $otpDataPhone->otp = $otp;
                    $otpDataPhone->generated_at = $datetime;
                    $otpDataPhone->otp_type = 'BL';
                    $otpDataPhone->save();

                    // $resMsg = $this->sms_dlt($phone, $message, $template_id);
                    $resMsg = true;
                    if ($resMsg == true) {
                        $response = [
                            'message' => $resMsg
                        ];
                        // audit trails
                        $auditData = array('action_type' => '2', 'description' => 'API: Guest insert mobile no - ' . $request->contact_number . ' for OTP,successfully got OTP', 'device' => 'Mobile API', 'user_type' => '0');
                        $this->auditTrail($auditData);

                        return $this->responder->makeResult(true, 1030, $response);
                    } elseif ($resMsg == false) {
                        $response = [
                            'message' => $resMsg
                        ];
                        return $this->responder->makeResult(false, 1067, $response);
                    } else {
                        $response = [
                            'message' => $resMsg
                        ];
                    }
                    //

                    return $this->responder->makeResult(true, 1030, $response);
                } else {
                    //// audit trails
                    $auditData = array('action_type' => '2', 'description' => 'API: Guest insert mobile no - ' . $request->contact_number . ' for OTP,but mobile number does not exist', 'device' => 'Mobile API', 'user_type' => '0');
                    $this->auditTrail($auditData);
                    return $this->responder->makeResult(false, 1041, []);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }


    public function installerotp(Request $request)
    {
        $userType = $request->is('*/installer/*') ? true : false;

        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|numeric|digits:10',
        ], ['contact_number.exists' => 'Credentials not valid']);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $installer;
            $attempterType;
            if ($userType) {
                $datetime = date('Y-m-d H:i:s');
                $contact_number = $request->contact_number;
                $installer = Installer::where('phone', $contact_number)->where('blacklist', 1)->first();
                if ($installer) {

                    $otp = $this->generateOtpUppercase();

                    // $otp = rand(100000, 999999);
                    //  $otp = 123456;
                    $otp = 'ABC123';

                    $template_id =  "1107174970822207626";
                    // $message = "Your OTP for verifying the biogas plant application or registration is $otp. Please do not share this OTP with anyone. It is valid for 10 minutes. Thank you, Ministry of New and Renewable Energy, Govt. of India.";
                    $message = "Your OTP for verifying the biogas plant application or registration is $otp. Please do not share this OTP with anyone. It is valid for 10 minutes. Thank you , Ministry of New and Renewable Energy, Govt. of India.";

                    // $message= "Your+OTP+for+verifying+the+biogas+plant+application+or+registration+is+$otp.+Please+do+not+share+this+OTP+with+anyone.+It+is+valid+for+10+minutes.+Thank+you,+Ministry+of+New+and+Renewable+Energy,+Govt.+of+India.";

                    $updateOTPInstaller = Installer::find($installer->id);
                    $updateOTPInstaller->otp = $otp;
                    $updateOTPInstaller->save();
                    $otpDataPhone = new Otp();
                    $otpDataPhone->otp_title = $contact_number;
                    $otpDataPhone->otp = $otp;
                    $otpDataPhone->generated_at = $datetime;
                    $otpDataPhone->otp_type = 'INSTL';
                    $otpDataPhone->save();

                    // $resMsg = $this->sms_dlt($contact_number, $message, $template_id);
                    $resMsg = true;

                    if ($resMsg == true) {
                        $response = [
                            'message' => $resMsg
                        ];
                        return $this->responder->makeResult(true, 1030, $response);
                    } elseif ($resMsg == false) {
                        $response = [
                            'message' => $resMsg
                        ];
                        return $this->responder->makeResult(false, 1067, $response);
                    } else {
                        $response = [
                            'message' => $resMsg
                        ];
                    }
                } else {
                    return $this->responder->makeResult(false, 1094, []);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }

    public function installerlogin(Request $request)
    {
        $userType = $request->is('*/installer/*') ? true : false;

        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|numeric|digits:10',
            // 'password' => 'required',
            'otp' => 'required',
        ]);
        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $attempter;
            $attempterType;
            if ($userType) {
                $attempterType = 'INSTALLER';
                $contact_number = $request->contact_number;
                $otp = $request->otp;
                // return $otp;
                $otpType = 'INSTL';
                $attempter = Installer::where('phone', $contact_number)->first();
                // return $attempter->id;
                if ($attempter) {
                    // if (!(Hash::check($request->password, $attempter->password))) {
                    //     $auditData = array('action_type' => '2', 'description' => 'API: User insert password to  ' . $request->email . ' for installer login,but password does not match', 'device'=>'Mobile API','user_type' => '0');
                    //     $this->auditTrail($auditData);
                    //     return $this->responder->makeResult(false, 1055, []);
                    // }else {
                    $otpsData = Otp::select('otps.generated_at', 'otps.otp')->join('installers', 'installers.phone', 'otps.otp_title')->where('otps.otp_title', $contact_number)->where('installers.otp', $otp)->where('otps.otp', $otp)->where('otps.otp_type', $otpType)->orderBy('otps.generated_at', 'desc')->first();
                    // return $otpsData;
                    if ($otpsData) {
                        $generated_at = $otpsData->generated_at;
                        $current_time = strtotime(date('Y-m-d H:i:s'));
                        $newDate = date('Y-m-d H:i:s', strtotime(
                            $generated_at . ' +5 minutes'
                        ));
                        $newDatetime = strtotime($newDate);
                        if ($current_time > $newDatetime) {
                            return $this->responder->makeResult(true, 1090, []);
                        }
                    } else {
                        return $this->responder->makeResult(true, 1031, []);
                    }
                    $auditData = array('action_type' => '2', 'description' => 'API: User  insert password to   ' . $request->contact_number . ' for installer login, password match, Successfully attempt', 'device' => 'Mobile API', 'user_type' => '0');
                    $token = $this->authenticator->generateAuthToken($attempter->id, $attempterType);
                    $this->auditTrail($auditData);
                    $response = [
                        'auth_token' => $token,
                        'user' => [
                            'id' => $attempter->id,
                            'type' => $attempterType,
                            'name' => $attempter->name,
                            'email' => $attempter->email,
                            'phone' => $attempter->phone
                        ]
                    ];
                    return $this->responder->makeResult(true, 1000, $response);
                    // }
                } else {
                    return $this->responder->makeResult(false, 1002, []);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }


    public function inspectorotp(Request $request)
    {
        $userType = $request->is('*/inspector/*') ? true : false;
        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|numeric|digits:10',
        ], ['contact_number.exists' => 'Credentials not valid']);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());

        try {
            $inspector;
            $attempterType;
            if ($userType) {
                $datetime = date('Y-m-d H:i:s');
                $contact_number = $request->contact_number;
                $inspector = Inspector::where('phone', $contact_number)->where('blacklist', 1)->first();
                if ($inspector) {
                    // $otp = 123456;
                    // $otp = rand(100000, 999999);
                    // $otp = $this->generateOtpUppercase();
                    $otp = 'ABC123';

                    $template_id =  "1107174970822207626";

                    $message = "Your OTP for verifying the biogas plant application or registration is $otp. Please do not share this OTP with anyone. It is valid for 10 minutes. Thank you , Ministry of New and Renewable Energy, Govt. of India.";

                    $updateOTPInstaller = Inspector::find($inspector->id);
                    $updateOTPInstaller->otp = $otp;
                    $updateOTPInstaller->save();
                    $otpDataPhone = new Otp();
                    $otpDataPhone->otp_title = $contact_number;
                    $otpDataPhone->otp = $otp;
                    $otpDataPhone->generated_at = $datetime;
                    $otpDataPhone->otp_type = 'INSPL';
                    $otpDataPhone->save();


                    // $resMsg = $this->sms_dlt($contact_number, $message, $template_id);
                    $resMsg = true;

                    if ($resMsg == true) {
                        $response = [
                            'message' => $resMsg
                        ];
                        return $this->responder->makeResult(true, 1030, $response);
                    } elseif ($resMsg == false) {
                        $response = [
                            'message' => $resMsg
                        ];
                        return $this->responder->makeResult(false, 1067, $response);
                    } else {
                        $response = [
                            'message' => $resMsg
                        ];
                    }
                } else {
                    return $this->responder->makeResult(false, 1094, []);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }

    public function inspectorlogin(Request $request)
    {
        $userType = $request->is('*/inspector/*') ? true : false;

        $validator = Validator::make($request->all(), [
            'contact_number' => 'required|numeric|digits:10',
            // 'password' => 'required',
            'otp' => 'required',
        ]);
        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());
        try {
            $attempter;
            $attempterType;
            if ($userType) {
                $attempterType = 'INSPECTOR';
                $contact_number = $request->contact_number;
                $otp = $request->otp;
                $otpType = 'INSPL';
                $attempter = Inspector::where('phone', $request->contact_number)->first();
                if ($attempter) {
                    // if (!(Hash::check($request->password, $attempter->password))) {
                    //     $auditData = array('action_type' => '2', 'description' => 'API: User insert password to  ' . $request->email . ' for inspector login,but password does not match','device'=>'Mobile API','user_type' => '0');
                    //     $this->auditTrail($auditData);
                    //     return $this->responder->makeResult(false, 1055, []);
                    // } else {

                    $otpsData = Otp::select('otps.generated_at')->join('inspectors', 'inspectors.phone', 'otps.otp_title')->where('otps.otp_title', $contact_number)->where('inspectors.otp', $otp)->where('otps.otp', $otp)->where('otps.otp_type', $otpType)->orderBy('otps.generated_at', 'desc')->first();
                    if ($otpsData) {
                        $generated_at = $otpsData->generated_at;
                        $current_time = strtotime(date('Y-m-d H:i:s'));
                        $newDate = date('Y-m-d H:i:s', strtotime(
                            $generated_at . ' +5 minutes'
                        ));
                        $newDatetime = strtotime($newDate);
                        if ($current_time > $newDatetime) {
                            return $this->responder->makeResult(true, 1090, []);
                        }
                    } else {
                        return $this->responder->makeResult(true, 1031, []);
                    }

                    $auditData = array('action_type' => '2', 'description' => 'API: User  insert password to   ' . $request->contact_number . ' for inspector login, password match, Successfully attempt', 'device' => 'Mobile API', 'user_type' => '0');
                    $this->auditTrail($auditData);
                    $token = $this->authenticator->generateAuthToken($attempter->id, $attempterType);

                    $response = [
                        'auth_token' => $token,
                        'user' => [
                            'id' => $attempter->id,
                            'type' => $attempterType,
                            'name' => $attempter->name,
                            'email' => $attempter->email,
                            'phone' => $attempter->phone
                        ]
                    ];
                    return $this->responder->makeResult(true, 1000, $response);
                    // }
                } else {
                    return $this->responder->makeResult(false, 1002, []);
                }
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, []);
        }
    }
    public function forgotPassword(Request $request)
    { {
            $validator = Validator::make($request->all(), [
                'user_type' => 'required|in:4,5',
                'email' => 'required|email|regex:/^[a-zA-Z0-9.-]+@\w+([\.-]?\w+)*(\.\w{2,3})+$/',
            ], [
                'user_type' => 'Please select user type',
                'email.regex' => 'email extention should be 2 to 3 characters only',
            ]);

            if ($validator->fails())
                return $this->responder->makeResult(true, 1007, $validator->errors());

            try {
                $user_type = $request->input('user_type');
                $email = $request->input('email');
                if ($user_type == 4) {
                    $data = Installer::where('email', $email)->first();
                    $otpType = 'FINST';
                } elseif ($user_type == 5) {
                    $data = Inspector::where('email', $email)->first();
                    $otpType = 'FINSP';
                } else {
                    $data = '';
                }
                if ($data) {
                    // if($data->blacklist==0)
                    // {

                    // }

                    $data = Installer::where('email', $email)->first();
                    $datetime = date('Y-m-d H:i:s');
                    // $otp = rand(100000, 999999);
                    $otp = '123456';
                    $otpDataPhone = new Otp();
                    $otpDataPhone->otp_title = $email;
                    $otpDataPhone->otp = $otp;
                    $otpDataPhone->generated_at = $datetime;
                    $otpDataPhone->otp_type = $otpType;
                    $otpDataPhone->save();
                    //$this->emailSmsNotifications->notifyOTP($email,$otp,$otpType);
                    return $this->responder->makeResult(true, 1088, []);
                } else {
                    return $this->responder->makeResult(true, 1002, []);
                }
            } catch (\Exception $e) {
                return $this->responder->makeResult(false, 1001, []);
            }
        }
    }
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_type' => 'required|in:4,5',
            'otp' => 'required|digits:6',
            'email' => 'required|email|regex:/^[a-zA-Z0-9.-]+@\w+([\.-]?\w+)*(\.\w{2,3})+$/',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        ], [
            'user_type' => 'Please select user type',
            'email.regex' => 'email extention should be 2 to 3 characters only',
        ]);

        if ($validator->fails())
            return $this->responder->makeResult(true, 1007, $validator->errors());


        try {
            $user_type = $request->input('user_type');
            $email = $request->input('email');
            $otp = $request->input('otp');
            $password = $request->input('password');
            $confirmPassword = $request->input('confirmPassword');

            if (!$this->passwordPolicyTest($password)) {
                return $this->responder->makeResult(false, 1092, []);
            }



            if ($user_type == 4) {
                $data = Installer::where('email', $email)->first();
                $otpType = 'FINST';
                $user = 'installer';
            } elseif ($user_type == 5) {
                $data = Inspector::where('email', $email)->first();
                $otpType = 'FINSP';
                $user = 'inspector';
            } else {
                $data = '';
            }
            if ($data) {
                $histories = PasswordHistoryLog::select('password')->where('user_id', $data->id)->where('user_type', $user)->get();
                foreach ($histories as $history) {
                    if ((Hash::check($password, $history->password))) {
                        return $this->responder->makeResult(false, 1093, []);
                    }
                }

                $otpsData = Otp::where('otp_title', $email)->where('otp', $otp)->where('otp_type', $otpType)->orderBy('generated_at', 'desc')->first();
                if ($otpsData) {
                    $generated_at = $otpsData->generated_at;
                    $current_time = strtotime(date('Y-m-d H:i:s'));
                    $newDate = date('Y-m-d H:i:s', strtotime(
                        $generated_at . ' +5 minutes'
                    ));
                    $newDatetime = strtotime($newDate);
                    if ($current_time < $newDatetime) {
                        //update password
                        if ($user_type == 4) {
                            $update = Installer::find($data->id);
                            $update->password = Hash::make($password);
                            $update->save();
                        } elseif ($user_type == 5) {
                            $update = Inspector::find($data->id);
                            $update->password = Hash::make($password);
                            $update->save();
                        }
                        $passwordLog = new PasswordHistoryLog();
                        $passwordLog->user_type = $user;
                        $passwordLog->user_id = $data->id;
                        $passwordLog->password = Hash::make($password);
                        $passwordLog->created_by = $data->id;
                        $passwordLog->save();
                    } else {
                        // time expire
                        return $this->responder->makeResult(true, 1090, []);
                    }
                } else {
                    //incorrect otp
                    return $this->responder->makeResult(true, 1031, []);
                }
                return $this->responder->makeResult(true, 1091, []);
            } else {
                return $this->responder->makeResult(true, 1002, []);
            }
        } catch (\Exception $e) {
            return $this->responder->makeResult(false, 1001, $e->getMessage());
        }
    }


    // --------sms otp------------------------------------------------------------------------

    public function sms_otp($mobile, $message)
    {
        //$message .= "\nGCRT Division , MNRE , New Delhi";
        $message = urlencode($message);
        $ch = curl_init();
        // $URL="164.100.14.211/failsafe/HttpLink?";
        $URL = "https://smsgw.sms.gov.in/failsafe/HttpLink?";
        // Set URL to URL variable
        curl_setopt($ch, CURLOPT_URL, $URL);
        // Set URL HTTPS post to 1
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        $num = "91" . $mobile;
        $dest = urlencode($num);
        //Set URL HTTPS post field values
        curl_setopt($ch, CURLOPT_POSTFIELDS, "username=bgmnre.otp@nic.in&pin=nCghATRg&message=" . $message . "&mnumber=" . $dest . "&signature=BGMNRE");
        //Set URL return value to True to return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT_MS, 10000);

        // The URL session is executed and passed to the browser
        $curl_output = curl_exec($ch);

        //echo $curl_output;
        if (curl_errno($ch)) {
            // $this->audit2(1,2,'SMS OTP','SMS OTP failed to sent message to '.$mobile.' Error:' . curl_error($ch));
            $auditData = array('action_type' => '3', 'description' => 'SMS OTP failed to sent message to ' . $mobile . ' Error:' . curl_error($ch), 'user_type' => '1');
            $this->auditTrail($auditData);
            return curl_error($ch);
        }

        curl_close($ch);

        $auditData = array('action_type' => '3', 'description' => 'SMS OTP sent to ' . $mobile . ' successfully', 'user_type' => '1');
        $this->auditTrail($auditData);
        // $this->auditTrail(0,'SMS OTP','SMS OTP sent to '.$mobile.' successfully');
        return true;
    }

   
}
