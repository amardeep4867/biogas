
<!-- Meta -->
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Favicon -->
<link href="{{ asset('public/assets/img/favicon.png') }}" rel="icon">
<link href="{{ asset('public/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

<!-- Fonts -->
<link href="https://fonts.gstatic.com" rel="preconnect">


<!-- Styles (CSS) -->
<link href="{{ URL::asset('public/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('public/css/all.min.css')}}"
    integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="{{asset('public/assets/css/jquery-ui.css')}}" rel="stylesheet">
<link  href="{{ URL::asset('public/css/select2.min.css') }}" rel="stylesheet">             
<link href="{{ URL::asset('public/assets/css/style.css') }}" rel="stylesheet">
<link href="{{asset('public/css/dashboard.css')}}" rel="stylesheet">  
<link rel="stylesheet" type="text/css"
    href="{{asset('public/css/font-awesome.min.css')}}">
<link rel="stylesheet" href="{{ URL::asset('public/css/custom.css') }}">

<!-- <link href="{{asset('public/css/css.css')}}" rel="stylesheet"> -->


<!-- JavaScript (Load jQuery FIRST) -->
<script src="{{ asset('public/assets/js/jquery.min.js') }}"></script>

<!-- jQuery Plugins -->
<script src="{{ asset('public/assets/js/jquery-ui.js') }}"></script>
<script src="{{ asset('public/js/select2.min.js') }}"></script>       <!-- Moved to correct location -->
<script src="{{ asset('public/assets/js/icheck.min.js') }}"></script>

<!-- <link href="{{ URL::asset('public/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
 <link href="{{ URL::asset('public/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet"> -->
 
<!-- Other JavaScript -->
<script src="{{ asset('public/js/Chart.min.js') }}"></script>
<script src="{{ asset('public/assets/js/main.js') }}"></script>
<script src="{{asset('public/js/custom.js')}}"></script>


