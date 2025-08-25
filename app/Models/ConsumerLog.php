<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;

class ConsumerLog extends Model
{
    public $table="consumer_log";
    public $timestamps = false;
    protected $fillable = [
        'action', 
        'action_date',
        'application_id',
        'user_id',
        'sna_id',
        'installer_id',
        'inspector_id',
    ];
    public static function applicationRejectDate($application_no,$type){
        if($type=='Installer')
        {
         $reject_date = self::where('application_id',$application_no)->where('action','2')->value('action_date');
        }elseif($type=='Inspector')
        {
          $reject_date = self::where('application_id',$application_no)->where('action','8')->value('action_date');  
        }else{
            $reject_date='';
        }
        
      return $reject_date;
      
    }
}
