@extends('layouts.masters.home')
@section('content')
@section('title', 'Consumer Interest Form')
@php
if(session()->get('districts'))
{
    $districtData=session()->get('districts');
}elseif(old('state_id'))
{
   
    $districtData=\App\Models\District::where('state_code',old('state_id'))->get()->toArray();
}else{
   $districtData=array();  
}

@endphp
<section class="bio_login_section">
    <div class="container">
        <div class="row  pb-5">

            <div class="col-lg-1 col-md-1"></div>
            <div class=" col-lg-10 col-md-10 biogas_login_form mt-5 mb-5">
                <div class="row">
                    <div class="col-lg-7 col-md-6 left_blk">
                        <div class="user_pswrd_icn sandesh_app"><a href="{{url('sandeshapp')}}" target="_blank"><img src="{{ URL::asset('public/images/sandes_app_img.png') }}" class="img-fluid"></a></div>
                    </div>
                    <div class="col-lg-5 col-md-6 right_blk pt-5 pb-5">
                        <div class="message-alert"></div>
                         @include('layouts.partials.backend._flash')
                        <h2 style="text-align: center;
                                font-weight: 600;">Registration</h2>
                        <span id="msg" class="text-success"></span>
                        <form id="formLogin"   @if(session()->has('flag')) action="{{URL::to('beneficiary-registration')}}"  @else action="{{URL::to('user-registration')}}" @endif method="post" autocomplete="off">
                            @csrf
                            <div class="row">
                            <div class="col-xl-6 mb-4 mt-3">
                                <div class="input-group  input-group-lg">
                                <div class="row" style="width:100%; --bs-gutter-x: 0rem;">
                                    <div class="col-md-12">
                                        <label>Name <span class="text-danger">*</span></label>
                                    </div>
                                        <div class="col-md-12">
                                    <input placeholder="Name *" name="name" id="name" type="text"
                                        class="form-control" maxlength="100" required value="{{session()->get('name')??old('name')}}" >
                                        </div>
                                        <div class="col-md-12">
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 mb-4 mt-3">
                                <div class="input-group  input-group-lg">
                                    <div class="row" style="width:100%; --bs-gutter-x: 0rem;">
                                        <div class="col-md-12">
                                        <label>Mobile Number <span class="text-danger">*</span></label>
                                    </div>
                                        <div class="col-md-12">
                                            <input placeholder="Mobile Number *" name="contact_number" id="number" type="number"
                                        class="form-control" required min="0" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" value="{{session()->get('contact_number')??old('contact_number')}}" pattern="[1-9]{1}[0-9]{9}" >
                                        </div>
                                        <div class="col-md-12">
                                            <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                                        </div>
                                    </div>

                                    
                                    

                                </div>
                            </div>
                           
                            <div class="col-xl-6 mb-4">
                                <div class="input-group  input-group-lg">
                                <div class="row" style="width:100%; --bs-gutter-x: 0rem;">
                                    <div class="col-md-12">
                                        <label>Email Id </label>
                                    </div>
                                        <div class="col-md-12">
                                    <input placeholder="Email(Optional)"  name="email" id="email" type="text" class="form-control" maxlength="100" value="{{session()->get('email')??old('email')}}">
                                        </div>
                                        </div>
                                    <!-- <span class="text-danger">{{ $errors->first('email') }}</span> -->

                                </div>
                            </div>
                            <div class="col-xl-6 mb-4">
                            <div class="row" style="width:100%; --bs-gutter-x: 0rem;">
                                <div class="col-md-12">
                                        <label>Select State <span class="text-danger">*</span></label>
                                    </div>
                                        <div class="col-md-12">
                                <select class="form-control " onchange="getDistrictByState(this.value,'')"
                                    id="state_id" name="state_id" value="{{old('state_id')}}" required >
                                    <option value="">Select State *</option>
                                    @foreach($stateData as $state)
                                    <option value="{{$state->code}}" @if(session()->get('state_id')) {{session()->get('state_id')==$state->code ? 'selected' : ''}} @else {{old ('state_id') == $state->code ? 'selected' : ''}}
                                       @endif>
                                        {{$state->name }}
                                    </option>
                                    @endforeach

                                </select>
                                </div>
                                <div class="col-md-12">
                                <span class="text-danger">{{ $errors->first('state_id') }}</span>
                                </div>
                                    </div>
                            </div>
                            <div class="col-xl-12 mb-4">
                            <div class="row" style="width:100%; --bs-gutter-x: 0rem;">
                                <div class="col-md-12">
                                        <label>Select District <span class="text-danger">*</span></label>
                                    </div>
                                        <div class="col-md-12">
                                <select class="form-control" required onchange="getSubDistrictByDistrict(this.value,'')"
                                    id="district_id" name="district_id" value="{{old('district_id')}}" >
                                    <option value="">Select District{{old ('district_id')}} *</option>
                                    @if($districtData)
                                    @foreach($districtData as $district)
                                    <option value="{{$district['code']}}" @if(session()->get('district_id')) {{session()->get('district_id')==$district['code'] ? 'selected' : ''}} @else {{old ('district_id') == $district['code'] ? 'selected' : ''}}
                                       @endif>
                                        {{$district['name']}}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                                </div>
                                </div>
                            </div>

                              @if(session()->has('flag'))
                              
                            <div class="col-xl-12 mb-4" id="otpBlock" style="">
                                <div class="row" style="width:100%; --bs-gutter-x: 0rem;">
                                    <div class="col-md-12">
                                        <label>Verify OTP <span class="text-danger">*</span></label>
                                    </div>
                                        <div class="col-md-12">
                                <input placeholder="Verify OTP" id="otp" name="otp" type="text"  maxlength="6" class="form-control" style="
    display: inline-block;" required>
</div>
<div class="col-md-12">
      <!--<span class="resend" style="color:blue;cursor:pointer; display:none;"  onclick="resendOtp({{session()->get('contact_number')}})">Resend OTP</span>
      <p id="otpfirst"> OTP expire in <span id="countdowntimer">60 </span> Seconds</p>-->
</div>
</div>
                            </div>

                       
                            
                            
                            <span class="countdown"></span>
                            @endif
                             @if(!session()->has('flag'))
                             @if ($errors->has('captcha'))
                              <span class="help-block">
                                  <strong>{{ $errors->first('captcha') }}</strong>
                              </span>
                          @endif
                            @if(!env('DEV_ENVIRONMENT'))
                            <div class="clear clearfix"></div>
                            <div class="col-sm-6 ">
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
                            <div class="d-grid">

                                <button type="submit" class="btn btn-success btn-lg" 
                                    id='submit'> @if(session()->has('flag')) Verify
                                    OTP  @else Submit @endif</button>
                            </div>
                            <div class="pt-3" style="text-align:center;">User already have an account?<a
                                    href="{{URL::to('/log-in')}}">
                                    Login</a></div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
</section>
@section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>

<script>
    $(document).ready(function(){
        
        // $("#otpsecond").hide();
      $("#captcha_show").css("display","none");
      

    });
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
})
function resendOtp(mobile_no){
if (mobile_no) {
	$('.resend').css('display','none');
      clearTimeout(setTimeout(0, 1));
       $.ajax({
            type : 'GET',
           url: baseUrl + '/send-otp/',
            headers: {
                'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content'),
            },
             data:{'mobile_no':mobile_no},
            // contentType: false,
            // processData: false,
            dataType: 'json',
            success: function(data) { 
                if (data.status == 'success') {
		
                    alert(data.massage);
					timeleft=10;
                  var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;
	if(timeleft==0)
	{
		$('.resend').css('display','block');
	}
    if(timeleft <= 0)
        clearInterval(downloadTimer);
    },1000);    
                } 
            }
        });
    }
}  
    var timeleft = 10;
    var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;
	if(timeleft==0)
	{
		$('.resend').css('display','block');
	}
	
    if(timeleft <= 0)
        clearInterval(downloadTimer);
    },1000);

</script>

<script>
  $(document).ready(function () {
    const maxLengths = {
        email: 100,
        name: 100,
        phone: 15,
        otp: 10,
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
        name: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        phone: /^[0-9+]*$/,                         // Digits and +
        otp: /^[A-Z0-9]*$/,                         // Digits and capital letter
    };

    const fields = ['email', 'name', 'phone','otp'];

    fields.forEach(function (field) {
        const $input = $('#' + field);
        const $errorEl = $('#' + field + '_error');

        // Keypress restriction
        $input.on('keypress', function (e) {
            const char = String.fromCharCode(e.which);
            if (!patterns[field].test(char)) {
                e.preventDefault();
            }
        });

        // Paste restriction
        $input.on('paste', function (e) {
            const pasteData = e.originalEvent.clipboardData.getData('text');
            if (!patterns[field].test(pasteData) || pasteData.length > maxLengths[field]) {
                e.preventDefault();
                if ($errorEl.length) {
                    $errorEl.text('Pasted content contains invalid characters or is too long.');
                }
            }
        });

        // Blur/change validation
        $input.on('blur change', function () {
            const val = $input.val().trim();
            if ($errorEl.length) $errorEl.text('');

            if (val.length > maxLengths[field]) {
                $errorEl.text('Input is too long.');
            } else if (!patterns[field].test(val)) {
                $errorEl.text('Invalid characters used.');
            }

            if (field === 'email') {
                const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!emailPattern.test(val)) {
                    $errorEl.text('Please enter a valid email address.');
                } else if (val.includes('..') || val.split('@').length !== 2) {
                    $errorEl.text('Invalid email format.');
                }
            }
        });
    });
});
</script>

@endsection
@include('modals.consumerInstallerAssociation')
@endsection
@push('backend-js')

@endpush
@section('styles')
<style>
label.error {
    bottom: initial;
    right: 0px;
    top: 35px;
}
</style>
@endsection

