@extends('layouts.masters.backend')
@section('content')
@section('title', 'Dashboard')

<style  > 
  .dashbord_tab .nav-pills.nav-justified .nav-link{background-color: #efefef;    padding: 10px;border-radius: 0; color: #000000; border-top: 5px solid #dedede !important;}
   .dashbord_tab .nav-pills.nav-justified .nav-link.active{background-color: #ffffff; border-radius: 0;     color: #0982b5; border-top: 5px solid #0982b5 !important;}
   .dashbord_tab  .tab-content.dshbrd_tab_data{background-color: #ffffff;}
   .dashbord_tab .nav-pills.nav-justified .nav-link img{width: 45px;}
   .dashbord_tab .nav-pills.nav-justified .nav-link.active .black{display: none!important;}
   .dashbord_tab .nav-pills.nav-justified .nav-link.active .color{display: block!important;}
   .dashbord_tab .nav-pills.nav-justified .nav-link .color{display: none!important;}
   .dashbord_tab .nav-pills.nav-justified .nav-link .black{display: block!important;}
   .dashbord_tab .nav-pills.nav-justified .nav-link h5{ padding-left: 25px; font-size: 16pt;}
   .dashbord_tab .dashboard .dashbord_blocks .info-card h6 {min-height: auto;line-height: 22px;}
   .dashbord_tab .dashbord_blocks .card-body { min-height: auto; }
   .dashbord_tab .dashboard .dashbord_blocks .sales-card .card-icon.card1 {color: #f97e00;padding-right: 25px;} 
   .dashbord_tab .dashbord_blocks .card {margin-bottom: 20px;}
   .dashbord_tab .dashbord_blocks .number_stng {font-size: 30px;     text-align: center;}
   .dashbord_tab .instltn_info{background: #ffffff;padding: 15px;box-shadow: 0 0 15px #00000024; border-radius: 6px; padding-bottom: 5px; border: 1px solid #dedede;}
   .dashbord_tab .dashbord_blocks .card-body .card-icon.all_info{font-size: 30px; color: #f97e00!important;     position: absolute;  right: 15px; padding-top: 10px;}
   .dashbord_tab .dashboard .dashbord_blocks .info-card h6 {padding-right: 0;}
   .dashbord_tab .dashboard .plantlist .dashbord_blocks .info-card h6{    min-height: 28px;}
   .biogas_plant{ padding: 0 25px;}
   /* .sidebar{
      background-color: #ffffff!important; background: #ffffff!important;
     background: rgb(220, 209, 252);
       background: linear-gradient(90deg, rgb(220, 209, 252) 0%, rgb(255, 255, 255) 100%);
       background: -moz-linear-gradient(90deg, rgb(220, 209, 252) 0%, rgb(255, 255, 255) 100%);
       background: -webkit-linear-gradient(90deg, hsl(255, 88%, 90%) 0%, rgb(255, 255, 255) 100%);
       filter: progid: DXImageTransform.Microsoft.gradient( startColorstr="#F6D5F7", endColorstr="#FBE9D7", GradientType=1 );
   
   } */
   
   /* img.bio_img_sidebar {display: none;} */
   /* .header {background-color: #012970!important;} */
   /* .sidebar-nav .nav-link:hover {background: #cfe0ff;}
   .sidebar-nav .nav-link i {color: #012970;}
   .sidebar-nav .nav-link {color: #012970;} */
   /* .footer_nav.bg-dark {background: #012970 !important;} */
   .dashbord_tab .dashboard .plantlist .dashbord_blocks .info-card .card-body {padding: 10px 10px 10px 10px;}
   .dashbord_tab .dashbord_blocks .card-body {padding: 37px 10px 37px 20px;}

   .mnre_login.dashbord_tab #new_schemes .biogas_plant .dashbord_blocks .card-body {
    padding: 65px 10px 65px 20px;
}
   @media only screen and (min-width: 1440px) and (max-width: 1800px){
     .dashbord_tab .dashbord_blocks .card-body {padding: 15px 10px 15px 10px;}
     
     .dashbord_tab .dashbord_blocks .card-body.d-flex{ display: block !important;}
     .dashbord_tab .dashbord_blocks .card-body .card-icon.all_info{top:20px;}
     .dashbord_tab .dashboard .dashbord_blocks .sales-card .card-icon.card1 {position: relative; padding-right: 0;}
     .dashbord_tab .dashbord_blocks .number_stng {text-align: left;}
   }
   @media only screen and (min-width: 1024px) and (max-width: 1280px){
     .biogas_plant{margin-bottom: 25px;}
   }
   @media only screen and (min-width: 320px) and (max-width: 1023px){
     .biogas_plant{margin-bottom: 25px;}
   }
   
   @media only screen and (min-width: 320px) and (max-width: 500px){
     .dashbord_tab .dashbord_blocks .card-body {padding: 15px 10px 15px 10px;}
     .dashbord_tab .dashbord_blocks .card-body .card-icon.all_info{top:20px;}
     .dashbord_tab .dashbord_blocks .card-body.d-flex{ display: block !important;}
     .dashbord_tab .dashboard .dashbord_blocks .sales-card .card-icon.card1 {position: relative; padding-right: 0;}
     .dashbord_tab .dashbord_blocks .number_stng {text-align: left;}
   }
 </style>

@if(session('password_expired'))
<div id="passwordModal" class="modal fade show" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true" style="display: block; background: rgba(0,0,0,0.5);">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Password Expired</h5>
            </div>
            <div class="modal-body">
                <p>Your password is older than 90 days. Please change your password.</p>
            </div>
            <div class="modal-footer">
                <a href="{{ route('mnre.password.change') }}" class="btn btn-primary">Change Password</a>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.body.classList.add("modal-open");
    });
</script>
@endif



<section>
  <form action="{{url(Auth::getDefaultDriver() )}}" method="post">@csrf              
    <div style="padding: 10px;">
      <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
        <div class="col-md-3 col-sm-6 col-12">
              <div class="form-group">
                <input type="text" class="form-control hasDatepicker" id="from_date" name="filter[from_date]" placeholder="From Date" @if(@$filters['from_date'] && @$filters['from_date']!='')  value="{{$filters['from_date']}}" @endif>
            </div>    
        </div>
        <div class="col-md-3 col-sm-6 col-12">
          <div class="form-group">
            <input type="text" class="form-control hasDatepicker" id="to_date" name="filter[to_date]" placeholder="To Date" @if(@$filters['to_date'] && @$filters['to_date']!='')  value="{{$filters['to_date']}}" @endif>
          </div>
        </div>
        <div class="col-md-3">
            <button class="btn  btn-info pull-right mt-25" id="search">Search</button>
        </div>
      </div>    
    </div>    
  </form>
</section>
<section class="dashbord_tab mnre_login">
  <div class="row">
    <div class="col-xl-12">
      <div style="    border: 1px solid #dedede; background: #ffffff; box-shadow: 0 0 15px #00000021;">
        <ul class="nav nav-pills nav-justified" role="tablist">
          <li class="nav-item ">
            <a class="nav-link active d-flex justify-content-center" data-bs-toggle="pill" href="#new_schemes"><img class="mt-2 mb-2 black" src="{{asset('public/images/biogas-plant.png')}}" alt="biogas icon"> <img class="mt-2 mb-2 color" src="{{asset('public/images/biogas-plant2.png')}}" alt="biogas icon"><h5 class="pt-3">New Scheme From 02-11-2022</h5></a>
          </li>
          <li class="nav-item ">
            <a class="nav-link d-flex justify-content-center" data-bs-toggle="pill" href="#old_schemes"> <img class="mt-2 mb-2 black" src="{{asset('public/images/biogas.png')}}" alt="biogas icon"> <img class="mt-2 mb-2 color" src="{{asset('public/images/biogas2.png')}}" alt="biogas icon"> <h5 class="pt-3">Old Scheme Before 02-11-2022</h5></a>
          </li>
          
        </ul>
      
        <!-- Tab panes -->
        <div class="tab-content dshbrd_tab_data">
          <div id="new_schemes" class="container-fluid tab-pane active">
            <section class="section dashboard pt-3 pb-3 px-3">
     
              <div class="row">
                <div class=" col-xxl-4 plantlist">
               
                  <div class="row">
                 
                    <div class="col-xl-12" style="padding: 0 25px;">
                      <div class="row instltn_info">
                        <h3 class="text-center pt-2 pb-3">Biogas Plant Actions</h3>
                        <div class="col-xxl-12 col-md-12 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body ">
                            
                              <div class="" style="position:relative">
                                <div class="card-icon  card1 ">
                                  <div class="number_stng counter ">{{$data['total_beneficiary']}}</div>
                                </div>
                                <div class="">
                                  <h6>Total Registration Beneficiary</h6>
                                 <a href="{{URL::to('/'.Auth::getDefaultDriver().'/beneficiary-list')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-xxl-12 col-md-12 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body ">
                            
                              <div class="" style="position:relative">
                                <div class="card-icon  card1 ">
                                  <div class="number_stng counter ">{{$data['consumer_interests_new']}}</div>
                                </div>
                                <div class="">
                                  <h6>Application Received For <br> Small Biogas Plant</h6>
                               <a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-list')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-xxl-12 col-md-12 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body ">
                            
                              <div class="" style="position:relative">
                                <div class="card-icon  card1 ">
                                  <div class="number_stng counter ">{{$data['medium_below_interests_new']}}</div>
                                </div>
                                <div class="">
                                  <h6>Application Received For Medium <br> Biogas (Upto 10KW)</h6>
                                 <a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-upto10kw-list')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-xxl-12 col-md-12 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body ">
                            
                              <div class="" style="position:relative">
                                <div class="card-icon  card1 ">
                                  <div class="number_stng counter ">{{$data['medium_above_interests_new']}}</div>
                                </div>
                                <div class="">
                                  <h6>Application Received For Medium <br> Biogas (Above 10KW)</h6>
                                 <a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-above10kw-list')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        
                        
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-xxl-8">
                  <div class="row">
                    <div class="col-xxl-12 col-md-12 col-12 biogas_plant"> 
                      <div class="row instltn_info">

                    <h3 class="text-center pt-2 pb-3">Biogas Plant</h3>
                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/install.png')}}" alt="installation icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>Installed</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=Installation')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>
                              <div class="card-icon all_info">
                                  
                                <div class="number_stng counter "> {{$data['total_installation_new']}}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/inspectionl.png')}}" alt="Inspection icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                
                                <div class="">
                                  <h6>Inspected</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=Inspection')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                <div class="number_stng counter "> {{$data['total_inspection_new']}}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body  d-flex">
                              <img src="{{asset('public/images/varifyl.png')}}" alt="Verify icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>To be Verify</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=To be Verified')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                <div class="number_stng counter "> {{$data['to_be_verified_new']}}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/varifyied.png')}}" alt="Verified icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>Verified/ Subsidy Pending</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=Verified')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>

                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['verified_new']}}</div>
                                </div>
                            </div>
                          </div>
                        </div>

                        {{-- <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/payment_pending.png')}}" alt="Subsidy Pending icon" width="55" height="55" style="margin-right: 10px;" >
                          
                            <div class="">
                                 
                                <div class="">
                                  <h6>Subsidy Pending</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=Subsidy Pending')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['subsidy_pending_new']}}</div>
                                </div>
                            </div>
                          </div>
                        </div> --}}

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/payment_done.png')}}" alt="Subsidy Disbursed icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>Subsidy Disbursed</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=Subsidy Disbursed')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['subsidy_done_new']}}</div>
                                </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/rejected.png')}}" alt="Subsidy Pending icon" width="55" height="55" style="margin-right: 10px;" >
                          
                            <div class="">
                                 
                                <div class="">
                                  <h6>Rejected</h6>
                             <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list?tab=Rejected')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a>
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['mnre_small_biogas_action_rejected_new']}}</div>
                                </div>
                            </div>
                          </div>
                        </div>



                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-4 pt-3">
                  <div style="box-shadow: 0 0 15px #00000024;">
                    <div class="card">
                      <div class="card-body">
                        <h5 class="card-title">Biogas Target for 2022-2023(Category - Wise)</h5>
          
                        <!-- Column Chart -->
                        <div id="columnChart"></div>
          
                        <script>
                          document.addEventListener("DOMContentLoaded", () => {
                            new ApexCharts(document.querySelector("#columnChart"), {
                              series: [{
                                name: 'Allocated Target',
                                data: [{{$data['total_target']}}]
                              }, {
                                name: 'Achieved Target',
                                data: [{{$data['total_achived_new']}}]
                              }],
                              chart: {
                                type: 'bar',
                                height: 350
                              },
                              plotOptions: {
                                bar: {
                                  horizontal: false,
                                  columnWidth: '55%',
                                  endingShape: 'rounded'
                                },
                              },
                              dataLabels: {
                                enabled: false
                              },
                              stroke: {
                                show: true,
                                width: 2,
                                colors: ['transparent']
                              },
                              xaxis: {
                                categories: [''],
                              },
                              yaxis: {
                                title: {
                                  // text: '$ (thousands)'
                                }
                              },
                              fill: {
                                opacity: 1
                              },
                              tooltip: {
                                y: {
                                  formatter: function(val) {
                                    return " " + val + " "
                                  }
                                }
                              }
                            }).render();
                          });
                        </script>
                        <!-- End Column Chart -->
          
                      </div>
                    </div>
                </div>
                </div>
                <div class="col-lg-4 pt-3">
                  <div style="box-shadow: 0 0 15px #00000024;">
                    <div class="card">
                      <div class="card-body">
                        <h5 class="card-title">MNRE Action SNA Medium Biogas</h5>
                        <div>
                          <ul class="nav nav-tabs nav-justified" role="tablist">
                            <li class="nav-item">
                              <a class="nav-link active" data-bs-toggle="pill" href="#medm_bio_blow10kw1">Upto 10kw plant</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" data-bs-toggle="pill" href="#medm_bio_abovw10kw1">Above 10kw plant</a>
                            </li>
                            
                          </ul>
                        
                          <!-- Tab panes -->
                          <div class="tab-content">
                            <div id="medm_bio_blow10kw1" class="container tab-pane active" style="padding: 0;">
                              <div class="col-lg-12">
                                <div class="card">
                                  <div class="card-body">
                          
                      
                                    <!-- Pie Chart -->
                                    <div id="pieChart5502" style="min-height: 301px;" class="echart"></div>
                      
                                    <script>
                                      document.addEventListener("DOMContentLoaded", () => {
                                        echarts.init(document.querySelector("#pieChart5502")).setOption({
                                          title: {
                                            text: '',
                                            subtext: '',
                                            left: 'center'
                                          },
                                          tooltip: {
                                            trigger: 'item'
                                          },
                                          legend: {
                                            orient: 'horizontal',
                                            left: 'left'
                                          },
                                          series: [{
                                            name: 'Access From',
                                            type: 'pie',
                                            radius: '50%',
                                            data: [{
                                                value: {{$data['mnre_medium_below_action_verified_new']}},
                                                name: 'Accepted'
                                              },
                                              {
                                                value: {{$data['mnre_medium_below_action_partial_verified_new']}},
                                                name: 'Partial Accepted'
                                              },
                                              {
                                                value: {{$data['mnre_medium_below_action_rejected_new']}},
                                                name: 'Rejected'
                                              },
                                              {
                                                value: {{$data['mnre_medium_below_action_forward_new']}},
                                                name: 'Forword to SNA'
                                              }
                                            ],
                                            emphasis: {
                                              itemStyle: {
                                                shadowBlur: 10,
                                                shadowOffsetX: 0,
                                                shadowColor: 'rgba(0, 0, 0, 0.5)'
                                              }
                                            }
                                          }]
                                        });
                                      });
                                    </script>
                                    <!-- End Pie Chart -->
                      
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div id="medm_bio_abovw10kw1" class="container tab-pane fade" style="padding: 0;">
                              <div class="col-lg-12">
                                <div class="card">
                                  <div class="card-body">
                                    <h5 class="card-title">Above 10KW Plant</h5>
                      
                                    <!-- Pie Chart -->
                                    <div id="pieChart03" style="min-height: 300px;" class="echart"></div>
                      
                                    <script>
                                      document.addEventListener("DOMContentLoaded", () => {
                                        echarts.init(document.querySelector("#pieChart03")).setOption({
                                          title: {
                                            text: '',
                                            subtext: '',
                                            left: 'center'
                                          },
                                          tooltip: {
                                            trigger: 'item'
                                          },
                                          legend: {
                                            orient: 'horizontal',
                                            left: 'left'
                                          },
                                          series: [{
                                            name: 'Access From',
                                            type: 'pie',
                                            radius: '50%',
                                            data: [{
                                                value: {{$data['mnre_medium_above_action_verified_new']}},
                                                name: 'Verified'
                                              },
                                              {
                                                value: {{$data['mnre_medium_above_action_partial_verified_new']}},
                                                name: 'Partial Verified'
                                              },
                                              {
                                                value: {{$data['mnre_medium_above_action_rejected_new']}},
                                                name: 'Rejected'
                                              },
                                              {
                                                value: {{$data['mnre_medium_above_action_action_forward_new']}},
                                                name: 'Forward to MNRE'
                                              }
                                            ],
                                            emphasis: {
                                              itemStyle: {
                                                shadowBlur: 10,
                                                shadowOffsetX: 0,
                                                shadowColor: 'rgba(0, 0, 0, 0.5)'
                                              }
                                            }
                                          }]
                                        });
                                      });
                                    </script>
                                    <!-- End Pie Chart -->
                      
                                  </div>
                                </div>
                              </div>
                      
                            </div>
                            
                          </div>
                        </div>
                       
          
                      </div>
                    </div>
                </div>
                </div>
                
                <div class="col-lg-4 pt-3">
                  <div style="box-shadow: 0 0 15px #00000024;">
                    <div class="card">
                      <div class="card-body">
                        <h5 class="card-title">SNA Action Medium Biogas</h5>
                        <div>
                          <ul class="nav nav-tabs nav-justified" role="tablist">
                            <li class="nav-item">
                              <a class="nav-link active" data-bs-toggle="pill" href="#medm_bio_blow10kw">Upto 10kw plant</a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" data-bs-toggle="pill" href="#medm_bio_abovw10kw">Above 10kw plant</a>
                            </li>
                            
                          </ul>
                        
                          <!-- Tab panes -->
                          <div class="tab-content">
                            <div id="medm_bio_blow10kw" class="container tab-pane active" style="padding: 0;">
                              <div class="col-lg-12">
                                <div class="card">
                                  <div class="card-body">
                          
                      
                                    <!-- Pie Chart -->
                                    <div id="pieChart55" style="min-height: 301px;" class="echart"></div>
                      
                                    <script>
                                      document.addEventListener("DOMContentLoaded", () => {
                                        echarts.init(document.querySelector("#pieChart55")).setOption({
                                          title: {
                                            text: '',
                                            subtext: '',
                                            left: 'center'
                                          },
                                          tooltip: {
                                            trigger: 'item'
                                          },
                                          legend: {
                                            orient: 'horizontal',
                                            left: 'left'
                                          },
                                          series: [{
                                            name: 'Access From',
                                            type: 'pie',
                                            radius: '50%',
                                            data: [{
                                                value: {{$data['verified_new_below']}},
                                                name: 'Verified'
                                              },
                                              {
                                                value: {{$data['partial_verified_new_below']}},
                                                name: 'Partial Verified'
                                              },
                                              {
                                                value: {{$data['rejected_new_below']}},
                                                name: 'Rejected'
                                              },
                                              {
                                                value: {{$data['forword_new_below']}},
                                                name: 'Forward to MNRE'
                                              }
                                            ],
                                            emphasis: {
                                              itemStyle: {
                                                shadowBlur: 10,
                                                shadowOffsetX: 0,
                                                shadowColor: 'rgba(0, 0, 0, 0.5)'
                                              }
                                            }
                                          }]
                                        });
                                      });
                                    </script>
                                    <!-- End Pie Chart -->
                      
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div id="medm_bio_abovw10kw" class="container tab-pane fade" style="padding: 0;">
                              <div class="col-lg-12">
                                <div class="card">
                                  <div class="card-body">
                                    <h5 class="card-title">Above 10KW Plant</h5>
                      
                                    <!-- Pie Chart -->
                                    <div id="pieChart" style="min-height: 300px;" class="echart"></div>
                      
                                    <script>
                                      document.addEventListener("DOMContentLoaded", () => {
                                        echarts.init(document.querySelector("#pieChart")).setOption({
                                          title: {
                                            text: '',
                                            subtext: '',
                                            left: 'center'
                                          },
                                          tooltip: {
                                            trigger: 'item'
                                          },
                                          legend: {
                                            orient: 'horizontal',
                                            left: 'left'
                                          },
                                          series: [{
                                            name: 'Access From',
                                            type: 'pie',
                                            radius: '50%',
                                            data: [{
                                                value: {{$data['verified_new_above']}},
                                                name: 'Verified'
                                              },
                                              {
                                                value: {{$data['partial_verified_new_above']}},
                                                name: 'Partial Verified'
                                              },
                                              {
                                                value: {{$data['rejected_new_above']}},
                                                name: 'Rejected'
                                              },
                                              {
                                                value: {{$data['forword_new_above']}},
                                                name: 'Forward to MNRE'
                                              }
                                            ],
                                            emphasis: {
                                              itemStyle: {
                                                shadowBlur: 10,
                                                shadowOffsetX: 0,
                                                shadowColor: 'rgba(0, 0, 0, 0.5)'
                                              }
                                            }
                                          }]
                                        });
                                      });
                                    </script>
                                    <!-- End Pie Chart -->
                      
                                  </div>
                                </div>
                              </div>
                      
                            </div>
                            
                          </div>
                        </div>
                       
          
                      </div>
                    </div>
                </div>
                </div>
              </div>
            </section>
          </div>

          
          <div id="old_schemes" class="container-fluid tab-pane fade">
            <section class="section dashboard pt-3 px-3">
              <div class="row">
                <div class=" col-xxl-4 plantlist mb-3">
               
                  <div class="row">
                 
                    <div class="col-xl-12" style="padding: 0 25px;">
                      <div class="row instltn_info">
                        <h3 class="text-center pt-2 pb-3">Biogas Plant Actions</h3>
                        <div class="col-xxl-12 col-md-12 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body ">
                            
                              <div class="" style="position:relative">
                                <div class="card-icon  card1 ">
                                  <div class="number_stng counter ">{{$data['consumer_interests_old']}}</div>
                                </div>
                                <div class="">
                                  <h6>Application Received For Small <br> Biogas Plant</h6>
                                 <a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-old-list')}}"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        
                        
                        
                        
                        
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-xxl-8 mb-3">
                  <div class="row">
                    <div class="col-xxl-12 col-md-12 col-12 biogas_plant"> 
                      <div class="row instltn_info">

                    <h3 class="text-center pt-2 pb-3">SNA Small Biogas Plants Action</h3>
                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/install.png')}}" alt="installation icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>Installation</h6>
                             {{-- <a href=""><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> --}}
                                </div>
                              </div>
                              <div class="card-icon all_info">
                                  
                                <div class="number_stng counter "> {{$data['total_installation_old']}}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/inspectionl.png')}}" alt="Inspection icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                
                                <div class="">
                                  <h6>Inspection</h6>
                             {{-- <a href=""><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> --}}
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                <div class="number_stng counter "> {{$data['total_inspection_old']}}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body  d-flex">
                              <img src="{{asset('public/images/varifyl.png')}}" alt="Verify icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>To be Verify</h6>
                             {{-- <a href=""><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> --}}
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                <div class="number_stng counter "> {{$data['to_be_verified_old']}}</div>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/varifyied.png')}}" alt="Verified icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>Verified</h6>
                             {{-- <a href=""><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> --}}
                                </div>
                              </div>

                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['verified_old']}}</div>
                                </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/payment_pending.png')}}" alt="Subsidy Pending icon" width="55" height="55" style="margin-right: 10px;" >
                          
                            <div class="">
                                 
                                <div class="">
                                  <h6>Subsidy Pending</h6>
                             {{-- <a href=""><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> --}}
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['subsidy_pending_old']}}</div>
                                </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                          <div class="card info-card sales-card">
                            <div class="card-body d-flex">
                              <img src="{{asset('public/images/payment_done.png')}}" alt="Subsidy Disbursed icon" width="55" height="55" style="margin-right: 10px;" >
                            <div class="">
                                 
                                <div class="">
                                  <h6>Subsidy Disbursed</h6>
                             {{-- <a href=""><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> --}}
                                </div>
                              </div>
                              <div class="card-icon all_info ">
                                  <div class="number_stng counter "> {{$data['subsidy_done_old']}}</div>
                                </div>
                            </div>
                          </div>
                        </div>

                        



                      </div>
                    </div>
                  </div>
                </div>
              </div>
               
                
              

              
            </section>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
@push('backend-js')


<!-- Bootstrap Modal -->
<div class="modal fade" id="passwordChangeModal" tabindex="-1" aria-labelledby="passwordChangeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title">Password Expired</h5>
          </div>
          <div class="modal-body">
              <p>Your password has not been updated for 90 days. Please update it now.</p>
          </div>
          <div class="modal-footer">
              <a href="{{ route('mnre.password.change') }}" class="btn btn-primary">Change Password</a>
          </div>
      </div>
  </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@if(Session('force_password_change'))

<script>
    document.addEventListener("DOMContentLoaded", function() {
        $('#passwordChangeModal').modal({
            backdrop: 'static', // Prevent closing by clicking outside
            keyboard: false // Disable ESC key close
        });
        $('#passwordChangeModal').modal('show');
    });
</script>
@endif

<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
   $(document).ready(function() {
       $(function() {
        $( "#from_date" ).datepicker({
         dateFormat: 'dd-mm-yy',
         changeMonth: true, 
         changeYear: true, 
         onSelect: function(selected) {
             $("#to_date").datepicker("option","minDate", selected)
         }       
     });
        $( "#to_date" ).datepicker({
          dateFormat: 'dd-mm-yy',
          changeMonth: true, 
          changeYear: true, 
          onSelect: function(selected) {
           $("#from_date").datepicker("option","maxDate", selected)
       }
   });
    });
       $("#search").click(function(){
        var from_date= document.getElementById('from_date').value;
        var to_date= document.getElementById('to_date').value;
        var eDate = new Date(to_date);
        var sDate = new Date(from_date);
        if(from_date=='')
        {
          alert("Please fill start date.");
            return false;
        }
        if(to_date=='')
        {
          alert("Please fill end date.");
            return false;
        }
        
        if(from_date!= '' && to_date!= '' && sDate> eDate)
        {
            alert("Please ensure that the End Date is greater than or equal to the Start Date.");
            return false;
        }
    });
   }); 
   
</script> 

<script src="{{asset('public/js/apexcharts/apexcharts.min.js')}}"></script>
    <script src="{{asset('public/js/echarts/echarts.min.js')}}"></script>
    <!-- <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script> -->
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script> -->
    <script src="{{asset('public/js/jquery.countup.js')}}"></script>

<script>
  $('.counter').countUp();
</script>

@endpush