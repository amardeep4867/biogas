@extends('layouts.masters.backend')
@section('content')

<div class="mt-5">
    <h3>Monthly Progress Report of Setting up small Biogas Plants ( for 1 to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        @include('layouts.partials.backend._flash')
<div class=" px-2 mt-3">

    <div class="col-md-12 inner_table_form" id="secondDiv">
        <p id="mess" style="color:red"></p>
        <p style="text-align: center;">{{Auth::user()->name}}</p>
        <p style="text-align: center;">Monthly Progress Report</p>
         <p style="color:red"><strong>Mnre Remarks - {{$data->mnre_remarks}}</strong></p>
         <form action="{{url(Auth::getDefaultDriver().'/monthly-report-small-biogas-plant-list/'.$id.'/edit')}}" method="post">
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
          <input type="hidden" name="mnre_status" value="{{$data->mnre_status}}">  
            <tbody>
               <form id="secondForm" method="post">@csrf
                <input type="hidden" name="addMonth" id="addMonth" value="">
                <input type="hidden" name="addYear" id="addYear" value="">
               <tr>
               <th>Annual Target Applocated</th>
               <th>General</th>
               <th>SC</th>
               <th>ST</th>
               <th>Trainings</th>
               <th>Total</th>
           </tr> 
           <tr>
               <th>No of Biogas Plants Installed ( 1 to 25 M<sup>3</sup>)</th>
               <td><input type="number" class="form-control add_total" id="general_biogas_plant_installed" name="general_biogas_plant_installed" required value="{{$data->general_biogas_plant_installed}}"></td>
               <td><input type="number" class="form-control add_total" id="sc_biogas_plant_installed" name="sc_biogas_plant_installed" required value="{{$data->sc_biogas_plant_installed}}"></td>
               <td><input type="number" class="form-control add_total" id="st_biogas_plant_installed" name="st_biogas_plant_installed" required value="{{$data->st_biogas_plant_installed}}"></td>
               <td><input type="number" class="form-control add_total" id="trainings_biogas_plant_installed" name="trainings_biogas_plant_installed" required value="{{$data->trainings_biogas_plant_installed}}"></td>
               <td><span id="total_biogas_plant_installed">{{$data->total_biogas_plant_installed}}</span></td>
           </tr>
           <tr>
               <th>Cumulative biogas plant installed upto this month</th>
               <td><input type="number" class="form-control add_total" name="general_cumulative_biogas_installed" id="general_cumulative_biogas_installed" required value="{{$data->general_cumulative_biogas_installed}}"></td>
               <td><input type="number" class="form-control add_total" id="sc_cumulative_biogas_installed" name="sc_cumulative_biogas_installed" required value="{{$data->sc_cumulative_biogas_installed}}"></td>
               <td><input type="number" class="form-control add_total" id="st_cumulative_biogas_installed" name="st_cumulative_biogas_installed" required value="{{$data->st_cumulative_biogas_installed}}"></td>
               <td><input type="number" class="form-control add_total" id="trainings_cumulative_biogas_installed" name="trainings_cumulative_biogas_installed" required value="{{$data->trainings_cumulative_biogas_installed}}"></td>
               <td><span id="total_cumulative_biogas_installed">{{$data->total_cumulative_biogas_installed}}</span></td>
           </tr>
           <tr>
               <th>Nos. of Biogas plants connected with sanitary toilets</th>
               <td><input type="number" class="form-control add_total" name="general_biogas_plant_connected_sanitary" id="general_biogas_plant_connected_sanitary" required value="{{$data->general_biogas_plant_connected_sanitary}}"></td>
               <td><input type="number" class="form-control add_total" name="sc_biogas_plant_connected_sanitary" id="sc_biogas_plant_connected_sanitary" required value="{{$data->sc_biogas_plant_connected_sanitary}}"></td>
               <td><input type="number" class="form-control add_total" name="st_biogas_plant_connected_sanitary" id="st_biogas_plant_connected_sanitary" required value="{{$data->st_biogas_plant_connected_sanitary}}"></td>
               <td><input type="number" required class="form-control add_total" name="trainings_biogas_plant_connected_sanitary" id="trainings_biogas_plant_connected_sanitary" required value="{{$data->trainings_biogas_plant_connected_sanitary}}"></td>
               <td><span id="total_biogas_plant_connected_sanitary">{{$data->total_biogas_plant_connected_sanitary}}</span></td>
           </tr>
           <tr>
               <th>No of plant connected with biogas slurry filter unit</th>
               <td><input type="number" class="form-control add_total" name="general_plant_connected_biogas_slurry" id="general_plant_connected_biogas_slurry" required value="{{$data->general_plant_connected_biogas_slurry}}"></td>
               <td><input type="number" class="form-control add_total" name="sc_plant_connected_biogas_slurry" id="sc_plant_connected_biogas_slurry" required value="{{$data->sc_plant_connected_biogas_slurry}}"></td>
               <td><input type="number" class="form-control add_total" name="st_plant_connected_biogas_slurry" id="st_plant_connected_biogas_slurry" required value="{{$data->st_plant_connected_biogas_slurry}}"></td>
               <td><input type="number" class="form-control add_total" name="trainings_plant_connected_biogas_slurry" id="trainings_plant_connected_biogas_slurry" required value="{{$data->trainings_plant_connected_biogas_slurry}}"></td>
               <td><span id="total_plant_connected_biogas_slurry">{{$data->total_plant_connected_biogas_slurry}}</span></td>
           </tr>
           <tr>
               <th>Cumulative total Nos. of villages covered under the Scheme so far</th>
               <td colspan="4"><input type="number" class="form-control add_total" required name="cumulative_total_villages" id="cumulative_total_villages" value="{{$data->cumulative_total_villages}}"></td>
               <td><span id="total_cumulative_total_villages">{{$data->cumulative_total_villages}}</span></td>
           </tr>
           <tr>             
            <td colspan="5">
                @if($data->final_submission==0)
                <input type="submit" class="form-control" name="Submit" id="save" value="Save">
                @endif                
                <input type="submit" class="form-control" name="Submit" id="submit" value="Submit">
            </td>
           </tr>
       </form>
            </tbody>
        </table>
        
    </div>

    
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
    $(document).ready(function(){

    var total1=0;
    $(".add_total").keyup(function(){
       var general_1 = $('#general_biogas_plant_installed').val()!=''?$('#general_biogas_plant_installed').val():0;
    var st_1 = $('#sc_biogas_plant_installed').val()!=''?$('#sc_biogas_plant_installed').val():0;;
    var sc_1 = $('#st_biogas_plant_installed').val()!=''?$('#st_biogas_plant_installed').val():0;;
    var trainings_1 = $('#trainings_biogas_plant_installed').val()!=''?$('#trainings_biogas_plant_installed').val():0;;
         total1 = parseInt(general_1)+parseInt(st_1)+parseInt(sc_1)+parseInt(trainings_1);
        
       $('#total_biogas_plant_installed').text(total1);
       
       //////////////////////////
       
       var total2=0;
       var general_2 = $('#general_cumulative_biogas_installed').val()!=''?$('#general_cumulative_biogas_installed').val():0;
     
    var st_2 = $('#sc_cumulative_biogas_installed').val()!=''?$('#sc_cumulative_biogas_installed').val():0;;
    var sc_2 = $('#st_cumulative_biogas_installed').val()!=''?$('#st_cumulative_biogas_installed').val():0;;
    var trainings_2 = $('#trainings_cumulative_biogas_installed').val()!=''?$('#trainings_cumulative_biogas_installed').val():0;;
         total2 = parseInt(general_2)+parseInt(st_2)+parseInt(sc_2)+parseInt(trainings_2);
       $('#total_cumulative_biogas_installed').text(total2);
       //////////////
        var total3=0;
       var general_3 = $('#general_biogas_plant_connected_sanitary').val()!=''?$('#general_biogas_plant_connected_sanitary').val():0;
      
    var st_3 = $('#sc_biogas_plant_connected_sanitary').val()!=''?$('#sc_biogas_plant_connected_sanitary').val():0;;
    var sc_3 = $('#st_biogas_plant_connected_sanitary').val()!=''?$('#st_biogas_plant_connected_sanitary').val():0;;
    var trainings_3 = $('#trainings_biogas_plant_connected_sanitary').val()!=''?$('#trainings_biogas_plant_connected_sanitary').val():0;;
         total3 = parseInt(general_3)+parseInt(st_3)+parseInt(sc_3)+parseInt(trainings_3);
       $('#total_biogas_plant_connected_sanitary').text(total3);
  
    //////////////
        var total4=0;
       var general_4 = $('#general_plant_connected_biogas_slurry').val()!=''?$('#general_plant_connected_biogas_slurry').val():0;
      
    var st_4 = $('#sc_plant_connected_biogas_slurry').val()!=''?$('#sc_plant_connected_biogas_slurry').val():0;;
    var sc_4 = $('#st_plant_connected_biogas_slurry').val()!=''?$('#st_plant_connected_biogas_slurry').val():0;;
    var trainings_4 = $('#trainings_plant_connected_biogas_slurry').val()!=''?$('#trainings_plant_connected_biogas_slurry').val():0;;
         total4 = parseInt(general_4)+parseInt(st_4)+parseInt(sc_4)+parseInt(trainings_4);
       $('#total_plant_connected_biogas_slurry').text(total4);

    //////////////
        var total5=0;
       var cumulative_total_villages = $('#cumulative_total_villages').val()!=''?$('#cumulative_total_villages').val():0;
         total5 = parseInt(cumulative_total_villages);
       $('#total_cumulative_total_villages').text(total5);
   });
         });
     $("#firstForm").submit(function (e) {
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
        if(result.display==1)
        {
            $('#secondDiv').css('display', 'block');
            $('#thirdDiv').css('display', 'none');
            if(result.data!=null)
            {
            $('#general_biogas_plant_installed').val(result.data.general_biogas_plant_installed);
             $('#sc_biogas_plant_installed').val(result.data.sc_biogas_plant_installed);
             $('#st_biogas_plant_installed').val(result.data.st_biogas_plant_installed);
             $('#trainings_biogas_plant_installed').val(result.data.trainings_biogas_plant_installed);
             $('#total_biogas_plant_installed').text(result.data.total_biogas_plant_installed);

             $('#general_cumulative_biogas_installed').val(result.data.general_cumulative_biogas_installed);
             $('#sc_cumulative_biogas_installed').val(result.data.sc_cumulative_biogas_installed);
             $('#st_cumulative_biogas_installed').val(result.data.st_cumulative_biogas_installed);
             $('#trainings_cumulative_biogas_installed').val(result.data.trainings_cumulative_biogas_installed);
             $('#total_cumulative_biogas_installed').text(result.data.total_cumulative_biogas_installed);

             $('#general_biogas_plant_connected_sanitary').val(result.data.general_biogas_plant_connected_sanitary);
             $('#sc_biogas_plant_connected_sanitary').val(result.data.sc_biogas_plant_connected_sanitary);
             $('#st_biogas_plant_connected_sanitary').val(result.data.st_biogas_plant_connected_sanitary);
             $('#trainings_biogas_plant_connected_sanitary').val(result.data.trainings_biogas_plant_connected_sanitary);
             $('#total_biogas_plant_connected_sanitary').text(result.data.total_biogas_plant_connected_sanitary);


             $('#general_plant_connected_biogas_slurry').val(result.data.general_plant_connected_biogas_slurry);
             $('#sc_plant_connected_biogas_slurry').val(result.data.sc_plant_connected_biogas_slurry);
             $('#st_plant_connected_biogas_slurry').val(result.data.st_plant_connected_biogas_slurry);
             $('#trainings_plant_connected_biogas_slurry').val(result.data.trainings_plant_connected_biogas_slurry);
             $('#total_plant_connected_biogas_slurry').text(result.data.total_plant_connected_biogas_slurry);

             $('#cumulative_total_villages').val(result.data.cumulative_total_villages);
             $('#total_cumulative_total_villages').text(result.data.cumulative_total_villages);
         }else{
            $('#general_biogas_plant_installed').val('');
             $('#sc_biogas_plant_installed').val('');
             $('#st_biogas_plant_installed').val('');
             $('#trainings_biogas_plant_installed').val('');
             $('#total_biogas_plant_installed').text('');

             $('#general_cumulative_biogas_installed').val('');
             $('#sc_cumulative_biogas_installed').val('');
             $('#st_cumulative_biogas_installed').val('');
             $('#trainings_cumulative_biogas_installed').val('');
             $('#total_cumulative_biogas_installed').text('');

             $('#general_biogas_plant_connected_sanitary').val('');
             $('#sc_biogas_plant_connected_sanitary').val('');
             $('#st_biogas_plant_connected_sanitary').val('');
             $('#trainings_biogas_plant_connected_sanitary').val('');
             $('#total_biogas_plant_connected_sanitary').text('');


             $('#general_plant_connected_biogas_slurry').val('');
             $('#sc_plant_connected_biogas_slurry').val('');
             $('#st_plant_connected_biogas_slurry').val('');
             $('#trainings_plant_connected_biogas_slurry').val('');
             $('#total_plant_connected_biogas_slurry').text('');

             $('#cumulative_total_villages').val('');
             $('#total_cumulative_total_villages').text(''); 
         }


        }else if(result.display==2)
        {
            $('#secondDiv').css('display', 'none');
            $('#thirdDiv').css('display', 'block');

             $('#first_1').text(result.data.general_biogas_plant_installed);
             $('#first_2').text(result.data.sc_biogas_plant_installed);
             $('#first_3').text(result.data.st_biogas_plant_installed);
             $('#first_4').text(result.data.trainings_biogas_plant_installed);
             $('#first_5').text(result.data.total_biogas_plant_installed);

             $('#second_1').text(result.data.general_cumulative_biogas_installed);
             $('#second_2').text(result.data.sc_cumulative_biogas_installed);
             $('#second_3').text(result.data.st_cumulative_biogas_installed);
             $('#second_4').text(result.data.trainings_cumulative_biogas_installed);
             $('#second_5').text(result.data.total_cumulative_biogas_installed);

             $('#third_1').text(result.data.general_biogas_plant_connected_sanitary);
             $('#third_2').text(result.data.sc_biogas_plant_connected_sanitary);
             $('#third_3').text(result.data.st_biogas_plant_connected_sanitary);
             $('#third_4').text(result.data.trainings_biogas_plant_connected_sanitary);
             $('#third_5').text(result.data.total_biogas_plant_connected_sanitary);


             $('#fourth_1').text(result.data.general_plant_connected_biogas_slurry);
             $('#fourth_2').text(result.data.sc_plant_connected_biogas_slurry);
             $('#fourth_3').text(result.data.st_plant_connected_biogas_slurry);
             $('#fourth_4').text(result.data.trainings_plant_connected_biogas_slurry);
             $('#fourth_5').text(result.data.total_plant_connected_biogas_slurry);

             $('#fifth_1').text(result.data.cumulative_total_villages);
             $('#fifth_2').text(result.data.cumulative_total_villages);
        }
         $('#addMonth').val(result.month);
         $('#addYear').val(result.year);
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

