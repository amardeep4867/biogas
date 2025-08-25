@extends('layouts.masters.backend')
@section('content')
@section('title', 'Dashboard')
<section class="section dashboard">  
   
   <div class="row">
    <form action="{{url(Auth::getDefaultDriver() )}}" method="post">@csrf
              <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                 <div class="col-md-3 col-sm-6 col-12">
                    <div class="form-group">
                      <input type="text" class="form-control" id="from_date" name="filter[from_date]" placeholder="From Date"  @if(@$filters['from_date'] && @$filters['from_date']!='')  value="{{$filters['from_date']}}" @endif">
                  </div>    
              </div>
              <div class="col-md-3 col-sm-6 col-12">
                <div class="form-group">
                  <input type="text" class="form-control" id="to_date" name="filter[to_date]"  placeholder="To Date" @if(@$filters['to_date'] && @$filters['to_date']!='')  value="{{$filters['to_date']}}" @endif">
              </div>
          </div>
          <div class="col-md-3">
            <button class="btn  btn-info pull-right mt-25" id="search">Search</button>
        </div>
    </div>    
</div>    
</form>
    <div class="col-xl-7 schemes_info">
      <div class="accordion" id="biogas_schemes">
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            New Scheme After 02-11-2022
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered" >
                  
                  <tbody>
                    <tr class="text-primary">
                      <td style="width: 70%;">Total Registration Beneficiary</td>
                      <td style="width: 15%;">{{$data['total_beneficiary']}}</td>
                      <td style="width: 15%;"><a href="{{URL::to('/'.Auth::getDefaultDriver().'/beneficiary-list')}}"><i class="fa-solid fa-eye"></i></a></td>
                    </tr>
                    <!-- <tr class="text-success">
                      <td>Total Target</td>
                      <td>3157</td>
                      <td><i class="fa-solid fa-eye"></i> </td>
                    </tr>
                    <tr class="text-info">
                      <td>Achieved Target</td>
                      <td>0</td>
                      <td><i class="fa-solid fa-eye"></i> </td>
                    </tr> -->
                    <tr class="text-warning">
                      <td>Application Received For Small Biogas Plant</td>
                      <td>{{$data['consumer_interests_new']}}</td>
                      <td><a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-list?consumer=old')}}"><i class="fa-solid fa-eye"></i> </a></td>
                    </tr>
                    <tr class="text-danger">
                      <td>Application Received For Medium Biogas (Upto 10KW)</td>
                      <td>{{$data['medium_below_interests_new']}}</td>
                      <td> <a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-upto10kw-list')}}"><i class="fa-solid fa-eye"></i></a></td>
                    </tr>
                    <tr class="text-success">
                      <td>Application Received For Medium Biogas (Above 10KW)</td>
                      <td>{{$data['medium_above_interests_new']}}</td>
                      <td>  <a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-above10kw-list')}}"><i class="fa-solid fa-eye"></i></a> </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
           Small Biogas Plants Action
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Total Installed</td>
                      <td style="width: 50%;">{{$data['total_installation_new']}}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
           Medium Biogas Upto 10KW Action
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Verified</td>
                      <td style="width: 50%;">{{$data['verified_new_below']}}</td>
                      
                    </tr>
                    <tr class="text-info">
                      <td>Partial Verified</td>
                      <td>{{$data['partial_verified_new_below']}}</td>
                      
                    </tr>
                    <tr class="text-warning">
                      <td>Rejected</td>
                      <td>{{$data['rejected_new_below']}}</td>
                      
                    </tr>
                    <tr class="text-danger">
                      <td>Forword to MNRE</td>
                      <td>{{$data['forword_new_below']}}</td>
                      
                    </tr>
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="headingfour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
           Medium Biogas Above 10KW Action
            </button>
          </h2>
          <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Verified</td>
                      <td style="width: 50%;">{{$data['verified_new_above']}}</td>
                      
                    </tr>
                    <tr class="text-info">
                      <td>Partial Verified</td>
                      <td>{{$data['partial_verified_new_above']}}</td>
                      
                    </tr>
                    <tr class="text-warning">
                      <td>Rejected</td>
                      <td>{{$data['rejected_new_above']}}</td>
                      
                    </tr>
                    <tr class="text-danger">
                      <td>Forword to MNRE</td>
                      <td>{{$data['forword_new_above']}}</td>
                      
                    </tr>
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-5 mysustom chart"> 
      <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
              <h5 class="card-title " >Biogas</h5>
              <canvas id="myChart" style="width:100%;max-width:600px"></canvas>
                
            </div>
          </div>
        </div>
      </div>
    </div>

   </div>   

<div class="row">
    <div class="col-xl-7 schemes_info">
      <div class="accordion" id="biogas_schemes">
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive">
           Old Scheme Before 02-11-2022 
            </button>
          </h2>
          <div id="collapseFive" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered" >
                  
                  <tbody>
                    <tr class="text-primary">
                      <td style="width: 70%;">Total Registration Beneficiary</td>
                      <td style="width: 15%;">0</td>
                      <td style="width: 15%;"><a href="{{URL::to('/'.Auth::getDefaultDriver().'/beneficiary-list')}}"><i class="fa-solid fa-eye"></i></a></td>
                    </tr>
                    <tr class="text-primary">
                      <td style="width: 70%;">Application Received For Small Biogas Plant</td>
                      <td style="width: 15%;">{{$data['consumer_interests_old']}}</td>
                      <td style="width: 15%;"><a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-list?consumer=old')}}"><i class="fa-solid fa-eye"></i> </a></td>
                    </tr>
                   
                    <tr class="text-primary">
                      <td style="width: 70%;">Total Installed</td>
                      <td style="width: 15%;">{{$data['total_installation_old']}}</td>
                      <td style="width: 15%;"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
   </div>  

   <div class="row">
    <div class="col-xl-12 mysustom chart"> 
      <div class="row">
        <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
              <h5 class="card-title">Application's Action</h5>
              
              <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                 <div class="col-md-2 col-sm-6 col-12">
                    <div class="form-group">
                      <input type="text" class="form-control" id="from_date_action"  placeholder="From Date">
                  </div>    
              </div>
              <div class="col-md-2 col-sm-6 col-12">
                <div class="form-group">
                  <input type="text" class="form-control" id="to_date_action" placeholder="To Date">
              </div>
          </div>
          
              <div class="col-md-2 col-sm-6 col-12">
               <select class="form-control" onchange="fetchCities(this, 'district_id')"
                                    id="state_id" name="state_id">
                                <option selected value="all">All</option>
                                @foreach($states as $state)
                                <option value="{{$state['code']}}">{{$state['name']}}</option>
                                @endforeach
                            </select>
                          </div>
                          <div class="col-md-2 col-sm-6 col-12">
              <select class="form-control" id="district_id" name="district_id">
                                    <option value="">Select District</option>
                                </select>
                          </div>
          <div class="col-md-2">
            <button class="btn  btn-info pull-right mt-25" id="searchApplicationAction">Search</button>
        </div>
        <div class="col-md-1">
             <a href="javascript:void(0)" id="downloadApplicationAction" class="btn btn-info pull-right mt-25"> Download</a>
        </div>
    </div>    
</div> 
     <canvas id="applicationStatus" style="width:100%;max-width:600px"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
   </div>   

  
    </div>
  </div> 
    </section>
@endsection
@push('backend-js')

<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
   $(document).ready(function() {
       $(function() {
        $( "#from_date" ).datepicker({
         dateFormat: 'dd-mm-yy',
         changeMonth: true, 
         changeYear: true, 
         onSelect: function(selected) {
             $("#to_date").datepicker("option","minDate", selected)
         }       
     });
        $( "#to_date" ).datepicker({
          dateFormat: 'dd-mm-yy',
          changeMonth: true, 
          changeYear: true, 
          onSelect: function(selected) {
           $("#from_date").datepicker("option","maxDate", selected)
       }
   });
         $( "#from_date_action" ).datepicker({
         dateFormat: 'dd-mm-yy',
         changeMonth: true, 
         changeYear: true, 
         onSelect: function(selected) {
             $("#to_date_action").datepicker("option","minDate", selected)
         }       
     });
        $( "#to_date_action" ).datepicker({
          dateFormat: 'dd-mm-yy',
          changeMonth: true, 
          changeYear: true, 
          onSelect: function(selected) {
           $("#from_date_action").datepicker("option","maxDate", selected)
       }
   });
    });
       $("#search").click(function(){
        var from_date= document.getElementById('from_date').value;
        var to_date= document.getElementById('to_date').value;
        var eDate = new Date(to_date);
        var sDate = new Date(from_date);
        if(from_date=='')
        {
          alert("Please fill start date.");
            return false;
        }
        if(to_date=='')
        {
          alert("Please fill end date.");
            return false;
        }
        
        if(from_date!= '' && to_date!= '' && sDate> eDate)
        {
            alert("Please ensure that the End Date is greater than or equal to the Start Date.");
            return false;
        }
    });
   }); 
   var data =   [{{$data['consumer_interests_new']}}, {{$data['medium_below_interests_new']}}, {{$data['medium_above_interests_new']}}];
var labels =  ["Small Biogas","Medium Biogas upto 10KW","Medium Biogas above 10KW"];
var bgColor = ["red", "green","blue"];
var link = ["{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-list')}}",
            "{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-upto10kw-list')}}",
            "{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-above10kw-list')}}"];
  
  var ctx = document.getElementById("myChart");
  var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
          {
            data: data,
            backgroundColor: bgColor
          }]
    },
    options: {
    scales: {
        xAxes: [{
            barPercentage: 0.3
        }]
    },
    legend: {display: false},
    title: {
      display: true,
      text: "New Scheme After 02-11-2022"
    }
  }
  });
  document.getElementById("myChart").onclick = function(evt){
      var activePoints = myChart.getElementsAtEvent(evt);
      var firstPoint = activePoints[0];
      var label = myChart.data.labels[firstPoint._index];
      var value = myChart.data.datasets[firstPoint._datasetIndex].data[firstPoint._index];
      window.location.href = link[firstPoint._index];
      // if (firstPoint !== undefined)
      //   alert(label + ": " + value);
    }; 
  ////////////////////////////////////////////////////////////////////////////////////////////////
  
  var from_date_action='';
  var to_date_action='';
  var state_id='all';
  var district_id='';
   $(document).ready(function() {
     $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/getApplicationActiondata")}}',
        type: "post",
        data: {from_date_action:from_date_action,to_date_action:to_date_action,state_id:state_id,district_id:district_id},
        datatype:'JSON',
          success: function(data) {
           
                var dataa=[data.total_application,data.instalation,data.inspection,data.to_be_verified,data.subsidy];
              var labels =  ["Total application","Installation","Inspection","To be Verified","Verified","Subsidy"];
var bgColor = ['rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 205, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(153, 102, 255, 0.5)',
                    'rgba(255, 159, 64, 0.5)'];
var borderColor = [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ];
// var link = ["{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-list')}}",
//             "{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-upto10kw-list')}}",
//             "{{URL::to('/'.Auth::getDefaultDriver().'/view-medium-biogas-above10kw-list')}}"];
  var ctxStatus = document.getElementById("applicationStatus");
   var applicationStatus = new Chart(ctxStatus, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
          {
            data: dataa,
            backgroundColor: bgColor
          }]
    },
    options: {
    scales: {
      yAxes: [{
            ticks: {
                beginAtZero: true
            }
        }],
        xAxes: [{
            barPercentage: 0.3
        }]
    },
    legend: {display: false},
    title: {
      display: true,
      text: "Application Action Status"
    }
  }
  });
       
        }


 });

   });
    
$(document).ready(function(){
  $("#searchApplicationAction").click(function(){
   var from_date_action=$("#from_date_action").val();
    var to_date_action=$("#to_date_action").val();
    var state_id=$("#state_id").val();
    var district_id=$("#district_id").val();
 
    $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/getApplicationActiondata")}}',
        type: "post",
        data: {from_date_action:from_date_action,to_date_action:to_date_action,state_id:state_id,district_id:district_id},
        datatype:'JSON',
          success: function(data) {
           
                var dataa=[data.total_application,data.instalation,data.inspection,data.to_be_verified,data.subsidy];
              var labels =  ["Total application","Installation","Inspection","To be Verified","Verified","Subsidy"];
var bgColor = ['rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 205, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(153, 102, 255, 0.5)',
                    'rgba(255, 159, 64, 0.5)'];
var borderColor = [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ];

  var ctxStatus = document.getElementById("applicationStatus");
   var applicationStatus = new Chart(ctxStatus, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
          {
            data: dataa,
            backgroundColor: bgColor
          }]
    },
    options: {
    scales: {
        xAxes: [{
            barPercentage: 0.3
        }]
    },
    legend: {display: false},
    title: {
      display: true,
      text: "Application Action Status"
    }
  }
  });
       
        }


 });
  });
  $("#downloadApplicationAction").click(function(){
    var url='{{URL::to("/".Auth::getDefaultDriver()."/downloadApplicationActiondata")}}';
  var from_date_action=$("#from_date_action").val();
    var to_date_action=$("#to_date_action").val();
    var state_id=$("#state_id").val();
    var district_id=$("#district_id").val();
    url=url+'?from_date_action='+from_date_action+'&to_date_action='+to_date_action+'&state_id='+state_id+'&district_id='+district_id;
   
   $(this).attr("href", url);
    
  });
});
   
</script> 
@endpush