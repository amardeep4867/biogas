@extends('layouts.masters.home')
@section('content')
<section id="content">
    <div id="loader" class="overlay">
        <div class="overlay__inner">
            <div class="overlay__content">
                <span class="spinner"></span>
                <div class="clearfix mb-15"></div>
                <span class="colorWhite">Processing, Please wait</span>
            </div>
        </div>
    </div>
    <!-- <div class="login-box text-center container-fluid">
        <h2>Verify OTP</h2>
        <div id="loginform" class="mt-30 row">
            @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
            @endif
            <form method="POST" action="{{URL::to('verify-otp')}}">
                @csrf
                <div class="form-group has-feedback col-sm-12 pr-0 pl-0">
                    <input type="password" id="email" class="form-control required" minlength="0" maxlength="6"
                        placeholder="Enter Email OTP" name="email" autocomplete="off" autofocus="">
                </div>
                @if(session('user_type')!= 'MNRE')
                <div class="form-group has-feedback col-sm-12 pr-0 pl-0">
                    <input type="password" id="phone" class="form-control required" minlength="0" maxlength="6"
                        placeholder="Enter Phone OTP" name="phone" autocomplete="off" autofocus="">
                </div>
                @endif
                <div class="clearfix"></div>
                <div>
                </div>
                <button type="submit" class="btn btn-primary">
                    Verify OTP
                </button>

            </form>
        </div>
    </div> -->

    <section class="bio_login_section">
  <div class="container">
    <div class="row pt-5 pb-5">
      <div class="col-lg-3 col-md-2"></div>
      <div class=" col-lg-6 col-md-8 biogas_login_form mt-5 mb-5">
          <div class="row">
            <div class="col-lg-5 col-md-5 left_blk"><div class="user_pswrd_icn"><span> <i class="fa-solid fa-key"></i></span></div></div>
          <div class="col-lg-7 col-md-7 right_blk pt-4 pb-5">
            <h2 style="text-align: center;
            font-weight: 600;">Verify OTP</h2>
            <div id="loader" class="overlay">
        <div class="overlay__inner">
            <div class="overlay__content">
                <span class="spinner"></span>
                <div class="clearfix mb-15"></div>
                <span class="colorWhite">Processing, Please wait</span>
            </div>
        </div>
    </div>
            <div class=" text-center ">
        
        <div id="loginform" class="mt-30 row">
            @if(session()->has('message'))
            <div class="col-md-12">
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
            </div>
            @endif
            <form method="POST" action="{{URL::to('verify-otp')}}">
                @csrf
                <div class="form-group has-feedback col-sm-12 pr-0 pl-0">
                    <input type="password" id="email" class="form-control required" minlength="0" maxlength="6"
                        placeholder="Enter Email OTP" name="email" autocomplete="off" autofocus="">
                </div>
                @if(session('user_type')!= 'MNRE')
                <div class="form-group has-feedback col-sm-12 pr-0 pl-0">
                    <input type="password" id="phone" class="form-control required" minlength="0" maxlength="6"
                        placeholder="Enter Phone OTP" name="phone" autocomplete="off" autofocus="">
                </div>
                @endif
                <div class="clearfix"></div>
                <div>
                </div>
                
                <div class="d-grid mt-3">
                <button type="submit" class="btn btn-success btn-lg">Verify OTP</button>
              </div>
            </form>
        </div>
    </div>
            
          </div>
          </div>
      </div>
      <div class="col-md-3"></div>
    </div>
  </div>
</section>
</section>
@endsection