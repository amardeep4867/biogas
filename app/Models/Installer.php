<?php

namespace App\Models;

use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use App\Traits\General;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Auth,DB;

class Installer extends Authenticatable
{
    use Notifiable;
    use General;
   protected $table = 'installers';
    protected $guard = 'installer';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'installer_id',
        'name',
        'address',
        'state_id',
        'district_id',
        'pincode',
        'bdtc_biogas_training_certificate_no',
        'phone',
        'otp',
        'email',
        'bdtc_biogas_training_certificate',
        'picture',
        'website',
        'company_reg_no',
        'installation_experiance',
        'installed_plants',
        'password',
        'date_of_reg'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'remember_token','created_at','update_at'
    ];

    public static function getAll($name = NULL, $installer_id = NULL, $phone = NULL, $status = NULL)
    {
             $query = self::select('installers.*');
             if (Auth::getDefaultDriver() == 'state-implementing-agency') {
                $query->where('installers.sna_id', Auth::id()); 
             }  
        if($name !== null){
            $query->where('installers.name', $name);
        }
        if($installer_id !== null){
            $query->where('installers.installer_id', $installer_id);
        }
        if($phone !== null){
            $query->where('installers.phone', $phone);
        }
        if($status !== null && $status !== 'ALL'){
            $query->where('installers.blacklist', $status);
        }
        $query->orderBy('installers.updated_at', 'DESC');
     return $query->get();
    }

    public static function getById($state = null, $installerId)
    {
        $query = self::select('installers.*')
                        ->where('installers.id', $installerId);

        if($state !== null){
            $query->where('installers.state_id', $state);
        }

        return $query->first();
    }
    public static function getById1($state = null, $installerId)
    {
         $installer = self::select('installer_id','name','phone as mobile_number','category','email','pan','gst','address','pincode','contact_person','bdtc_biogas_training_certificate_no','bdtc_biogas_training_certificate','incorporation_certificate','installation_experiance','total_biogas_plant_installed','experience_certificate','installer_bear_smart_phone','installer_registered_sandes_app','alternative_mobile_no','company_reg_no')->where('id', $installerId)->first();

        $bdtc_biogas_training_certificate = 'public/images/installers/'.$installer->installer_id.'/certificate/'.$installer->bdtc_biogas_training_certificate;
        $incorporation_certificate = 'public/images/installers/'.$installer->installer_id.'/incorporation_certificate/'.$installer->incorporation_certificate;
        $experience_certificate = 'public/images/installers/'.$installer->installer_id.'/experience_certificate/'.$installer->experience_certificate;    

         $installer->bdtc_biogas_training_certificate = !empty($installer->bdtc_biogas_training_certificate) ? url($bdtc_biogas_training_certificate) : NULL;    
            

        $installer->incorporation_certificate = !empty($installer->incorporation_certificate) ? url($incorporation_certificate) : NULL;

        $installer->experience_certificate = !empty($installer->experience_certificate) ? url($experience_certificate) : NULL;

      
$sql = "SELECT GROUP_CONCAT(states.name) AS 'states' FROM `installer_state_mapping` join states on states.code=installer_state_mapping.state_id  where installer_id = $installerId";
        $data = DB::select($sql);
      $installer->states = $data[0]->states;
     
       
      

        return $installer;
    }

    public static function getUserProfile($userId)
    {
        $installer = self::select('installer_id','name','phone as mobile_number','category','email','state_id','pan','gst','address','pincode','contact_person','bdtc_biogas_training_certificate_no','bdtc_biogas_training_certificate','incorporation_certificate','installation_experiance','total_biogas_plant_installed','experience_certificate','installer_bear_smart_phone','installer_registered_sandes_app','alternative_mobile_no','company_reg_no')->where('id', $userId)->first();

        $bdtc_biogas_training_certificate = 'public/images/installers/'.$installer->installer_id.'/certificate/'.$installer->bdtc_biogas_training_certificate;
        $incorporation_certificate = 'public/images/installers/'.$installer->installer_id.'/incorporation_certificate/'.$installer->incorporation_certificate;
        $experience_certificate = 'public/images/installers/'.$installer->installer_id.'/experience_certificate/'.$installer->experience_certificate;    

        $installer->bdtc_biogas_training_certificate = !empty($installer->bdtc_biogas_training_certificate) ? url($bdtc_biogas_training_certificate) : NULL;        

        $installer->incorporation_certificate = !empty($installer->incorporation_certificate) ? url($incorporation_certificate) : NULL;

        $installer->experience_certificate = !empty($installer->experience_certificate) ? url($experience_certificate) : NULL;

      
$sql = "SELECT GROUP_CONCAT(states.name) AS 'states' FROM `installer_state_mapping` join states on states.code=installer_state_mapping.state_id  where installer_id = $userId";
        $data = DB::select($sql);
       $installer->states = $data[0]->states;
       

        return $installer;
    }

    public function sendPasswordResetNotification($token){
        Mail::send('emails.resetPassword', [
            'name'      => $this->name,
            'reset_url'     => route('password.reset', ['token' => $token, 'email' => $this->email, 'type' => 'INSTALLER']),
        ], function($message){
            $message->subject('Reset Password Request');
            $message->to($this->email);
        });
    }
    public static function getAllSNAInstaller(){
         $user_state_id = Auth::user()->state_id;
        $query = self::select('installers.*')
                       ->join('states', 'states.code', 'installers.state_id')
                       ->where('installers.state_id', $user_state_id);
                        return $query->get();
    }
     public static function getByIdInstaller($installerId)
    {
        $query = self::select('installers.*', 'states.name as state','programs.name as program_name','districts.name as district')
                        ->leftjoin('programs', 'programs.id', 'installers.program_id')
                        ->leftjoin('states', 'states.code', 'installers.state_id')
                        ->leftjoin('districts', 'districts.code', 'installers.district_id')   
                        ->where('installers.id', $installerId);
        return $query->first();
    }
    public static function getAllApplication($installerId)
    {
        $query = self::select('installers.*', 'states.name as state','programs.name as program_name','districts.name as district')
                        ->leftjoin('programs', 'programs.id', 'installers.program_id')
                        ->leftjoin('states', 'states.code', 'installers.state_id')
                        ->leftjoin('districts', 'districts.code', 'installers.district_id')   
                        ->where('installers.id', $installerId);
        return $query->first();
    }
    public static function getInstallerStateName($userId){
        $sql = "SELECT GROUP_CONCAT(states.name) AS 'states' FROM `installer_state_mapping` join states on states.code=installer_state_mapping.state_id  where installer_id = $userId";
        $data = DB::select($sql);
       return $data[0]->states;
    }
}
