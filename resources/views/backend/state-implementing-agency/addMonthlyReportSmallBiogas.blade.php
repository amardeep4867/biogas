@extends('layouts.masters.backend')
@section('content')
@php      
 @endphp
<div class="mt-5">
    <h3>Monthly Progress Report of Setting up small Biogas Plants ( for 1 to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        @include('layouts.partials.backend._flash')
<div class=" px-2 mt-3">
    
   {{-- <div style="height:20px;"></div>
   <div id=""></div>
   <button onclick="monthlyReportDownload()">Download</button>
   <div style="height:20px;"></div> --}}

    <div class="col-md-12 inner_table_form" id="thirdDiv">
        <p style="text-align: center;">Name of PIA - {{Auth::user()->name}}</p>
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
               <form method="post">
                @csrf
               <tr>
               <th>Annual Target Allocated</th>
               {{-- <td id="first_1"> </td> --}}
               <td>{{$annualTarget}}
           </td>
           </tr> 
           
           {{-- <tr>
               <th>No of Biogas plants installed ( 1 to 25 M<sup>3</sup>)</th>
               <td id="first_1"></td>
               <td id="first_2"></td>
               <td id="first_3"></td>
               <td id="first_4"></td>
               
           </tr>
           <tr>
               <th>Cumulative biogas plant installed upto this reported month </th>
               <td id="second_1"></td>
               <td id="second_2"></td>
               <td id="second_3"></td>
               <td id="second_4"></td>              
           </tr>
           <tr>
               <th>Nos. of Biogas plants connected with sanitary toilets</th>
               <td id="third_1"></td>
               <td id="third_2"></td>
               <td id="third_3"></td>
               <td id="third_4"></td>               
           </tr>
           <tr>
               <th>No of plant connected with biogas slurry filter unit</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr>
          

           <tr>
               <th>No of beneficiary for which CFA disbursed via DBT route </th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr>
           <tr>
               <th>Amount disbursed to biogas users via DBT route </th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr>
          <!--  <tr>
               <th>Details of Biogas Training conducted with consultation of BDTC</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr> -->
            <tr>
               <th>No of Training & Type of Training Course</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr>
           <tr>
               <th>Cumulative total Nos. of villages covered under the Scheme so far</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr> --}}
           <!-- <tr>
               <th>Outcomes of the conducted biogas training courses & response /issues of BDTC regarding assistance</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr> -->
       </form>
            </tbody>
        </table>
        
    </div>
    
    <table>
    <form action="{{URL::to('/'.Auth::getDefaultDriver().'/create-monthly-report-small-biogas-plant')}}" method="POST">
    @csrf

    <div class="col-md-12 inner_table_form">
        <!-- First Field -->

        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <label for="name" class="form-label">Month Year <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col">
                    <label for="month">{{ __('Month') }} <span class="error">*</span></label>
                    <select class="form-control @error('month') is-invalid @enderror" name="month" id="month">
                        <option value="">Select Month</option>
                        @foreach ($months as $key => $val)
                            <option value="{{ $key }}" {{ old('month') == $key ? 'selected' : '' }}>{{ $val }}</option>
                        @endforeach
                    </select>

                    @error('month')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    </div>
                    <div class="col">
                    <label for="year">{{ __('Year') }} <span class="error">*</span></label>
                    <select class="form-control @error('year') is-invalid @enderror" name="year" id="year">
                        <option value="">Select Year</option>
                        @foreach ($years as $year)
                            <option value="{{ $year->id }}" {{ old('year') == $year->id ? 'selected' : '' }}>{{ $year->financial_year}}</option>
                        @endforeach
                    </select>

                    @error('year')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <label for="name" class="form-label">Amount disbursed to biogas users via DBT route <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control required" name="amount_disbursed"  placeholder="Total" autocomplete="off">
                <span class="text-danger">{{ $errors->first('amount_disbursed') }}</span>
            </div>
        </div>

        <!-- Second Field -->
        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <label for="phone" class="form-label">No of Training & Type of Training Course <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-6">
                <input type="number" class="form-control required" name="training_no" value="" placeholder="Total" autocomplete="off">
                <span class="text-danger">{{ $errors->first('training_no') }}</span>
            </div>
        </div>

        <!-- Third Field -->
        {{-- <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">No of Biogas plants installed (1 to 25 M<sup>3</sup>)</label>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="biogas_general" placeholder="General">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="biogas_sc" placeholder="SC">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="biogas_st" placeholder="ST">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="biogas_total" placeholder="Total">
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label  class="form-label">Cumulative biogas plant installed upto this reported month</label>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="cumulative_biogas_general" placeholder="General">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="cumulative_biogas_sc" placeholder="SC">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="cumulative_biogas_st" placeholder="ST">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="cumulative_biogas_total" placeholder="Total">
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Nos. of Biogas plants connected with sanitary toilets</label>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="sanitary_connected_general" placeholder="General">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="sanitary_connected_sc" placeholder="SC">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="sanitary_connected_st" placeholder="ST">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="sanitary_connected_total" placeholder="Total">
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label  class="form-label">No of plant connected with biogas slurry filter unit</label>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col">
                        <input type="text" class="form-control" name="slurry_filter_general" placeholder="General">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="slurry_filter_sc" placeholder="SC">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="slurry_filter_st" placeholder="ST">
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="slurry_filter_total" placeholder="Total">
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">No of beneficiary for which CFA disbursed via DBT route</label>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control" name="beneficiary_no_disbursed" placeholder="Total">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Cumulative total Nos. of villages covered under the Scheme so far</label>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control" name="villages_covered_total" placeholder="Total">
            </div>
        </div>
        <button type="submit" class="mt-1 btn btn-success" >Submit</button>
    </div>
</form>
    </table>


</div>
</div>
</div>
</div>
</div>
@endsection
@push('backend-js')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
    
    function monthlyReportDownload(){
        var url = '{{URL::to("/".Auth::getDefaultDriver())}}';
         var month=$('#month').val();
         var year=$('#year').val();
          if(year=='' || month=='')
        {
            alert('Please select month and year both');
            return false;
        }

         window.location = url+'/ajax-monthly-report-small-biogas-plant-download?month='+month+'&year='+year;
         
    }

    $(document).ready(function(){
        var month=$('#month').val();
        var year=$('#year').val();
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
  
  $.ajax({
   url: '{{URL::to("/".Auth::getDefaultDriver()."/ajax-monthly-report-small-biogas-plant")}}',
   type: "POST",
   data: {month:month,year:year},
   
   datatype:JSON,
   success: function(result)
      {
         $('#addMonth').val(result.month);
         $('#addYear').val(result.year);
         $('#first_1').text(result.data.general_biogas_plant_installed);
         $('#first_2').text(result.data.sc_biogas_plant_installed);
         $('#first_3').text(result.data.st_biogas_plant_installed);
         $('#first_4').text(result.data.total_1);
         $('#second_1').text(result.data.general_upto_biogas_plant_installed);
         $('#second_2').text(result.data.sc_upto_biogas_plant_installed);
         $('#second_3').text(result.data.st_upto_biogas_plant_installed);
         $('#second_4').text(result.data.total_2);
         $('#third_1').text(result.data.general_biogas_sanitary_toilet);
         $('#third_2').text(result.data.sc_biogas_sanitary_toilet);
         $('#third_3').text(result.data.st_biogas_sanitary_toilet);
         $('#third_4').text(result.data.total_3);
         $('#fourth_1').text(result.data.general_biogas_slurry_filter_unit);
         $('#fourth_2').text(result.data.sc_biogas_slurry_filter_unit);
         $('#fourth_3').text(result.data.st_biogas_slurry_filter_unit);
         $('#fourth_4').text(result.data.total_4);
      },
     error: function() 
      {
    $("#err").html().fadeIn();
      }          
    });

    var total=0;
    $(".add_total").keyup(function(){
       var general = $('#general').val()!=''?$('#general').val():0;
    var st = $('#sc').val()!=''?$('#sc').val():0;
    var sc = $('#st').val()!=''?$('#st').val():0;
         total = parseInt(general)+parseInt(st)+parseInt(sc);
        
       $('#total').text(total);
    });
  
});


     $("#firstForm").submit(function (e) {

        var month=$('#month').val();
        var year=$('#year').val();
        if(year=='' || month=='')
        {
            alert('Please select month and year both');
            return false;
        }


       
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  
  $.ajax({
   url: '{{URL::to("/".Auth::getDefaultDriver()."/ajax-monthly-report-small-biogas-plant")}}',
   type: "POST",
   data: new FormData(this),
   contentType: false,
        cache: false,
   processData:false,
   datatype:JSON,
   success: function(result)
      {
         $('#addMonth').val(result.month);
         $('#addYear').val(result.year);
         $('#first_1').text(result.data.general_biogas_plant_installed);
         $('#first_2').text(result.data.sc_biogas_plant_installed);
         $('#first_3').text(result.data.st_biogas_plant_installed);
         $('#first_4').text(result.data.total_1);
         $('#second_1').text(result.data.general_upto_biogas_plant_installed);
         $('#second_2').text(result.data.sc_upto_biogas_plant_installed);
         $('#second_3').text(result.data.st_upto_biogas_plant_installed);
         $('#second_4').text(result.data.total_2);
         $('#third_1').text(result.data.general_biogas_sanitary_toilet);
         $('#third_2').text(result.data.sc_biogas_sanitary_toilet);
         $('#third_3').text(result.data.st_biogas_sanitary_toilet);
         $('#third_4').text(result.data.total_3);
         $('#fourth_1').text(result.data.general_biogas_slurry_filter_unit);
         $('#fourth_2').text(result.data.sc_biogas_slurry_filter_unit);
         $('#fourth_3').text(result.data.st_biogas_slurry_filter_unit);
         $('#fourth_4').text(result.data.total_4);
      },
     error: function(e) 
      {
    $("#err").html(e).fadeIn();
      }          
    });
  e.preventDefault();
 });
</script>

@endpush

