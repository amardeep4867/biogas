<?php
    $segments = request()->segments();
   
    $query_str1= (!empty($segments[1]))? $segments[1] : '';
    
   //  $request_url_2= (!empty($segments[2]))? $segments[2] : '';
   //  $current_url=Route::current()->uri();
   // // $checkPermission=checkPermission($current_url);
   
   //  $request_url=$query_str1;
   //  $open = getSidebar($request_url);

   //  $userData = getLoginUserData();
   //  $uid = $userData['user_id'];
    
   //  $superadminId = getSuperAdminId();
   //  $managerId = getManagerId();
   //  $masterPermission = false;
   //  if ($superadminId == $userData['role_id'] || $managerId == $userData['role_id']) {
   //  $masterPermission = true;
   //  }
?>
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link " href="{{URL::to('/'.Auth::getDefaultDriver())}}">
                <i class="fa-solid fa-table-cells-large"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @if (Auth::guard('beneficiary')->check())
        <li class="nav-item">
            <a class="nav-link collapsed " data-bs-target="#components-nav" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-arrows-spin"></i><span>New Application</span>
            </a>
            <ul id="components-nav" class="nav-content collapse child_dropdown" data-bs-parent="#sidebar-nav" style="">
                <li class="nav-item">
                    <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')}}">
                        <i class="fa-regular fa-circle"></i><span>Small Biogas Plant (1 M^3 to 25 M^3)</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-target="#components-nav2" data-bs-toggle="collapse" href="#"
                        aria-expanded="false">
                        <i class="fa-solid fa-arrows-spin"></i><span>Medium Biogas Plant ( Above 25 M^3 to 2500
                            M^3)</span>
                    </a>
                    <ul id="components-nav2" class="nav-content collapse sub_child_dropdown"
                        data-bs-parent="#sidebar-nav2" style="">
                        <li class="nav-item">
                            <a class="nav-link collapsed"
                                href="{{URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlants')}}">
                                <i class="fa-regular fa-circle"></i><span>Projects upto 10 kW </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link collapsed"
                                href="{{URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlantsAbove10KW')}}">
                                <i class="fa-regular fa-circle"></i><span>Projects above 10kW</span>
                            </a>
                        </li>


                    </ul>
                </li>


            </ul>
        </li>

        <!-- <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')}}">
                <i class="fa-solid fa-user-check"></i>
                <span>Small Biogas Plant</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlants')}}">
                <i class="fa-solid fa-user-check"></i>
                <span>Medium Biogas (Upto10KW)</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed"
                href="{{URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlantsAbove10KW')}}">
                <i class="fa-solid fa-user-check"></i>
                <span>Medium Biogas (Above10KW)</span>
            </a>
        </li> -->
        @endif
        @if (Auth::guard('mnre')->check() || Auth::guard('state-implementing-agency')->check())


        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#"
                aria-expanded="false">
                <i class="fa-solid fa-arrows-spin"></i><span>Users</span>
            </a>
            <ul id="components-nav"
                class="nav-content collapse  @if(in_array($query_str1,array('mnre-user-list','state-implementing-agency-list','localbody-list','installer-list','inspector-list'))) show @endif"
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
                <i class="fa-solid fa-arrows-spin"></i><span>Consumer Interests</span>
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
                <li class="nav-item">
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
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/systems')}}">
                <i class="fa-solid fa-gears"></i>
                <span>Systems</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/'.Auth::getDefaultDriver().'/system-maintenance')}}">
                <i class="fa-solid fa-arrows-spin"></i>
                <span>Operation Maintenance</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link collapsed" href="{{URL::to('/mnre/audit-trail')}}"><i class="fa fa-history"></i>
                <span>Audit Trail</span></a>
        </li>@endif
        @if (Auth::guard('installer')->check())
        <li class="nav-item">
            <a href="{{URL::to('/'.Auth::getDefaultDriver().'/consumer-interest-form')}}" class="nav-link collapsed"><i
                    class="fa fa-user-circle"></i> <span>Consumer Interest Form</span></a>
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