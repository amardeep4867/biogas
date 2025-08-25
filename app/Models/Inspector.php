<?php

namespace App\Models;

use Illuminate\Support\Facades\Mail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Auth,DB;

class Inspector extends Authenticatable
{
    use Notifiable;

    protected $guard = 'inspector';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'inspector_id',
        'state_id',
        'phone',
        'email',        
        'designation',
        'biogas_training_attended',
        'password',
        'blacklist',
        'picture',
        'date_of_reg',
        'sna_id',
        'created_at',
        'updated_at',
        'department',
        'smart_mobile_phone',
        'sandes_app',
        'bdtc_staff_course',
        'biogas_programee'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token','created_at','update_at'
    ];

    public static function getAll($state = null, $status = null)
    {
        $query = self::select('inspectors.*');

//        if($state == 'All');
//        elseif($state !== null){
//            $query->where('inspectors.state_id', $state);
//        }

        $query->orderby('inspectors.updated_at','DESC');
        
        return $query->get();
    }

    public static function getById($state = null, $inspectorId)
    {
        $query = self::select('inspectors.*')
                    ->where('inspectors.id', $inspectorId);

        if($state !== null){
            $query->where('inspectors.state_id', $state);
        }

        return $query->first();
    }

    public static function getById1($userId)
    {

       $inspector = self::where('id', $userId)->first();

        $picture = 'public/images/inspectors/'.$inspector->inspector_id.'/picture/'.$inspector->picture;
      
        $inspector->picture = !empty($inspector->picture) ? url($picture) : NULL;

        $sql = "SELECT GROUP_CONCAT(states.name) AS 'states' FROM `inspector_state_mapping` join states on states.code=inspector_state_mapping.state_id  where inspector_id = $userId";
        $data = DB::select($sql);

      $inspector->states = $data[0]->states??'';

        return $inspector;
    }

    public static function getUserProfile($userId)
    {
       $inspector = self::select('name','inspector_id','department','designation','phone as contact_no',DB::raw('"" as state'),'smart_mobile_phone','sandes_app','email','biogas_training_attended','bdtc_staff_course','biogas_programee','picture')->where('id', $userId)->first();
       $picture = 'public/images/inspectors/'.$inspector->inspector_id.'/picture/'.$inspector->picture;
        $inspector->picture = !empty($inspector->picture) ? url($picture) : NULL;
        return $inspector;
    }

    public function sendPasswordResetNotification($token){
        Mail::send('emails.resetPassword', [
            'name'      => $this->name,
            'reset_url'     => route('password.reset', ['token' => $token, 'email' => $this->email, 'type' => 'INSPECTOR']),
        ], function($message){
            $message->subject('Reset Password Request');
            $message->to($this->email);
        });
    }
    public static function getInspectorStateName($userId){       
        $sql = "SELECT GROUP_CONCAT(states.name) AS 'states' FROM `inspector_state_mapping` join states on states.code=inspector_state_mapping.state_id  where inspector_id = $userId";
        $data = DB::select($sql);
       return $data[0]->states;
    }
}
