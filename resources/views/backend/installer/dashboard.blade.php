@extends('layouts.masters.backend')
@section('title', 'Dashboard')
@section('content')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver())}}">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>
<section class="section dashboard">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-xxl-3 col-md-6 col-12 dashbord_blocks">
              <div class="card info-card sales-card">
                <div class="card-body grdnt1">
                <img class="card-img-absolute" src="{{ URL::asset('public/assets/img/Untitled-1.png') }}">
                  <div class=""  style="position:relative">
                    <div class="card-icon  card1 ">
                      <div class="number_stng ">{{$data['total_application']}}</div>
                    </div>
                    <div class="">
                      <h6>Total Applications</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xxl-3 col-md-6 col-12 dashbord_blocks">
              <div class="card info-card sales-card">
                <div class="card-body grdnt4">
                <img class="card-img-absolute" src="{{ URL::asset('public/assets/img/Untitled-1.png') }}">
                  <div class=""  style="position:relative">
                    <div class="card-icon  card1 ">
                      <div class="number_stng ">{{$data['total_installed_application']}}</div>
                    </div>
                    <div class="">
                      <h6>Total Installed Applications</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
