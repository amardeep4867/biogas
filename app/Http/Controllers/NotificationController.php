<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Str,Config;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function showAll()
    {
        $user_type=Auth::getDefaultDriver();
        $user_id=Auth::guard($user_type)->user()->id;
        // return $user_id ;
        $config=Config::get('constants.user_type'); 
        // return $config[$user_type];
        $notification = Notification::where('notification_read', '0')->where('to_user_id',$user_id)
        ->where('to_user_type',$config[$user_type])->orderBy('created_date', 'desc')->get();
        return view('notification.list', compact('notification'));
    }

    public function unreadNotification()
    {
        // Fetch latest notifications (limit to 5 for preview)
        $user_type=Auth::getDefaultDriver();
        $user_id=Auth::guard($user_type)->user()->id;
        $config=Config::get('constants.user_type'); 
        $notifications = Notification::where('notification_read', '0')->where('to_user_id',$user_id)
        ->where('to_user_type',$config[$user_type])->orderBy('created_date', 'desc')->take(5)->get();

        // Return a JSON response for AJAX
        return response()->json([
            'notifications' => $notifications->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->notification_message,
                    'short_description' => Str::limit($notification->notification_message, 50),
                    'time_ago' => $notification->created_date,
                ];
            })
        ]);
    }

    public function show($id)
{
    $notificationId = Notification::findOrFail($id);
    // return $notification;
    return view('notification.list', compact('notificationId', 'id'));
}

}
