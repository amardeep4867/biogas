@extends('layouts.masters.home')
@section('content')

<style type="text/css">.color{color: red;}</style>

<section class="bio_login_section">
  <div class="container">
    <div class="row pt-5 pb-5">
      <div class="col-lg-3 col-md-2"></div>
      <div class=" col-lg-6 col-md-8 biogas_login_form mt-5 mb-5">
          <div class="row">
            <div class="col-lg-5 col-md-5 left_blk"><div class="user_pswrd_icn"><span> <i class="fa-solid fa-key"></i></span></div></div>
          <div class="col-lg-7 col-md-7 right_blk pt-4 pb-5">
            <h2 style="text-align: center;
            font-weight: 600;">Change Password</h2>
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
    <div class=" text-center ">
       
        <div id="loginform" class="mt-30 row">
            @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
            @endif
            <form method="POST" action="{{URL::to('change-password')}}">
                @csrf
                <div class="form-group has-feedback col-sm-12 pr-0 pl-0 pb-3 ">
                    <input type="password" id="password" class="form-control required " placeholder="Enter New password"
                        name="password" autocomplete="off" autofocus="">
                </div>

                <div class="form-group has-feedback col-sm-12 pr-0 pl-0 pb-3">
                    <input type="password" id="confirm-password" class="form-control required"
                        placeholder="Enter confirm password" name="confirm-password" autocomplete="off" autofocus="">
                </div>

                <div class="clearfix"></div>
                <div>
                </div>
                
                <div class="d-grid">
                <input type="submit" name="submit" Value="Submit" class="btn btn-success btn-lg">
              </div>
            </form>
        </div>
    </div>
</section>
            
          </div>
          </div>
      </div>
      <div class="col-md-3"></div>
    </div>
  </div>
</section>
@endsection