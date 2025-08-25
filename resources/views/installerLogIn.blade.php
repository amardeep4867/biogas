@extends('layouts.masters.home')
@section('content')
<section class="bio_login_section">
    <div class="container">
        <div class="row pt-5 pb-5">
           
            <div class="col-lg-3 col-md-2"></div>
            <div class="col-lg-6 col-md-8 biogas_login_form mt-5 mb-5">                
                <div class="row">
                    <div class="col-lg-5 col-md-5 left_blk">
                        <div class="user_pswrd_icn sandesh_app"><a href="{{url('sandeshapp')}}" target="_blank"><img src="{{ URL::asset('public/images/sandes_app_img.png') }}" class="img-fluid"></a></div>
                    </div>
                    <div class="col-lg-7 col-md-7 right_blk pt-4 pb-5">
                        
                        @if(session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                        @endif
                          @if(session()->has('fail'))
                        <div class="alert alert-danger">
                            {{ session()->get('fail') }}
                        </div>
                        @endif
                        <h2 style="text-align: center;font-weight: 600;">Installer Login</h2>
                        <span id="msg" style="color:green"></span>
                      
                        <form id="formLogin" @if(session()->get('flag'))  action="{{ route('login') }}"  @elseif($errors->first('captcha') || $errors->first('otp') || (isset($errors->all()[0]) && $errors->all()[0]=='Credential does not match, please try again')) action="{{ route('login') }}" @else action="{{URL::to('/installer-login')}}" @endif  method="POST" autocomplete="off">
                           
                            {{ csrf_field() }}
                            <div class="mb-4 mt-3">
                                <div class="input-group mb-3 input-group-lg">
                                    <input placeholder="Mobile number" type="number" id="number" name="phone" @if(session()->get('mobile_number')) value="{{session()->get('mobile_number')??old('contact_number')}}" @else value="{{old('phone')}}" @endif
                                        class="form-control" required @if(session()->get('flag')) readonly  @endif  autocomplete="off" min="0" >
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                </div>
                            </div>   
                            @if(session()->get('flag'))
                            <div class="mb-4">
                                <div class="input-group mb-3 input-group-lg" id="otpText">
                                    <input placeholder="Enter OTP" name="otp" id="enterOTP" required type="text"
                                        class="form-control" autocomplete="off">
                                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                </div>
                            </div>
                              @if(!env('DEV_ENVIRONMENT'))
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12">
                                    <?php echo captcha_img('flat'); ?>
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh"
                                        aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control " name="captcha"
                                        placeholder="Captcha" required>
                                </div>
                            </div>
                            @else
                            <span class="req fs12 d-flex justify-content-center">Application is in DEV MODE, captcha disabled</span>
                            @endif
                            @endif
                            
                             @if($errors->first('captcha') || $errors->first('otp') || (isset($errors->all()[0]) && $errors->all()[0]=='The selected otp is invalid.'))
                            <div class="mb-4">
                                <div class="input-group mb-3 input-group-lg" id="otpText">
                                    <input placeholder="Enter OTP" name="otp" id="enterOTP" required type="text"
                                        class="form-control" autocomplete="off">
                                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                </div>
                            </div>
                              @if(!env('DEV_ENVIRONMENT'))
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12">
                                    <?php echo captcha_img('flat'); ?>
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh"
                                        aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control " name="captcha"
                                        placeholder="Captcha" required>
                                </div>
                            </div>
                            @else
                            <span class="req fs12 d-flex justify-content-center">Application is in DEV MODE, captcha disabled</span>
                            @endif
                          @endif
                            <div>
                @if(count($errors))
                <div class="alert alert-danger alert-validations text-center">
<!--                    @php
                    echo "<pre>";

                 echo $errors->all()[0];
                    @endphp-->

                    @foreach ($errors->all() as $error)
                    @php
                    if($error=='The selected otp is invalid.')
                    {
                    $err='OTP does not match';
                    }else{
                     $err=$error;
                    }
                    @endphp
                    <span class="fs12">{{ $err }}</span><br>
                    @endforeach
                </div>
                @endif
            </div>                     
                            
                            <div class="d-grid">
                                <button type="submit" id="submitted"
                                    class="btn btn-success btn-lg"> @if(session()->get('flag') || $errors->first('otp') || (isset($errors->all()[0]) && $errors->all()[0]=='The selected otp is invalid.')) Login @else Send OTP @endif</button>
                            </div>
                            <input type="hidden" name="user_type" value="INSTALLER">
                        </form>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-3"></div> -->
        </div>
    </div>
</section>
@endsection
@section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
 <script src="{{URL::asset('public/assets/js/jquery.min.js')}}"></script>

<script type="text/javascript">
$(function() {
   
    $('#refresh-captcha').click(function() {
      
        let captcha_array = $('.captcha > img').attr('src').split('?');
        let new_captcha = captcha_array[0] + '?' + makeid(8);
        $('.captcha > img').attr('src', new_captcha);
    });
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
@endsection
@section('styles')
<style>
label.error {
    bottom: initial;
    right: 0px;
    top: 35px;
}
</style>
@endsection