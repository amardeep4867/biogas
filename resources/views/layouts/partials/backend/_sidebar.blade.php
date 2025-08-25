<?php
    $segments = request()->segments();
    $query_str= (!empty($segments[0]))? $segments[0] : '';
    $query_str1= (!empty($segments[1]))? $segments[1] : '';
?>
<style>
    .activeMenu{background: #b1e8ff;}
    </style>

@php
    $disableSidebar = Session::has('force_password_change') ? 'pointer-events: none; opacity: 0.5;' : '';
@endphp

<aside id="sidebar" class="sidebar" style="{{ $disableSidebar }}">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item ">
            <a class="nav-link " href="{{URL::to('/'.Auth::getDefaultDriver())}}">
                <i class="fa-solid fa-table-cells-large"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @if (Auth::guard('beneficiary')->check())
        @php
        $dashboard = new App\Utils\Dashboard();
        $data = $dashboard->getBeneficiaryDashboardData();
        @endphp

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                  <i class="fa-solid fa-file-lines"></i><span>Application</span>
            </a>
            <ul id="components-nav" class="nav-content collapse child_dropdown @if(in_array($query_str1,array('smallBiogasPlants','mediumBiogasPlants','mediumBiogasPlantsAbove10KW'))) show @endif" data-bs-parent="#sidebar-nav" style="" >
                <li class="nav-item @if(in_array($query_str1,array('smallBiogasPlants'))) activeMenu @endif">
                     @if($data['small_installer'])
                    <a class="nav-link collapsed"  href="{{URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')}}">
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Plant (1 M<sup>3</sup> to 25 M<sup>3</sup>)</span>
                    </a>
                     @elseif($data['small_application_exist'])
                    <a class="nav-link collapsed"  href="{{URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')}}">
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Plant (1 M<sup>3</sup> to 25 M<sup>3</sup>)</span>
                    </a>
                    @else
                    <a class="nav-link collapsed" id="newApp"  href="{{URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')}}">
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Plant (1 M<sup>3</sup> to 25 M<sup>3</sup>)</span>
                    </a>
                    @endif
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas Plant ( Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>)</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse sub_child_dropdown  @if(in_array($query_str1,array('mediumBiogasPlants','mediumBiogasPlantsAbove10KW'))) show @endif"
                        data-bs-parent="#sidebar-nav2" style="">
                        <li class="nav-item @if(in_array($query_str1,array('mediumBiogasPlants'))) activeMenu @endif">
                            <a class="nav-link collapsed"
                                href="{{URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlants')}}">
                                <i class="fa-regular fa-circle"></i><span>Projects upto 10 kW </span>
                            </a>
                        </li>
                        <li class="nav-item @if(in_array($query_str1,array('mediumBiogasPlantsAbove10KW'))) activeMenu @endif">
                            <a class="nav-link collapsed"
                                href="{{URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlantsAbove10KW')}}">
                                <i class="fa-regular fa-circle"></i><span>Projects above 10kW</span>
                            </a>
                        </li>


                    </ul>
                </li>


            </ul>
        </li>
 <li class="nav-item">
            <a class="nav-link collapsed " data-bs-target="#components-nav" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
               <i class="fa-solid fa-file-waveform"></i><span>Track Application</span>
            </a>
            <ul id="components-nav" class="nav-content collapse child_dropdown @if(in_array($query_str1,array('dbt','get-dbt-data'))) show @endif" data-bs-parent="#sidebar-nav" style="" >
                <li class="nav-item @if(in_array($query_str1,array('track-application-small'))) activeMenu @endif">
                    <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/track-application-small')}}">
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Plant (10 M^3 to 25 M^3)</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas Plant ( Above 25 M^3 to 2500
                            M^3)</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse sub_child_dropdown  @if(in_array($query_str1,array('track-application-medium-upto10kw','track-application-medium-above10kw'))) show @endif"
                        data-bs-parent="#sidebar-nav2" style="">
                        <li class="nav-item @if(in_array($query_str1,array('track-application-medium-upto10kw'))) activeMenu @endif">
                            <a class="nav-link collapsed"
                                href="{{URL::to('/'.Auth::getDefaultDriver().'/track-application-medium-upto10kw')}}">
                                <i class="fa-regular fa-circle"></i><span>Projects upto 10 kW </span>
                            </a>
                        </li>
                        <li class="nav-item @if(in_array($query_str1,array('track-application-medium-above10kw'))) activeMenu @endif">
                            <a class="nav-link collapsed"
                                href="{{URL::to('/'.Auth::getDefaultDriver().'/track-application-medium-above10kw')}}">
                                <i class="fa-regular fa-circle"></i><span>Projects above 10kW</span>
                            </a>
                        </li>


                    </ul>
                </li>


            </ul>
        </li> 
         <li class="nav-item ">
            <a class="nav-link " href="{{URL::to('/'.Auth::getDefaultDriver().'/bank-detail')}}">
                <i class="fa-solid fa-table-cells-large"></i>
                <span>Bank Detail</span>
            </a>
        </li> 
         
         <li class="nav-item ">
            <a class="nav-link" href="{{URL::to('/'.Auth::getDefaultDriver().'/complaint-list')}}">
                <i class="fa-solid fa-table-cells-large"></i>
                <span>complaints List</span>
            </a>
        </li>         
        @endif

        @if (Auth::guard('mnre')->check())
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
               <i class="fa-solid fa-users"></i><span>Users</span>
            </a>
            <ul id="components-nav"
                class="nav-content collapse  @if(in_array($query_str1,array('mnre-user-list','state-implementing-agency-list','localbody-list','installer-list','inspector-list','beneficiary-list'))) show @endif"
                data-bs-parent="#sidebar-nav" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/mnre-user-list')}}"
                        @if($query_str1=='mnre-user-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>MNRE Users</span>
                    </a>
                </li>
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/state-implementing-agency-list')}}"
                        @if($query_str1=='state-implementing-agency-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>State Implementing Agencies</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/installer-list')}}"
                        @if($query_str1=='installer-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Installers</span>
                    </a>
                </li>
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/inspector-list')}}"
                        @if($query_str1=='inspector-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Inspectors</span>
                    </a>
                </li> -->
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/beneficiary-list')}}"
                        @if($query_str1=='beneficiary-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Beneficiary</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-user-tie"></i><span>Consumer Interests</span>
            </a>
            <ul id="components-nav5"
                class="nav-content collapse @if(in_array($query_str1,array('small-biogas-list','medium-biogas-10KW-list','viewAbove-10KW','displayAbove10KW','displayBelow10KW','small-biogas'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list')}}"
                        @if($query_str1=='small-biogas-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Application</span>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas Application</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse show" data-bs-parent="#sidebar-nav2"
                        style="padding-left: 15px;">
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-biogas-10KW-list')}}"
                                @if($query_str1=='medium-biogas-10KW-list' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/viewAbove-10KW')}}"
                                @if($query_str1=='viewAbove-10KW' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Above 10KW</span>
                            </a>
                        </li>
                    </ul>
                </li> -->
            </ul>
        </li>
         <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/manage-target-list')}}">
               <i class="fa-solid fa-gears"></i>
                <span>Manage Target</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav7" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-user-tie"></i><span>Monthly Progress Report</span>
            </a>
            <ul id="components-nav7"
                class="nav-content collapse @if(in_array($query_str1,array('monthly-report-small-biogas-plant'))) show @endif"
                data-bs-parent="#sidebar-nav7" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/monthly-report-small-biogas-plant')}}"
                        @if($query_str1=='monthly-report-small-biogas-plant-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas plants</span>
                    </a>
                </li>
                
            </ul>
        </li> 
         <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav8" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-user-tie"></i><span>Yearly Progress Report</span>
            </a>
            <ul id="components-nav8"
                class="nav-content collapse @if(in_array($query_str1,array('yearly-report-small-biogas-plant'))) show @endif"
                data-bs-parent="#sidebar-nav8" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/yearly-report-small-biogas-plant')}}"
                        @if($query_str1=='yearly-report-small-biogas-plant' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas plants</span>
                    </a>
                </li>
                
            </ul>
        </li> 
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/feedback')}}">
                <i class="fa-solid fa-user-pen"></i>              
                <span>User Feedback</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-user-tie"></i><span>DBT</span>
            </a>
            <ul id="components-nav5"
                class="nav-content collapse @if(in_array($query_str1,array('dbt','create-dbt','get-dbt-data','generate-dbt-data','dbtMnreList'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/dbt')}}"
                        @if($query_str1=='dbt' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>DBT List</span>
                    </a>
                </li>
                 <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/dbtMnreList')}}"
                        @if($query_str1=='dbtMnreList' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>DBT MNRE List</span>
                    </a>
                </li>
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/get-dbt-data')}}"
                        @if($query_str1=='get-dbt-data' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>DBT Pending Month</span>
                    </a>
                </li>
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/generate-dbt-data')}}"
                        @if($query_str1=='generate-dbt-data' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Send DBT Data</span>
                    </a>
                </li>
                
            </ul>
        </li>

        {{-- <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/report')}}">
                <i class="fa-solid fa-user-pen"></i>              
                <span>Report</span>
            </a>
        </li> --}}

      
        <!--  <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/mnre/audit-trail')}}"><i class="fa fa-history"></i>
                <span>Audit Trail</span></a>
        </li> -->
       
       <!--  <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav6" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                 <i class="fa-solid fa-file-lines"></i><span>Consolidate Reports</span>
            </a>
            <ul id="components-nav6"
                class="nav-content collapse @if(in_array($query_str1,array('small-biogas-list','medium-biogas-10KW-list','viewAbove-10KW','displayAbove10KW','displayBelow10KW','small-biogas','reports-small-biogas'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-small-biogas')}}"
                        @if($query_str1=='small-biogas-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse show" data-bs-parent="#sidebar-nav2"
                        style="padding-left: 15px;">
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-medium-below10kw-biogas')}}"
                                @if($query_str1=='medium-biogas-10KW-list' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-medium-above10kw-biogas')}}"
                                @if($query_str1=='viewAbove-10KW' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Above 10KW</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </li>
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav8" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
               <i class="fa-solid fa-file-excel"></i><span>Rejected Application</span>
            </a>
            <ul id="components-nav8"
                class="nav-content collapse @if(in_array($query_str1,array('small-biogas-status-application/rejected','medium-upto10KW-biogas-status-application/rejected','medium-above10KW-biogas-status-application/rejected'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-status-application/rejected')}}"
                        @if($query_str1=='small-biogas-status-application/rejected' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse show" data-bs-parent="#sidebar-nav2"
                        style="padding-left: 15px;">
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-upto10KW-biogas-status-application/rejected')}}"
                                @if($query_str1=='medium-upto10KW-biogas-status-application/rejected' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-above10KW-biogas-status-application/rejected')}}"
                                @if($query_str1=='medium-above10KW-biogas-status-application/rejected') class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Above 10KW</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </li> -->
        <!-- <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav9" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
               <i class="fa-solid fa-file-excel"></i><span>Monthly Progress Report</span>
            </a>
            <ul id="components-nav9"
                class="nav-content collapse @if(in_array($query_str1,array('small-biogas-status-application/rejected','medium-upto10KW-biogas-status-application/rejected','medium-above10KW-biogas-status-application/rejected'))) show @endif"
                data-bs-parent="#sidebar-nav9" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/monthly-report-small-biogas-plant-list')}}"
                        @if($query_str1=='monthly-report-small-biogas-plant-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Plants</span>
                    </a>
                </li>
            </ul>
        </li> -->
        @endif
         @if (Auth::guard('state-implementing-agency')->check())
         <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-users"></i><span>Users</span>
            </a>
            <ul id="components-nav"
                class="nav-content collapse  @if(in_array($query_str1,array('mnre-user-list','state-implementing-agency-list','localbody-list','installer-list','inspector-list','beneficiary-list'))) show @endif"
                data-bs-parent="#sidebar-nav" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/installer-list')}}"
                        @if($query_str1=='installer-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Installers</span>
                    </a>
                </li>
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/inspector-list')}}"
                        @if($query_str1=='inspector-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Inspectors</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav5" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-user-tie"></i><span>Consumer Interests</span>
            </a>
            <ul id="components-nav5"
                class="nav-content collapse @if(in_array($query_str1,array('small-biogas-list','medium-biogas-10KW-list','viewAbove-10KW','displayAbove10KW','displayBelow10KW','small-biogas'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list')}}"
                        @if($query_str1=='small-biogas-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Application</span>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas Application</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse show" data-bs-parent="#sidebar-nav2"
                        style="padding-left: 15px;">
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-biogas-10KW-list')}}"
                                @if($query_str1=='medium-biogas-10KW-list' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/viewAbove-10KW')}}"
                                @if($query_str1=='viewAbove-10KW' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Above 10KW</span>
                            </a>
                        </li>
                    </ul>
                </li> -->
            </ul>
        </li>
       <!-- <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav6" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
               <i class="fa-solid fa-file-lines"></i><span>Approved Applications</span>
            </a>
            <ul id="components-nav6"
                class="nav-content collapse @if(in_array($query_str1,array('reports-small-biogas','report-medium-below10kw-biogas','report-medium-above10w-biogas'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-medium-below10kw-biogas')}}"
                                @if($query_str1=='medium-biogas-10KW-list' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-medium-above10w-biogas')}}"
                                @if($query_str1=='viewAbove-10KW' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Above 10KW</span>
                            </a>
                        </li> -->
                
              <!--   <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/reports-small-biogas')}}"
                        @if($query_str1=='small-biogas-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas</span>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse show" data-bs-parent="#sidebar-nav2"
                        style="padding-left: 15px;">
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-medium-below10kw-biogas')}}"
                                @if($query_str1=='medium-biogas-10KW-list' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/report-medium-above10w-biogas')}}"
                                @if($query_str1=='viewAbove-10KW' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Above 10KW</span>
                            </a>
                        </li>
                    </ul>
                </li> -->
            <!-- </ul>
        </li> -->
      <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav7" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-user-tie"></i><span>Monthly Progress Report</span>
            </a>
            <ul id="components-nav7"
                class="nav-content collapse @if(in_array($query_str1,array('monthly-report-small-biogas-plant'))) show @endif"
                data-bs-parent="#sidebar-nav7" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/monthly-report-small-biogas-plant')}}"
                        @if($query_str1=='monthly-report-small-biogas-plant-list' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas plants</span>
                    </a>
                </li>
                
            </ul>
        </li> 
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav8" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                 <i class="fa-solid fa-file-excel"></i><span>Rejected Application</span>
            </a>
            <ul id="components-nav8"
                class="nav-content collapse @if(in_array($query_str1,array('small-biogas-status-application/rejected','medium-upto10KW-biogas-status-application/rejected','medium-above10KW-biogas-status-application/rejected'))) show @endif"
                data-bs-parent="#sidebar-nav5" style="">
                <li>
                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-status-application/rejected')}}"
                        @if($query_str1=='small-biogas-status-application/rejected' ) class="active" @endif>
                        <i class="fa-regular fa-circle"></i><span>Small Biogas</span>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse show" data-bs-parent="#sidebar-nav2"
                        style="padding-left: 15px;">
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-upto10KW-biogas-status-application/rejected')}}"
                                @if($query_str1=='medium-upto10KW-biogas-status-application/rejected' ) class="active" @endif>
                                <i class="fa-regular fa-circle"></i><span>Project Below 10KW</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-above10KW-biogas-status-application/rejected')}}"
                                @if($query_str1=='medium-above10KW-biogas-status-application/rejected') class="active" @endif>
                                <i class="fa-solid fa-file-lines"></i><span>Project Above 10KW</span>
                            </a>
                        </li>
                    </ul>
                </li> -->
            </ul>
        </li>
        
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/dbt')}}">
                <i class="fa-solid fa-user-pen"></i>              
                <span>DBT</span>
            </a>
        </li>
         {{-- <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/report')}}">
                <i class="fa-solid fa-user-pen"></i>              
                <span>Report</span>
            </a>
        </li> --}}
        @endif
        @if (Auth::guard('installer')->check())
        <li class="nav-item">
            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/assign-application')}}" class="nav-link collapsed"><i
                    class="fa fa-user-circle"></i> <span>Assigned Applications</span></a>
        </li>
        @endif
    </ul>
    <img class="bio_img_sidebar" src="{{asset('public/assets/img/bio_img_sidebar.png')}}">

</aside>

<!-- <aside class="main-sidebar"> -->



<!-- sidebar: style can be found in sidebar.less -->








<!-- <section class="sidebar">
    <ul class="sidebar-menu" data-widget="tree">
        <li>
            <a href="{{URL::to('/'.Auth::getDefaultDriver())}}"><i class="fa fa-dashboard"></i>
                <span>Dashboard</span></a>
        </li>
        {{-- Users --}}
        @if (Auth::guard('mnre')->check() || Auth::guard('state-implementing-agency')->check() ||
        Auth::guard('localbody')->check())
        <li class="treeview">
            <a href="#"><i class="fa fa-users"></i><span>Users</span></a>
            <ul class="treeview-menu">
                @if (Auth::guard('mnre')->check())
                <li><a href="{{URL::to('/'.Auth::getDefaultDriver().'/mnre-user-list')}}"><i
                            class="fa fa-user-plus"></i>MNRE Users</a></li>
                <li><a href="{{URL::to('/'.Auth::getDefaultDriver().'/state-implementing-agency-list')}}"><i
                            class="fa fa-user-plus"></i>State Implementing Agencies</a></li>
                @endif
                @if (Auth::guard('mnre')->check() || Auth::guard('state-implementing-agency')->check())
                <li><a href="{{URL::to('/'.Auth::getDefaultDriver().'/localbody-list')}}"><i
                            class="fa fa-user-plus"></i>Local Bodies</a></li>
                @endif
                @if (Auth::guard('mnre')->check() || Auth::guard('state-implementing-agency')->check() ||
                Auth::guard('localbody')->check())
                <li><a href="{{URL::to('/'.Auth::getDefaultDriver().'/installer-list')}}"><i
                            class="fa fa-user-plus"></i>Installers</a></li>
                <li><a href="{{URL::to('/'.Auth::getDefaultDriver().'/inspector-list')}}"><i
                            class="fa fa-user-plus"></i>Inspectors</a></li>
                @endif
            </ul>
        </li>
        <li>
            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/consumer-list')}}"><i class="fa fa-globe"></i>
                <span>Consumer Interests</span></a>
        </li> -->








<!-- small biogas intrest list -->







<!-- <li>
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/small-biogas-list')}}"><i class="fa fa-globe"></i>
                    <span>Small Biogas Intrests</span></a>
            </li>
            <li>
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/medium-biogas-10KW-list')}}"><i
                        class="fa fa-globe"></i>
                    <span>Medium Biogas Intrests(Below10KW)</span></a>
            </li>
            <li>
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/viewAbove-10KW')}}"><i class="fa fa-globe"></i>
                    <span>Medium Biogas Intrests(Above10KW)</span></a>
            </li>
            @endif
            @if (Auth::guard('installer')->check())
            <li>
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/consumer-interest-form')}}"><i
                        class="fa fa-user-circle"></i> <span>Consumer Interest Form</span></a>
            </li>
            @endif
            <li>
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/systems')}}"><i class="fa fa-gears"></i>
                    <span>Systems</span></a>
            </li>
            @if (Auth::guard('mnre')->check())
            <li>
                <a href="{{URL::to('/mnre/audit-trail')}}"><i class="fa fa-wrench"></i>
                    <span>Audit Trail</span></a>
            </li>
            @endif
            @if (Auth::guard('mnre')->check() || Auth::guard('state-implementing-agency')->check() ||
            Auth::guard('localbody')->check() || Auth::guard('installer')->check())
            <li>
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/system-maintenance')}}"><i class="fa fa-wrench"></i>
                    <span>Operation maintenance</span></a>
            </li>
            @endif
        </ul>
        <div id="side-sticker">
            <a href="https://faqs.solar/about-the-programme">
                <span><b>Developed under</b></span>
                <div class="clearfix"></div>
                <img class="w95 mb-5" src="{{URL::asset('public/images/footer.png')}}">
            </a>
        </div>
    </section>
</aside> -->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.body.classList.add("modal-open");
    });
</script>

<script>
    $(document).ready(function () {
    const redirectURL = "{{ URL::to('/' . Auth::getDefaultDriver() . '/smallBiogasPlants') }}";

    // Show modal when link is clicked
    $('#newApp').on('click', function (e) {
      e.preventDefault();
      $('#instructionModal').modal('show');
    });

    // Enable Proceed button only when checkbox is checked
    $('#acceptCheckbox').on('change', function () {
      $('#proceedBtn').prop('disabled', !this.checked);
    });

    // Redirect on clicking Proceed
    $('#proceedBtn').on('click', function () {
      window.location.href = redirectURL;
    });
  });
  </script>
