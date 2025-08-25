<?php

namespace App\Http\Middleware;

use Closure;
use Request;
use App\Utils\Responder;
use App\Utils\Authenticator;

class AuthCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {    
       
        $authenticator = new Authenticator();
        $responder = new Responder();
        $headers = getallheaders();
        // $headers = apache_request_headers();
        //  dd($headers);
        // die;
    //     if ((!isset($headers['authorizationtoken'])) || (!isset($headers['user_id']))) {
    //         return $responder->makeResult(false, 1067, []);
    //    }   

        // $token = $headers['authorizationtoken'];
        // $user_id = $headers['user_id'];
        $token = $request->header('authorizationtoken');
        $user_id = $request->header('id');
        // return response()->json(['too'=>$request->headers->all()]); 
        $result = $authenticator->authenticateAuthToken($token,$user_id);
        if(!$result['status']){
            return $responder->makeResult(false, 4001, []);
        }
        $user = $result['user'];      
        $request->request->add(['user' => $user]);
        // return response()->json(['user_id'=>$result]);
        return $next($request);
    }
}