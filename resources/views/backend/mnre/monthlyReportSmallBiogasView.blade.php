@extends('layouts.masters.backend')
@section('content')
@php 
$months=Config::get('constants.months');
@endphp
<div class="mt-5">
    <h3>Monthly Progress Report of Setting up small Biogas Plants ( for 1 to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        @include('layouts.partials.backend._flash')
<div class=" px-2 mt-3">
   

    <div class="col-md-12 inner_table_form" id="thirdDiv">
        <p style="text-align: center;">Name of PIA - {{Auth::user()->name}}</p>
        <p style="text-align: center;">Progress Report for the Month - {{$months[$data->month]}},{{$data->year}}</p>
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
               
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
               <td id="first_1">{{$data->general_biogas_plant_installed}}</td>
               <td id="first_2">{{$data->sc_biogas_plant_installed}}</td>
               <td id="first_3">{{$data->st_biogas_plant_installed}}</td>
               <td id="first_4">{{$data->trainings_biogas_plant_installed}}</td>
               <td id="first_5">{{$data->total_biogas_plant_installed}}</td>
           </tr>
           <tr>
               <th>Cumulative biogas plant installed upto this month</th>
               <td id="second_1">{{$data->general_cumulative_biogas_installed}}</td>
               <td id="second_2">{{$data->sc_cumulative_biogas_installed}}</td>
               <td id="second_3">{{$data->st_cumulative_biogas_installed}}</td>
               <td id="second_4">{{$data->trainings_cumulative_biogas_installed}}</td>
               <td id="second_5">{{$data->total_cumulative_biogas_installed}}</td>
           </tr>
           <tr>
               <th>Nos. of Biogas plants connected with sanitary toilets</th>
               <td id="third_1">{{$data->general_biogas_plant_connected_sanitary}}</td>
               <td id="third_2">{{$data->sc_biogas_plant_connected_sanitary}}</td>
               <td id="third_3">{{$data->st_biogas_plant_connected_sanitary}}</td>
               <td id="third_4">{{$data->trainings_biogas_plant_connected_sanitary}}</td>
               <td id="third_5">{{$data->total_biogas_plant_connected_sanitary}}</td>
           </tr>
           <tr>
               <th>No of plant connected with biogas slurry filter unit</th>
               <td id="fourth_1">{{$data->general_plant_connected_biogas_slurry}}</td>
               <td id="fourth_2">{{$data->sc_plant_connected_biogas_slurry}}</td>
               <td id="fourth_3">{{$data->st_plant_connected_biogas_slurry}}</td>
               <td id="fourth_4">{{$data->trainings_plant_connected_biogas_slurry}}</td>
               <td id="fourth_5">{{$data->total_plant_connected_biogas_slurry}}</td>
           </tr>
           <tr>
               <th>Cumulative total Nos. of villages covered under the Scheme so far</th>
               <td colspan="4" id="fifth_1">{{$data->cumulative_total_villages}}</td>
               <td id="fifth_2">{{$data->cumulative_total_villages}}</td>
           </tr>
      
            </tbody>
        </table>
        <p style="color:red"><strong>Mnre Remarks - {{$data->mnre_remarks}}</strong></p>
    </div>
</div>
@if($data->mnre_status==0 || $data->mnre_status==4)
<form action='{{URL::to(Auth::getDefaultDriver().'/monthlyReportSmallBiogasStatus/'.$data->id)}}' method="post">
    <h3>Remarks</h3>
        <table><tr><td>
                            <input type="radio" required name="mnre_status" class="status" id="approved" value="1"> Approve
                            <input type="radio" required style="margin-left: 30px;" name="mnre_status" class="status" id="partial_approved" value="2"> Send Back For Modification 
                            <input type="radio" required style="margin-left: 30px;" name="mnre_status" class="status" id="reject" value="3"> Reject
                        </td>
                            </tr>
                            <tr> 
                            <td>
                                <textarea class="form-control" name="mnre_remarks"></textarea>
                            </td>
                            </tr>
                            <tr> <td>
                            <input type="submit" name="submit" class="btn btn-success" value="Submit"> 
                        </td>
                            </tr>
        </form>
        @endif
</div>

</div>
</div>
</div>


@endsection
@push('backend-js')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
</script>

@endpush

