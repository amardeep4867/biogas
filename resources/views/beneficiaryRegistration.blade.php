@extends('layouts.masters.home')
@section('content')
@section('title', 'Consumer Interest Form')
<section class="bio_login_section">
    <div class="container">
        <div class="row pt-5 pb-5">

            <div class="col-lg-3 col-md-2"></div>
            <div class=" col-lg-6 col-md-8 biogas_login_form mt-5 mb-5">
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
                        <h2 style="text-align: center;
                                font-weight: 600;">Registration</h2>
                        <span id="msg" class="text-success"></span>
                        <form id="formLogin" action="{{URL::to('user-registration')}}" method="post">
                            @csrf
                            <div class="mb-4 mt-3">

                                <div class="input-group  input-group-lg">
                                    <input placeholder="Name *" name="name" id="userName" type="text"
                                        class="form-control" value="{{$name}}" >
                                    <span class="text-danger">{{ $errors->first('name') }}</span>

                                </div>
                            </div>
                            <div class="mb-4">

                                <div class="input-group  input-group-lg">

                                    <input placeholder="Mobile Number *" name="contact_number" id="number" type="text"
                                        class="form-control" maxlength="10" value="{{old('contact_number')}}" pattern="[1-9]{1}[0-9]{9}" >
                                    <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group  input-group-lg">
                                    <input placeholder="Email(Optional)" name="email" id="email" type="email" class="form-control" value="{{old('email')}}">
                                    <!-- <span class="text-danger">{{ $errors->first('email') }}</span> -->

                                </div>
                            </div>
                            <div class="mb-4">

                                <select class="form-control required" onchange="getDistrictByState(this.value,'')"
                                    id="state_id" name="state_id" value="{{old('state_id')}}" >
                                    <option value="">Select State *</option>
                                    @foreach($stateData as $state)<option value="{{$state->code }}">
                                        {{$state->name }}
                                    </option>
                                    @endforeach

                                </select>
                                <span class="text-danger">{{ $errors->first('state_id') }}</span>
                            </div>
                            <div class="mb-4">

                                <select class="form-control required" onchange="getSubDistrictByDistrict(this.value,'')"
                                    id="district_id" name="district_id" value="{{old('district_id')}}" >
                                    <option value="">Select District *</option>
                                </select>
                            </div>
                            <div class="d-grid">

                                <button type="submit" class="btn btn-success btn-lg" 
                                    id='submit'>Submit Now</button>
                            </div>
                            <div class="pt-3" style="text-align:center;">User already have an account?<a
                                    href="{{URL::to('/log-in')}}">
                                    Login</a></div>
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
      $("#captcha_show").css("display","none");
    });
$(function() {
    $('#formLogin').validate();
    $('#refresh-captcha').click(function() {
        let captcha_array = $('.captcha > img').attr('src').split('?');
        let new_captcha = captcha_array[0] + '?' + makeid(8);
        $('.captcha > img').attr('src', new_captcha);
    });
    // $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    //     checkboxClass: 'icheckbox_minimal-blue',
    //     radioClass: 'iradio_minimal-blue'
    // });
})

function sendOTP() {
    var number = $('#number').val();
    var email = $('#email').val();
    if (number == '') {
        alert('Please enter Mobile number');
        return false;
    }
    if (!Math.sign(number)) {
        alert('Please enter only digit for mobile');
        return false;
    }
    if (number.length<=9 || number.length>10) {
        alert('Please enter only 10 digit for mobile');
        return false;
    }
    
    if ($('#userName').val() == '') {
        alert('Please enter Name');
        return false;
    }
    if ($('#state_id').val() == '') {
        alert('Please Select Your State');
        return false;
    }
    if ($('#district_id').val() == '') {
        alert('Please Select Your District');
        return false;
    }
    if (number) {
       $.ajax({
            type : 'POST',
           url: baseUrl + '/send-otp/',
            headers: {
                'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content'),
            },
             data:{'number':number,'email':email},
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(data) {
                if (data.status == 'success') {
                    $("#sendOtp").hide();
                    $("#verifyOtp").show();
                    $("#otpBlock").show();
                    $('#msg').html(data.massage);
                } else {
                    alert(data.massage);
                    $('#number').val('');
                }
            }
        });
    }
}

function verifyOTP() {
    //alert('hi');
    var number = $('#number').val();
    var otp = $('#enterOTP').val();
    if (number == '') {
        alert('Please enter Mobile number');
        return false;
    }
    if (otp == '') {
        alert('Please enter Valid OTP');
        return false;
    }
    if (otp) {
        $.ajax({
            type: 'GET',
            url: baseUrl + '/ajax/verify-otp/' + number + '/' + otp,
            //data: 'state_id=' + stateID,
            success: function(data) {
                if (data.status == 'success') {
                    alert(data.massage);
                    $('#msg').html(data.massage);
                    //window.location = baseUrl + '/log-in'
                    $('#number').attr('readonly', 'readonly');
                    $('#enterOTP').hide();
                    $("#verifyOtp").hide();
                     $("#captcha_show").css("display","block");
                    $('#submit').show();
                    //$('#formLogin').submit();
                } else {
                    alert(data.massage);
                }
            }
        });
    }
}

</script>
@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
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
</script>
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

