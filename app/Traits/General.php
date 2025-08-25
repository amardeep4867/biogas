<?php
namespace App\Traits;

use Carbon\Carbon;
use App\Models\State;
use App\Models\AuditTrail;
use App\Models\ConsumerLog;
use App\Models\Installer;
use App\Models\Inspector;
use App\Models\MediumPlantBelowLog;
use App\Models\MediumBiogasPlantAbove10KWLog;
use App\Models\SiaStateMapping;
use DB, File, Mail, Log, Auth;
use Illuminate\Support\Facades\Storage;

trait General
{
    public function log($message, $data)
    {
        Log::info($message." ".$data);
        Log::info("****************************************************************************************************");
    }
    public function generateRandomString($length = 20)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return strtotime("now").$randomString;
    }
    public function generateRandomStringPassword($length = 20)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
    public function print($array=null)
    {
        echo "<pre>";print_r($array);die;
    }

    public function execSP($SP, $params)
    {
        $data = json_decode(json_encode(DB::select('CALL '.$SP, $params)), true);
        return $data;
    }

    public function sendMail($emailFile, $data, $email, $subject,$files=array())
    {
         
        $data['mail_to'] = $email;
        $data['subject'] = $subject;
        $data['app_code'] = !empty($app_code) ? $app_code : NULL;
        Mail::send('emails.'.$emailFile, $data, function($mail) use ($data,$files) {
            $mail->to($data['mail_to'])
                    ->subject($data['subject']);
                    if(count($files)){
                   foreach ($files as $file){
                        $mail->attach($file);
                    }  
                }
            $mail->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });
    }

    public function sendSms($message, $number)
    {
        $message = rawurlencode($message);
        $server = env('SMS_SERVER');
        $username = env('SMS_USERNAME');
        $pin = rawurlencode(env('SMS_PIN'));
        $signature = env('SMS_SIGNATURE');

        $url = 'https://'.$server.'/failsafe/HttpLink?username='.$username.'&pin='.$pin.'&message='.$message.'&mnumber=91'.$number.'&signature='.$signature;

        $connection = curl_init();

        curl_setopt($connection, CURLOPT_URL, $url);
        curl_setopt($connection, CURLOPT_SSL_VERIFYHOST, FALSE);
        curl_setopt($connection, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($connection, CURLOPT_RETURNTRANSFER, TRUE);
        $data = curl_exec($connection);
        curl_close($connection);

        if($data)
            return TRUE;
        else
            return FALSE;
    }

    public function passwordPolicyTest($string)
    {
        if(
            preg_match('/(?=[A-Z][^A-Z]*)/', $string) && // Atleast 2 uppercase
            preg_match('/(?=[a-z][^a-z]*)/', $string) && // Atleast 1 lowercase
            preg_match('/(?=[0-9][^0-9]*)/', $string) && // Atleast 1 digit
            preg_match('/(?=[\x20-\x2F\x3A-\x40\x5B-\x60\x7B-\x7E\x80-\xFF][^\x20-\x2F\x3A-\x40\x5B-\x60\x7B-\x7E\x80-\xFF]*)/', $string) // Atleast 2 special characters
        )
            return TRUE;
        else
            return FALSE;
    }

    public function uploadFile($file, $dir_path, $withDate = '')
    { 
        $imagename = $this->generateRandomString().'.'.$file->getClientOriginalExtension();
        Storage::disk('filestore')->putFileAs($dir_path, $file, $imagename);
        return empty($withDate) ? ['name' => $imagename, 'date' => date('Y-m-d')] : $imagename;
    }

    public function generateIdForStakeholders($prefix, $stateCode)
    {
        $state = State::where('code', $stateCode)->value('short_name');
        return $prefix.'-'.$state.'-'.date('Ymd').'-'.rand(10,100);
    }
    //Added By Ekta Mewade on 13 July 2022, 9:51 AM
    function sendSandesOTP($message,$mobile){
        //return array("status" => "error","message" => 'Test Function');
        //return array("status" => "success","message" => 'OTP message has been sent. Please check the Sandes App in the mobile.');
        $message= urlencode($message);
        $agent='Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.36';
        $url='http://localhost:8021/send?receiverid='.$mobile.'&msg='.$message .'';
        $ch = curl_init();
        curl_setopt ($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERAGENT, $agent);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HEADER, false); //765abcde98
        $curl_output = curl_exec($ch);
        if(curl_errno($ch))
        {
            $status = array("status" => "error","message" => 'Sandes OTP failed to sent message to '.$mobile.' Error:' . curl_error($ch));
        }
        
        curl_close($ch);
        $output = json_decode($curl_output, true);
        if($output['status'] == "success"){
            $status = array("status" => "success","message" => 'OTP message has been sent. Please check the Sandes App in the mobile.');
        }else if($output['status'] == "error"){
            if($output['code'] == "GEN016"){ 
                $status = array("status" => "error","message" => 'Message could not be sent as User is not registered in the Sandes Mobile App. Kindly installed Sandes App in the mobile.');
            }else{
                $status = array("status" => "success","message" => $output['message']);
            }
        }else{
            $status = array("status" => "success","message" => "Message could not sent. Please contact itsupport-mnre@nic.in");
        }
        return $status;     
    }
    public  function auditTrail($data){        
        $login_user_id = 0;
        $user_id = Auth::id();
        if(!empty($user_id)){  $login_user_id = $user_id; }
        
        if(isset($data['user_id']) && $data['user_id']!='')
        {
            $login_user_id=$data['user_id'];
        }
    
        if(strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== FALSE)
            $browser =  'Internet explorer';
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Edg') !== FALSE) //For Supporting IE 11
            $browser =  'Microsoft Edge';
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Trident') !== FALSE) //For Supporting IE 11
            $browser =  'Internet explorer';
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Firefox') !== FALSE)
            $browser =  'Mozilla Firefox';
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome') !== FALSE)
            $browser =  'Google Chrome';
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Opera Mini') !== FALSE)
            $browser =  "Opera Mini";
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Opera') !== FALSE)
            $browser =  "Opera";
        elseif(strpos($_SERVER['HTTP_USER_AGENT'], 'Safari') !== FALSE)
            $browser =  "Safari";
        else
            $browser =  'Something else';
            
        if(isset($data['device']) && $data['device']=='Mobile API')
        {
            $browser='Mobile APP';
        }

            $auditTrail= new AuditTrail;
            $auditTrail->user_id=$login_user_id;
            $auditTrail->module_name=$_SERVER['REQUEST_URI'];
            $auditTrail->device=$browser;
            $auditTrail->ip_address=$_SERVER['REMOTE_ADDR'];
            $auditTrail->entry_date=date('Y-m-d H:i:s');
            $auditTrail->action_type=$data['action_type'];
            $auditTrail->description=$data['description'];
            $auditTrail->user_type=$data['user_type'];
            $auditTrail->save();
    }
    public function generateOtp(){
        return rand(100000,999999);
    }
    public static function getLastBeneficairyUpdateLogDate($type,$application_id){
        if($type=='small')
        {
             $consumerLog = ConsumerLog::where('user_type','beneficiary')->where('application_id',$application_id)->latest()->first();
             if($consumerLog)
              return  $consumerLog->updated_at;
          else
            return "";
        }
        if($type=='mediumBelow')
        {
             $consumerLog = MediumPlantBelowLog::where('user_type','beneficiary')->where('application_id',$application_id)->latest()->first();
             if($consumerLog)
              return  $consumerLog->updated_at;
          else
            return "";
        }
        if($type=='mediumAbove')
        {
             $consumerLog = MediumBiogasPlantAbove10KWLog::where('user_type','beneficiary')->where('application_id',$application_id)->latest()->first();
              if($consumerLog)
              return  $consumerLog->updated_at;
          else
            return "";
        } 
      
    }
    public static function  installerName($installer_id){
        
      return Installer::where('id',$installer_id)->value('name');
      
    }
    public static function  installerId($installer_id){
        
      return Installer::where('id',$installer_id)->value('installer_id');
      
    }
    public function getSiaState(){
        $user_id=Auth::id();
        $sql = "SELECT GROUP_CONCAT(state_id) AS 'state_id' FROM `sia_state_mapping`  where sia_id = $user_id";
        $data = DB::select($sql);
        return explode(',',$data[0]->state_id);
    }
    public function getInstallerState($id){
        $sql = "SELECT GROUP_CONCAT(state_id) AS 'state_id' FROM `installer_state_mapping`  where installer_id = $id";
        $data = DB::select($sql);
        return explode(',',$data[0]->state_id);
    }
      public function getInspectorState($id){
        $sql = "SELECT GROUP_CONCAT(state_id) AS 'state_id' FROM `inspector_state_mapping`  where inspector_id = $id";
        $data = DB::select($sql);
        return explode(',',$data[0]->state_id);
    }
    public function ConsumerLog($action_type,$application_id,$user_id,$sna_id,$installer_id,$inspector_id){
        $ConsumerLog = new ConsumerLog();
        $ConsumerLog->action=$action_type;
        $ConsumerLog->application_id=$application_id;
        $ConsumerLog->user_id=$user_id;
        $ConsumerLog->sna_id=$sna_id;
        $ConsumerLog->installer_id=$installer_id;
        $ConsumerLog->inspector_id=$inspector_id;
        $ConsumerLog->save();
    }
    public static function  inspectorName($inspector_id){
        
      return Inspector::where('id',$inspector_id)->value('name');
      
    }
    public static function  inspectorId($inspector_id){
        
      return Inspector::where('id',$inspector_id)->value('inspector_id');
      
    }
    public static function totalHit(){
      return AuditTrail::count();
    }
    public static function totalVisitor(){
      return AuditTrail::groupBy('ip_address')->count();
    }
     public static function ConsumerLogDate($action_type,$application_id){
        return $ConsumerLogDate = ConsumerLog::where('action',$action_type)->where('application_id',$application_id)->value('action_date');
    }

    function generateOtpUppercase($length = 6)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $otp;
    }

     public function sms_dlt($mobile, $message, $template_id)
    {

        // return $message;
        // return urlencode($message);
        //$message .= "\nGCRT Division , MNRE , New Delhi";

        $num = "91" . $mobile;
        //   $num = $mobile;
        //   $dest=urlencode($num);

        $dest = $num;

        //   $message= "Your+OTP+for+verifying+the+biogas+plant+application+or+registration+is+123456.+Please+do+not+share+this+OTP+with+anyone.+It+is+valid+for+10+minutes.+Thank+you,+Ministry+of+New+and+Renewable+Energy,+Govt.+of+India.";
        $message = urlencode($message);

        //   return $message;
        $ch = curl_init();
        // $URL="164.100.14.211/failsafe/HttpLink?";
        $URL = "https://smsgw.sms.gov.in/failsafe/MLink?";

        // Set URL to URL variable
        curl_setopt($ch, CURLOPT_URL, $URL);
        // Set URL HTTPS post to 1
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);

        //   $num = "91".$mobile;
        //   $num = $mobile;
        //   $dest=urlencode($num);
        //   $dest=$num;
        //Set URL HTTPS post field values
        //   curl_setopt($ch, CURLOPT_POSTFIELDS,"username=bgmnre.otp@nic.in&pin=nCghATRg&message=".$message."&mnumber=".$dest."&signature=BGMNRE&dlt_entity_id=1301159550852884136&dlt_template_id=".$template_id);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "username=bgmnre.otp&pin=nCghATRg&message=" . $message . "&mnumber=" . $dest . "&signature=BGMNRE&dlt_entity_id=1301159550852884136&dlt_template_id=" . $template_id);

        //Set URL return value to True to return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // The URL session is executed and passed to the browser

        // //   var_dump($curl_output);exit;
        // //   var_dump(curl_error($ch));exit;
        // //   print($curl_output[8]== );
        // //     die;

        $curl_output = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            $auditData = [
                'action_type' => '3',
                'description' => 'SMS OTP failed to send message to ' . $mobile . '. Error: ' . $error,
                'user_type' => '1'
            ];
            $this->auditTrail($auditData);
            curl_close($ch);
            return $error;
        }

        curl_close($ch);

        // Parse and evaluate response
        if (strpos($curl_output, 'Accepted') !== false && strpos($curl_output, 'code=API000') !== false) {
            // Success
            $auditData = [
                'action_type' => '3',
                'description' => 'SMS OTP sent to ' . $mobile . ' successfully',
                'user_type' => '1'
            ];
            $this->auditTrail($auditData);
            return true;
        } else {
            // Error or rejection
            $auditData = [
                'action_type' => '3',
                'description' => 'SMS OTP failed to send to ' . $mobile . '. Response: ' . $curl_output,
                'user_type' => '1'
            ];
            $this->auditTrail($auditData);
            return false;
        }
    }
}