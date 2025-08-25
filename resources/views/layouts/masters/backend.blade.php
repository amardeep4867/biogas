<!DOCTYPE html>
<html>
@include('layouts.partials.backend._head')

<body class="hold-transition skin-black-light sidebar-mini" onload="startTime()">
    <div class="wrapper">
        <div id="loader" class="overlay">
            <div class="overlay__inner">
                <div class="overlay__content">
                    <span class="spinner"></span>
                    <div class="clearfix mb-15"></div>
                    <span class="colorWhite">Processing, Please wait</span>
                </div>
            </div>
        </div>
        @include('layouts.partials.backend._header')
        @include('layouts.partials.backend._sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    {{-- @yield('title') --}}
                    @yield('button')
                </h1>
            </section>
            <section class="content">
                <main id="main" class="main">

                    {{-- @if(!Request::is('dashboard')) --}}
                    <a href="{{ url()->previous() }}" class="btn btn-info">
                        <span class="btn-icon-wrapper pr-2 opacity-7">
                            <i class="fa fa-arrow-left"></i>
                        </span> 
                    </a>
                    {{-- @endif --}}

                    @yield('content')
                    <nav class="navbar navbar-expand-sm bg-dark navbar-dark fixed-bottom footer_nav">
                        <div class="container-fluid d-flex justify-content-center">
                            <div class="copyright-content d-flex align-items-center justify-content-center">
                                <img class="footer_nic_logo" src="{{ asset('public/assets/img/iconic_logo_v2.png')}}">
                                <div> Portal Content Managed by <strong> <a
                                            title="GoI, External Link that opens in a new window"
                                            href="https://mnre.gov.in"><strong>Ministry of New and Renewable
                                                Energy</strong></a></strong>
                                    <br><span>Designed, Developed and Hosted by <a
                                            title="NIC, External Link that opens in a new window"
                                            href="https://www.nic.in"><strong class="highlight_text_blue">National
                                                Informatics Centre (NIC)</strong></a></span>
                                </div>



                            </div>
                        </div>
                    </nav>
                </main>
            </section>
        </div>
        @include('layouts.partials.backend._modals')
        @include('layouts.partials.modals.association')
        @include('layouts.partials.modals.systemApprove')
        @include('layouts.partials.backend._scripts')
           <script src=" {{asset('public/assets/js/main.js')}}"></script>
    </div>
</body>

</html>