<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class CheckPasswordUpdated
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
        $lastUpdated = $user->password_updated_at ?? $user->updated_at;
        $today = '2025-02-13 16:05:00'; //date when forcefully applied 
        // if($lastUpdated == '')

        $ninetyDaysAgo = Carbon::now()->subDays(90);
        // return  Carbon::now('Asia/Kolkata')->startOfDay(); ;
        
        if ($lastUpdated->lessThanOrEqualTo($today)) {

            // Store session variable to track password expiry
            Session::put('force_password_change', true);
            // return 'HEllO';
            // session()->flash('password_expired', true);

            // if (!$request->is(Auth::getDefaultDriver().'/change-password')) {
            //     return redirect()->route(Auth::getDefaultDriver().'.password.change');
            // }
        }elseif($lastUpdated < $ninetyDaysAgo){
            // return 'HEllOO';
            // Store session variable to track password expiry
            Session::put('force_password_change', true);

            // session()->flash('password_expired', true);
        }else {
            // return 'HEllOOO';
            // If password is updated, remove session flag
            Session::forget('force_password_change');
        }

        }

        return $next($request);
    }
}
