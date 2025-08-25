<!DOCTYPE html>
<html>
<head>
    <title>Ministry of New and Renewable Energy,Biogas,Goverment of India for Biogas</title>
    @include('layouts.partials.frontend._head')
    <link rel="stylesheet" href="{{ URL::asset('public/css/style.css') }}">
    @yield('styles')
</head>

<body id="home-body" onload="">
    <div>
        <!--Application Header-->
        @include('layouts.partials.frontend._header')
        <!--Page Content Main-->
        <section id="content">
            <div id="loader" class="overlay" style="display:none">
                <div class="overlay__inner">
                    <div class="overlay__content">
                        <span class="spinner"></span>
                        <div class="clearfix mb-15"></div>
                        <span class="colorWhite">Processing, Please wait</span>
                    </div>
                </div>
            </div>
            @yield('content')
        </section>
        @if(Session::has('msg'))
        <div class="clearfix"></div>
        @include('layouts.partials.modals.msgModal')
        @endif
        <div class="clearfix"></div>
        <!--Footer of Application-->
        @include('layouts.partials.frontend._footer')
    </div>
    <!--Has all the scripts already attached-->
    @include('layouts.partials.frontend._base')
    <!--Custom scripts for particular pages-->
    @yield('scripts')
</body>

</html>