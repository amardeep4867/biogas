<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB,Auth,Config;
class Notification extends Model
{
    public $table="notifications";
    public $timestamps = false;

 public static function notifications($notification_message,$from_user_id,$from_user_type,$to_user_id,$to_user_type,$notification_type)
    {
        $notification=New Notification();
        $notification->notification_message=$notification_message;
        $notification->from_user_id=$from_user_id;
        $notification->from_user_type=$from_user_type;
        $notification->to_user_id=$to_user_id;
        $notification->to_user_type=$to_user_type;
        $notification->notification_type=$notification_type;
        $notification->save();
    }
    public static function notificationCount()
    { 
        $user_type=Auth::getDefaultDriver();
        $user_id=Auth::guard($user_type)->user()->id;
        $config=Config::get('constants.user_type'); 
        $notification = Notification::where('notification_read','0')->where('to_user_id',$user_id)->where('to_user_type',$config[$user_type])->count();
        if($notification > 0){
            return $notification;
        }
    }
    public static function singleNotificationRead($id)
    {
        $user_type=Auth::getDefaultDriver();
        $user_id=Auth::guard($user_type)->user()->id;

        $notifications = Notification::where('id', $id)->update(['notification_read'=>'1']);
         return $notifications;
    }

    public static function notificationRead()
    {
        $user_type=Auth::getDefaultDriver();
        $user_id=Auth::guard($user_type)->user()->id;
        $config=Config::get('constants.user_type'); 
         $notifications=Notification::where('to_user_id',$user_id)->where('to_user_type',$config[$user_type])->orderby('created_date','desc')->get();
         foreach($notifications as $notification)
         {
             Notification::where('id', $notification->id)->update(['notification_read'=>'1']);
         }
         return $notifications;
    }
    public static function latestNotifications()
    {
        // Fetch the latest notifications (limit to 5 for display purposes)
        return Notification::where('notification_read',0)->orderBy('created_date', 'desc')->take(5)->get();
    }

}
