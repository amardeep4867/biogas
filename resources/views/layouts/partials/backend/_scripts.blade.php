<script src=
"https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js" >
    </script>
    <link href=
'https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/ui-lightness/jquery-ui.css'
          rel='stylesheet'>
    <script src=
"https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" >
    </script>

{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}
<script src="{{asset('public/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{asset('public/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js')}}"></script>


<!-- <script type="text/javascript" src="{{asset('public/js/jquery.dataTables.min.js')}}"></script> -->
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="{{asset('public/js/jquery.validate.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/js/password-validation.js')}}"></script>
<script type="text/javascript" src="{{asset('public/js/select2.full.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/js/bootstrap-datepicker.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/js/adminlte.min.js')}}"></script>
<script type="text/javascript">

var baseUrl = '{{URL::to("/")}}';

</script>
<script src="{{asset('public/js/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{asset('public/js/echarts/echarts.min.js')}}"></script>
<script src="{{asset('public/js/jquery.countup.js')}}"></script>

<script src="{{asset('public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script type="text/javascript" src="{{asset('public/js/common.js')}}"></script>

@stack('backend-js')