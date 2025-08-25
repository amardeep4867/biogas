<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\StateImplementingAgencyUser;
use App\Models\Mnre;
use App\Models\ApiToken;
use App\Models\AuditTrail;
use App\Traits\General;
use DB, Session;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Validation\ValidationException;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    use General;
    use ThrottlesLogins;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '';


    protected $maxAttempts = 3; // Max login attempts allowed
    protected $lockoutMinutes = 1; // Lockout time in minutes

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('guest:mnre')->except('logout');
        $this->middleware('guest:state-implementing-agency')->except('logout');
        $this->middleware('guest:localbody')->except('logout');
        $this->middleware('guest:installer')->except('logout');
        $this->middleware('guest:inspector')->except('logout');
        $this->middleware('guest:beneficiary')->except('logout');
    }



    /**
     * Show the application's login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        switch ($request->user_type) {
            case 'MNRE':
                $this->redirectTo = '/mnre';
                break;
            case 'STATEIMPLEMENTINGAGENCY':
                $this->redirectTo = '/state-implementing-agency';
                break;
            case 'LOCALBODY':
                $this->redirectTo = '/localbody';
                break;
            case 'INSTALLER':
                $this->redirectTo = '/installer';
                break;
            case 'INSPECTOR':
                $this->redirectTo = '/inspector';
                break;
            case 'BENEFICIARY':
                $this->redirectTo = '/beneficiary';
                break;
            default:
                $this->redirectTo = '/home';
                break;
        }
        // dd($this->redirectTo);

        //checks login attempts
        // if ($this->hasTooManyLoginAttempts($request)) {
        //     $this->fireLockoutEvent($request);
        //     return $this->sendLockoutResponse($request);
        // }

        if ($request->user_type != 'BENEFICIARY' && $request->user_type != 'INSTALLER' && $request->user_type != 'INSPECTOR') {

            // Decrypt Password
            $random_session_id1 = Session::get('random_session_id1');
            $random_session_id2 = Session::get('random_session_id2');
            $key = hex2bin("0123456789abcdef0123456789abcdef");
            $iv =  hex2bin("abcdef9876543210abcdef9876543210");
            $decryptedId = openssl_decrypt($request->email, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
            $email = trim($decryptedId);
            $email =  str_replace($random_session_id1, "", $email);
            $email =  str_replace($random_session_id2, "", $email);
            $decryptedPwd = openssl_decrypt($request->password, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
            $password = trim($decryptedPwd);
            $password =  str_replace($random_session_id1, "", $password);
            $password =  str_replace($random_session_id2, "", $password);
            $request->merge([
                'email' => $email,
                'password' => $password,
            ]);
            // print_r($request->all());
            // die;

        }
        $this->validator($request);
        if ($request->user_type == 'BENEFICIARY') {
            $request['password'] = '123456';

             //keep track of login attempts from the user.
                 $key = 'login|' . request()->ip();
                $maxAttempts = 3;
                $decaySeconds = 60;

                // First, check if user is already locked out
                if ($this->limiter()->tooManyAttempts($key, $maxAttempts)) {
                    $seconds = $this->limiter()->availableIn($key);

                    throw ValidationException::withMessages([
                        'email' => ["Too many attempts! Please try again in $seconds seconds."],
                    ]);
                }

                // Now register one failed attempt
                $this->limiter()->hit($key, $decaySeconds);


            if ($this->guard($request)->attempt($request->only('contact_number', 'otp', 'password'), $request->filled('remember'))) {
                $auditData = array('action_type' => '1', 'description' => 'Beneficairy Login Successfully', 'user_type' => '1');
                $this->auditTrail($auditData);
                //Authentication passed...
                return redirect($this->redirectTo);
            }
        }
        if ($request->user_type == 'INSTALLER') {
            $request['password'] = '123456';
            unset($request['username']);

            if ($this->guard($request)->attempt($request->only('phone', 'otp', 'password'), $request->filled('remember'))) {
                $auditData = array('action_type' => '1', 'description' => 'Installer Login Successfully', 'user_type' => '1');
                $this->auditTrail($auditData);
                //Authentication passed...
                return redirect($this->redirectTo);
            }
        }
        if ($request->user_type == 'INSPECTOR') {
            $request['password'] = '123456';
            unset($request['username']);
            $request['blacklist'] = '0';
            if ($this->guard($request)->attempt($request->only('phone', 'otp', 'password', 'blacklist'), $request->filled('remember'))) {
                $auditData = array('action_type' => '1', 'description' => 'Inspector Login Successfully', 'user_type' => '1');
                $this->auditTrail($auditData);
                //Authentication passed...
                return redirect($this->redirectTo);
            }
        }

        //check if the user has too many login attempts.
        // if ($this->hasTooManyLoginAttempts($request)){
        //     //Fire the lockout event.
        //     $this->fireLockoutEvent($request);

        //     //redirect the user back after lockout.
        //     return $this->sendLockoutResponse($request);
        // }

        if ($request->user_type == 'STATEIMPLEMENTINGAGENCY') {
            $login = $request->email;
            $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            request()->merge([$field => $login]);
            $request['status'] = '1';
            $username = StateImplementingAgencyUser::where('username', $login)->value('username');

            if (strcmp($username, $login) != 0) {

                //keep track of login attempts from the user.
                 $key = 'login|' . request()->ip();
                $maxAttempts = 3;
                $decaySeconds = 60;

                // First, check if user is already locked out
                if ($this->limiter()->tooManyAttempts($key, $maxAttempts)) {
                    $seconds = $this->limiter()->availableIn($key);

                    throw ValidationException::withMessages([
                        'email' => ["Too many attempts! Please try again in $seconds seconds."],
                    ]);
                }

                // Now register one failed attempt
                $this->limiter()->hit($key, $decaySeconds);


                // $this->incrementLoginAttempts($request);

                return redirect()->back()->with('fail', 'User does not exist, please verify email id and password.');
            }

            if ($this->guard($request)->attempt($request->only($field, 'password', 'status'), $request->filled('remember'))) {

                 $user = StateImplementingAgencyUser::where('username', $login)->first();
                $currentSessionId = Session::getId();
                // return [$currentSessionId];

                if ($user->last_session_id && $user->last_session_id !== $currentSessionId) {
                    // Delete old session from the sessions table
                    DB::table('sessions')->where('id', $user->last_session_id)->delete();
                }

                $user->last_session_id = $currentSessionId;
                $user->save();

                //Authentication passed...
                $auditData = array('action_type' => '1', 'description' => 'SNA Login Successfully', 'user_type' => '1');
                $this->auditTrail($auditData);

                //clear login attempts...
                // $this->clearLoginAttempts($request);

                return redirect($this->redirectTo);
            }
        }

        if ($this->guard($request)->attempt($request->only('email', 'password'), $request->filled('remember'))) {

            //  $user = Mnre::where('email', $request->email)->first();
             $user = $this->guard($request)->user();

            // dd($user); 
            $currentSessionId = Session::getId();
            // return [$currentSessionId];

            if ($user->last_session_id && $user->last_session_id !== $currentSessionId) {
                // return 3333;
                // Delete old session from the sessions table
                DB::table('sessions')->where('id', $user->last_session_id)->delete();
            }

            $user->last_session_id = $currentSessionId;
            $user->save();


            $auditData = array('action_type' => '1', 'description' => 'MNRE Login Successfully', 'user_type' => '1');
            $this->auditTrail($auditData);
            $user_id = Mnre::where('email', $request->email)->value('id');

            // Session::put('token',rand(111111,4444444));
            // $ApiToken=new ApiToken();
            // $ApiToken->user_id=$user_id;
            // $ApiToken->user_type='mnre';
            // $ApiToken->token= Session::get('token');
            // $ApiToken->save();

            //clear login attempts...
            // $this->clearLoginAttempts($request);

            //Authentication passed...
            return redirect($this->redirectTo);
        }

        //keep track of login attempts from the user.
        // $this->incrementLoginAttempts($request);

        //Authentication failed...
        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Validate the form data.
     *
     * @param \Illuminate\Http\Request $request
     * @return
     */
    private function validator(Request $request)
    {
        $login = $request->email;
        $field_type = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        request()->merge([$field => $login]);


        //validation rules.

        $rules = [
            'email'    => 'required|email|exists:mnre_users|min:5|max:191',
            'password' => 'required|string|min:4|max:255',
        ];
        if ($request->user_type != "") {
            switch ($request->user_type) {
                case 'MNRE':
                    $rules = [
                        'email'    => 'required|email|exists:mnre_users|min:5|max:191',
                        'password' => 'required|string|min:4|max:255',
                    ];
                    break;
                case 'STATEIMPLEMENTINGAGENCY':
                    $rules = [
                        // 'email'    => 'required|username|exists:state_implementing_agency_users|min:3|max:191',
                        'password' => 'required|string|min:4|max:255',
                    ];
                    break;
                case 'LOCALBODY':
                    $rules = [
                        'email'    => 'required|email|exists:localbody_users|min:5|max:191',
                        'password' => 'required|string|min:4|max:255',
                    ];
                    break;
                case 'INSTALLER':
                    $rules = [
                        'phone'    => 'required',
                        'otp'               => 'required|exists:installers',
                    ];
                    break;
                case 'INSPECTOR':
                    $rules = [
                        'phone'    => 'required',
                        'otp'               => 'required|exists:inspectors',
                    ];
                    break;
                case 'BENEFICIARY':
                    $rules = [
                        'contact_number'    => 'required',
                        'otp'               => 'required',
                    ];
                    break;
                default:
                    $rules = [
                        'email'    => 'required|email|exists:users|min:5|max:191',
                        'password' => 'required|string|min:4|max:255',
                    ];
                    break;
            }
        }

        if (!env('DEV_ENVIRONMENT'))
            $rules['captcha'] = 'required|captcha';

        //custom validation error messages.
        if ($request->user_type == 'BENEFICIARY') {
            $messages = [
                'contact_number' => 'User does not exist, please verify email id and password.',
                'captcha.captcha' => 'Invalid captcha'

            ];
        }
        if ($request->user_type == 'INSTALLER') {
            $messages = [
                'phone' => 'User does not exist, please verify email id and password.',
                'otp' => 'OTP does not match, please try again.',
                'captcha.captcha' => 'Invalid captcha'

            ];
        }
        if ($request->user_type == 'INSPECTOR') {
            $messages = [
                'phone' => 'User does not exist, please verify email id and password.',
                'otp' => 'OTP does not match, please try again.',
                'captcha.captcha' => 'Invalid captcha'

            ];
        }
        if ($request->user_type != 'BENEFICIARY') {
            $messages = [
                'email.exists' => 'User does not exist, please verify email id and password.',
                'captcha.captcha' => 'Invalid captcha'

            ];

            //keep track of login attempts from the user.
            $key = 'login|' . request()->ip();
            $maxAttempts = 3;
            $decaySeconds = 60;

            // First, check if user is already locked out
            if ($this->limiter()->tooManyAttempts($key, $maxAttempts)) {
                $seconds = $this->limiter()->availableIn($key);

                throw ValidationException::withMessages([
                    'email' => ["Too many attempts! Please try again in $seconds seconds."],
                ]);
            }

            // Now register one failed attempt
            $this->limiter()->hit($key, $decaySeconds);



            // $this->incrementLoginAttempts($request);

             //Authentication failed...
        // return $this->sendFailedLoginResponse($request);
        }
        //validate the request.
        $request->validate($rules, $messages);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        // Return the appropriate login field key based on request
        $user_type = request()->input('user_type');

        switch ($user_type) {
            case 'STATEIMPLEMENTINGAGENCY':
                return filter_var(request('email'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            case 'MNRE':
                return 'email';
            case 'INSTALLER':
            case 'INSPECTOR':
                return 'phone';
            case 'BENEFICIARY':
                return 'contact_number';
            default:
                return 'email';
        }
    }

    public function maxAttempts()
    {
        return 2; // Max login attempts before lockout
    }

    public function decayMinutes()
    {
        return 1; // Lockout time in minutes
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard($request)
    {
        switch ($request->user_type) {
            case 'MNRE':
                return Auth::guard('mnre');
                break;
            case 'STATEIMPLEMENTINGAGENCY':
                return Auth::guard('state-implementing-agency');
                break;
            case 'LOCALBODY':
                return Auth::guard('localbody');
                break;
            case 'INSTALLER':
                return Auth::guard('installer');
                break;
            case 'INSPECTOR':
                return Auth::guard('inspector');
                break;
            case 'BENEFICIARY':
                return Auth::guard('beneficiary');
                break;
            default:
                return Auth::guard();
                break;
        }
    }

    /**
     * Logout the admin.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        if (Auth::guard('mnre')->check()) {
            $auditData = array('action_type' => '1', 'description' => 'MNRE Logout Successfully', 'user_type' => '1');
            $this->auditTrail($auditData);
            Auth::guard('mnre')->logout();
            return redirect()->route('login')->with('status', 'MNRE has been logged out!');
        } elseif (Auth::guard('state-implementing-agency')->check()) {
            $auditData = array('action_type' => '1', 'description' => 'SNA Logout Successfully', 'user_type' => '1');
            $this->auditTrail($auditData);
            Auth::guard('state-implementing-agency')->logout();
            return redirect('sna-login')->with('status', 'SNA has been logged out!');
        } elseif (Auth::guard('localbody')->check()) {
            Auth::guard('localbody')->logout();
        } elseif (Auth::guard('inspector')->check()) {
            Auth::guard('inspector')->logout();
        } elseif (Auth::guard('beneficiary')->check()) {
            $auditData = array('action_type' => '1', 'description' => 'Beneficairy Logout Successfully', 'user_type' => '1');
            $this->auditTrail($auditData);
            Auth::guard('beneficiary')->logout();
            return redirect('log-in')->with('status', 'Beneficairy has been logged out!');
        } elseif (Auth::guard('installer')->check()) {
            $auditData = array('action_type' => '1', 'description' => 'Installer Logout Successfully', 'user_type' => '1');
            $this->auditTrail($auditData);
            Auth::guard('installer')->logout();
            return redirect('installer-login')->with('status', 'Installer has been logged out!');
        } else {
            Auth::guard()->logout();
        }

        return redirect()->route('login')->with('status', 'Admin has been logged out!');
    }

     protected function hasTooManyLoginAttempts($key, $maxAttempts)
    {
        // echo 'hello';
        // dd($this->limiter()->tooManyAttempts($key, $maxAttempts));

        // Check if there are too many login attempts
        //    dd($key, $maxAttempts);
        //     echo  $this->limiter();

        // die;
        return $this->limiter()->tooManyAttempts($key, $maxAttempts);
    }

    protected function incrementLoginAttempts($key, $maxAttempts)
    {
        // Increment login attempts for the key
        $this->limiter()->hit($key, $this->lockoutDuration());
    }

    protected function clearLoginAttempts($key)
    {
        // Clear login attempts for the key
        $this->limiter()->clear($key);
    }

    protected function throttleKey($userIdentifier)
    {
        // Provide a unique key for throttling based on the user's identifier
        return $userIdentifier;
    }

    protected function getUserIdentifier(Request $request)
    {
        // Extract the user's email or username from the request
        return $request->input('email'); // or 'username', depending on your authentication setup
    }

    protected function limiter()
    {

        // Use Laravel's RateLimiter
        return app('Illuminate\Cache\RateLimiter');
    }

    protected function lockoutDuration()
    {
        // Define the lockout duration (2 minutes)
        return 2 * 60; // 2 minutes in seconds
    }
}
