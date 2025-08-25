@php 
$months=Config::get('constants.months');
@endphp
<style type="text/css">
table td,
table th {
    border: 1px solid black;
}
</style>
<style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
</style>
<div class="container">
    <p style="text-align: center; font-weight: bold;">Name of PIA - {{Auth::user()->name}}</p>
    <p style="text-align: center; font-weight: bold;">Progress Report for the Month - {{$months[$data->month]}},{{$data->year}}</p>
    <table id="customers"  style="width:100%">
            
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
</div>