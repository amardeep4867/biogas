<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\State;
use App\Models\Village;
use App\Traits\General;
use App\Models\Consumer;
use App\Models\SubDistrict;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Mail, File, Session;

class HomeController extends Controller
{
    use General;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        //$content =['scheme_code'=>'AD990'];
        //  $url = "https://api.dbtbharat.gov.in/central-scheme/getdate";  

        // $content=json_encode($content);

        // $curl = curl_init($url);
        // curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        // curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        // curl_setopt($curl, CURLOPT_HEADER, false);
        // curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json"));
        //  curl_setopt($curl, CURLOPT_POST, true);
        //  curl_setopt($curl, CURLOPT_POSTFIELDS, $content);

        // $json_response = curl_exec($curl);
        // var_dump(curl_error($curl));exit;
        // echo "<pre>";
        // print_r(json_decode($json_response));exit;

        //$key = "a6c6814c0db6094e697a0cc50ad64f59";  //Key file
        //$method = 'aes-256-cbc';
        //   $data_de = base64_decode($json_response);
        //   print_r($data_de);
        //   die;

        $beneficiaryCount = Beneficiary::count();
                    // echo $beneficiaryCount;
        $subsidyDisbursed = Consumer::where('status','6')
            ->where('inspector_status','10')
            ->where('is_verified','2')
            ->where('is_subsidy','1')
            ->count();


        //Audit Start//
        $massege = 'Guest User view home page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
         return view('frontend.home',compact('beneficiaryCount','subsidyDisbursed'));
    }
    public function howItWorks()
    {
        //Audit Start//
        $massege = 'Guest User view how It Works page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.howItWorks');
    }
    public function aboutTheProgrammes()
    {
        //Audit Start//
        $massege = 'Guest User view about the programmes page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.aboutTheProgrammes');
    }
    public function downloads()
    {
        //Audit Start//
        $massege = 'Guest User view downloads page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.downloads');
    }

    public function helpDesk()
    {
        //Audit Start//
        $massege = 'Guest User view helpDesk page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.helpDesk');
    }
    public function faqs()
    {
        //Audit Start//
        $massege = 'Guest User view faqs page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.faqs');
    }
    public function privacyPolicy()
    {
        //Audit Start//
        $massege = 'Guest User view privacy policy page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.privacyPolicy');
    }
    public function termsOfUse()
    {
        //Audit Start//
        $massege = 'Guest User view terms of use page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.termsOfUse');
    }

    public function contactUs()
    {
        //Audit Start//
        $massege = 'Guest User view contact us page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.contactUs');
    }

    public function sandeshapp()
    {
        //Audit Start//
        $massege = 'Guest User view sandes page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.sandes');
    }


    public function feedback(Request $request)

    {

        if ($request->isMethod('get')) {
            //Audit Start//
            $massege = 'Guest User view feedback page';
            $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
            $this->auditTrail($auditData);
            //Audit End//
            return view('frontend.feedback');
        } elseif ($request->isMethod('post')) {

            $validatedData = $request->validate(
                [
                    'name' => 'required|regex:/^[a-zA-Z ]+$/u',
                    'contact_no' => 'required|max:10|min:10',
                    'email' => 'required|email',
                    'type' => 'required|integer|gt:0|lt:4',
                    'message' => 'required|regex:/^[a-zA-Z.,_ ]+$/u',
                    'captcha' => 'required|captcha',
                ],
                [
                    'type.gt' => 'Please Select Valid Type',
                    'type.lt' => 'Please Select Valid Type',
                    'captcha.captcha' => 'Invalid captcha',
                ]
            );
            try {

                $name = $request->name;
                $contact_no = $request->contact_no;
                $email = $request->email;
                $type = $request->type;
                $message = $request->message;

                $data = new Feedback();
                $data->name = $name;
                $data->contact_no = $contact_no;
                $data->email = $email;
                $data->type = $type;
                $data->message = $message;
                $data->create_by = 1;
                $isSaved = $data->save();
                if ($isSaved) {
                    // if($email!="")
                    // {
                    //     $to_email='sanjeevkustwar@gmail.com';
                    //     $this->sendMail('feedbackuser', ['name' => $name,'contact_no' => $contact_no,'email' => $email,'type' => $type,'message' => $message,'subject' => "Feedback from Guest"], $to_email, 'Biogas Feedback');
                    // }  

                    //Audit Start//
                    $massege = 'Guest User Inserted feedback';
                    $auditData = array('action_type' => '2', 'description' => $massege, 'user_type' => '0');
                    $this->auditTrail($auditData);
                    //Audit End//



                    return redirect()->back()->with('status', 'Thank you for contacting, we will contact very soon');
                }
            } catch (\Throwable $th) { // throwable class hai catch ki
                return redirect()->back()->with("error", "Server Error !" . $th->getMessage());
            }
        }
    }
    public function SNALogIn()
    {
        //Audit Start//
        $massege = 'Guest User View SNA Login Page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//

        return view('sna-login');
    }
    public function gallery()
    {
        //Audit Start//
        $massege = 'Guest User view gallery page';
        $auditData = array('action_type' => '1', 'description' => $massege, 'user_type' => '0');
        $this->auditTrail($auditData);
        //Audit End//
        return view('frontend.gallery');
    }
}
