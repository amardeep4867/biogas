<?php
namespace App\Traits;

use App\Models\Application;
use App\Models\Scheme;
use App\Models\Admin;
use App\Utilities\AdminCustomNotifications;
use Mail, Log;

trait EmailSMS
{
	function sendSandesOTP($message, $mobile)
	{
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
		if (curl_errno($ch)) {
			// $audtitrail_tbl_post = array('status'=>'1','scheme_code'=>'0','action_type1'=>'2','desc'=>'Sandes OTP failed to sent message to '.$mobile.' Error:' . curl_error($ch));
			// audtitrail_tbl_history($audtitrail_tbl_post);
			$status = array("status" => "error","message" => 'Sandes OTP failed to sent message to '.$mobile.' Error:' . curl_error($ch));
		}

		curl_close($ch);
		$output = json_decode($curl_output, true);
		//print_r($output);
		//dd();
		if ($output['status'] == "success") {
			// $audtitrail_tbl_post = array('status'=>'1','scheme_code'=>'0','action_type1'=>'2','desc'=>'Sandes OTP sent to '.$mobile.' successfully');
			// audtitrail_tbl_history($audtitrail_tbl_post);
			$status = array("status" => "success","message" => 'OTP message has been sent. Please check the Sandes App in the mobile.');
		} else if ($output['status'] == "error") {
			// $audtitrail_tbl_post = array('status'=>'1','scheme_code'=>'0','action_type1'=>'2','desc'=>'Sandes OTP failed to sent message to '.$mobile.' Error:' .$output['message']);
			// audtitrail_tbl_history($audtitrail_tbl_post);
			if ($output['code'] == "GEN016") {
				$status = array("status" => "error","message" => 'Message could not be sent as User is not registered in the Sandes Mobile App. Kindly installed Sandes App in the mobile.');
			} else {
				$status = array("status" => "success","message" => $output['message']);
			}
		} else {
			$status = array("status" => "error","message" => "Message could not sent. Please contact itsupport-mnre@nic.in");
		}
		return $status;
	}
	
    public function sendSms($message, $number)
    {
        $message = rawurlencode($message);
        $server = env('SMS_SERVER');
        $username = env('SMS_USERNAME');
        $pin = env('SMS_PIN');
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
    public function sendMail($emailFile, $data, $email, $subject, $app_code = NULL)
    {
        $data['email'] = $email;
        $data['subject'] = $subject;
        $data['app_code'] = !empty($app_code) ? $app_code : NULL;
        Mail::send($emailFile, $data, function($message) use ($data) {
            $subject = $data['subject'].(!empty($data['app_code']) ? ' ['.$data['app_code'].']' : '');
            $message->to($data['email'])
                    ->subject($subject);
            $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        }); 
    }
    public function notifyRegistrationSuccess($name, $contact, $email)
    {
        $smsText = 'Dear Mr./Ms. '.$name.', Your account has been successfully created.';
        try{
            $this->sendSms($smsText, $contact);
            $this->sendMail('Emails.registrationsuccessful', ['name' => session('new_regis_data')['name']], $email, 'Registration Successfull');
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifySubmission($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $mnre_user_type = $applicant->type == 'BMS' ? 'BMS' : 'WTE';
        $scheme = Scheme::where('code', $mnre_user_type)->value('name');
        $mnre_user_emails = Admin::where('division_code', $mnre_user_type)->pluck('email')->toArray();

        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $smsText = 'Thank you for submitting your application. The processing will start shortly. You may also check your registered email '.$email.' for details.';

        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail('Emails.notifySubmission', ['application' => $app_code, 'name' => $applicant->name], $email, 'Application submitted successfully!', $app_code);
            if(count($mnre_user_emails))
                $this->sendMail('Emails.notifySubmissionMNRE', ['scheme' => $scheme], $mnre_user_emails, 'New application submitted!', $app_code);

            $adminNotification = new AdminCustomNotifications();
            $adminNotification->generateNotification($app_code, 'Application submitted!');
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifyEvaluationStageOne($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $scheme = $applicant->type == 'BMS' ? 'BMS' : 'WTE';
        $schemeName = Scheme::where('code', $scheme)->value('name');

        $smsText = 'Your application for '.$schemeName.' has been evaluated. Kindly log-in to the portal to check the details.';
        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail(
                'Emails.notifyEvaluationStageOne', 
                [
                    'application' => $app_code, 
                    'name' => $applicant->name, 
                    'scheme' => $schemeName
                ], 
                $email, 'Evaluation of proposal', $app_code
            );
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifyResponseSubmission($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $smsText = 'Your response has been submitted';
        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail(
                'Emails.notifyResponseSubmission', 
                [
                    'name' => $applicant->name
                ], 
                $email, 'Response Submitted', $app_code
            );

            $adminNotification = new AdminCustomNotifications();
            $adminNotification->generateNotification($app_code, 'Developer submitted response!');
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifyProjectSanction($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $smsText = 'Your project has been sanctioned. Kindly log-in to the portal to check the details.';
        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail(
                'Emails.notifyProjectSanction', 
                [
                    'application' => $app_code,
                    'name' => $applicant->name
                ], 
                $email, 'Project Sanctioned', $app_code
            );
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifyUploadCommissioningDocs($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $mnre_user_type = $applicant->type == 'BMS' ? 'BMS' : 'WTE';
        $scheme = Scheme::where('code', $mnre_user_type)->value('name');
        $mnre_user_emails = Admin::where('division_code', $mnre_user_type)->pluck('email')->toArray();

        $smsText = 'Your project commissioning documents have been submitted. ';
        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail('Emails.notifyUploadCommissioningDocs', ['application' => $app_code, 'name' => $applicant->name], $email, 'Commissioning documents submitted!', $app_code);
            if(count($mnre_user_emails))
                $this->sendMail(
                    'Emails.notifyUploadCommissioningDocsMNRE', 
                    [
                        'application' => $app_code, 
                        'name' => $applicant->name, 
                        'scheme' => $scheme
                    ], 
                    $mnre_user_emails, 'Commissioning documents submitted!', $app_code
                );

                $adminNotification = new AdminCustomNotifications();
                $adminNotification->generateNotification($app_code, 'Developer submitted commissioning documents!');
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifyEvaluationStageTwo($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $scheme = $applicant->type == 'BMS' ? 'BMS' : 'WTE';
        $schemeName = Scheme::where('code', $scheme)->value('name');

        $smsText = 'Project commissioning documents under '.$schemeName.' has been evaluated.  Kindly log-in to the portal to check the details.';
        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail(
                'Emails.notifyEvaluationStageTwo', 
                [
                    'application' => $app_code, 
                    'name' => $applicant->name, 
                    'scheme' => $schemeName
                ], 
                $email, 'Evaluation of proposal', $app_code
            );
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
    public function notifyCommissioning($app_code)
    {
        $applicant = Application::where('applications.app_id', $app_code)
                                    ->join('developers','developers.id','applications.org_id')
                                    ->first();
        $email = $applicant->email;
        $mobile = $applicant->phone_no;

        $smsText = 'Central financial assistance for your project has been approved. Kindly log-in to the portal to check the details.';
        try{
            $this->sendSms($smsText, $mobile);
            $this->sendMail(
                'Emails.notifyCommissioning', 
                [
                    'application' => $app_code,
                    'name' => $applicant->name
                ], 
                $email, 'Central financial assistance approved', $app_code
            );
        }
        catch(\Exception $e){
            Log::info($e);
        }
    }
}