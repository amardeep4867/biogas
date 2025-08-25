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
                    <tr class="text-warning">
                      <td>Application Received For Small Biogas Plant</td>
                      <td>{{$data['consumer_interests_new']}}</td>
                      <td><a href="{{URL::to('/'.Auth::getDefaultDriver().'/view-small-biogas-list')}}"><i class="fa-solid fa-eye"></i> </a></td>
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
          Nos. of Biogas Target for 2022-2023(Category - Wise)
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Allocated Target</td>
                      <td style="width: 50%;">@if($data['manage_targets']) {{$data['manage_targets']}} @else 0 @endif</td>
                    </tr>
                    <tr class="text-success">
                      <td style="width: 50%;">Achieved Target</td>
                      <td style="width: 50%;">0</td>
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
           Target for sanitary Toilets's linked BGP
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Allocated Target</td>
                      <td style="width: 50%;">@if($data['bgp_sanitary_toilet']) {{$data['bgp_sanitary_toilet']}} @else 0 @endif</td>
                    </tr>
                    <tr class="text-info">
                      <td>Achieved Target</td>
                      <td>0</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div>SNA Action</div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingfour1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour1" aria-expanded="false" aria-controls="collapsefour1">
          Small Biogas plant
            </button>
          </h2>
          <div id="collapsefour1" class="accordion-collapse collapse" aria-labelledby="headingfour1" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Total Application</td>
                      <td style="width: 50%;">@if($data['small_total_application']) {{$data['small_total_application']}} @else 0 @endif</td>
                      
                    </tr>
                    <tr class="text-info">
                      <td>Completed Application</td>
                      <td>@if($data['manage_targets']) {{$data['manage_targets']}} @else 0 @endif</td>
                      
                    </tr>
                    <tr class="text-warning">
                      <td>Installation Completed</td>
                      <td>@if($data['manage_targets']) {{$data['manage_targets']}} @else 0 @endif</td>
                      
                    </tr>
                    <tr class="text-danger">
                      <td>Rejected</td>
                      <td>@if($data['manage_targets']) {{$data['manage_targets']}} @else 0 @endif</td>
                      
                    </tr>
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

         <div class="accordion-item">
          <h2 class="accordion-header" id="headingfour2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour2" aria-expanded="false" aria-controls="collapsefour2">
          Medium Biogas below 10kw plant
            </button>
          </h2>
          <div id="collapsefour2" class="accordion-collapse collapse" aria-labelledby="headingfour2" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Total Application</td>
                      <td style="width: 50%;">0</td>
                      
                    </tr>
                    <tr class="text-info">
                      <td>Completed Application</td>
                      <td>0</td>
                      
                    </tr>
                    <tr class="text-warning">
                      <td>Installation Completed</td>
                      <td>0</td>
                      
                    </tr>
                    <tr class="text-danger">
                      <td>Rejected</td>
                      <td>0</td>
                      
                    </tr>
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>


        <div class="accordion-item">
          <h2 class="accordion-header" id="headingfour3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour3" aria-expanded="false" aria-controls="collapsefour3">
          Medium Biogas Above 10kw plant
            </button>
          </h2>
          <div id="collapsefour3" class="accordion-collapse collapse" aria-labelledby="headingfour3" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered">
                  
                  <tbody>
                     <tr class="text-success">
                      <td style="width: 50%;">Total Application</td>
                      <td style="width: 50%;">0</td>
                      
                    </tr>
                    <tr class="text-info">
                      <td>Completed Application</td>
                      <td>0</td>
                      
                    </tr>
                    <tr class="text-warning">
                      <td>Installation Completed</td>
                      <td>0</td>
                      
                    </tr>
                    <tr class="text-danger">
                      <td>Rejected</td>
                      <td>0</td>
                      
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
          <h2 class="accordion-header" id="headingOne4">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive4" aria-expanded="false" aria-controls="collapseFive4">
           Old Scheme Before 02-11-2022
            </button>
          </h2>
          <div id="collapseFive4" class="accordion-collapse collapse" aria-labelledby="headingOne4" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered" >
                  
                  <tbody>
                    <tr class="text-primary">
                      <td style="width: 70%;">Allocated Target</td>
                      <td style="width: 30%;">0</td>
                    </tr>
                    <tr class="text-primary">
                      <td style="width: 70%;">Achieved Target</td>
                      <td style="width: 30%;">0</td>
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
    <div class="col-xl-7 schemes_info">
      <div class="accordion" id="biogas_schemes">
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne5">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive5" aria-expanded="true" aria-controls="collapseFive5">
          Target for sanitary Toilets's linked BGP
            </button>
          </h2>
          <div id="collapseFive5" class="accordion-collapse collapse" aria-labelledby="headingOne5" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered" >
                  
                  <tbody>
                    <tr class="text-primary">
                      <td style="width: 70%;">Allocated Target</td>
                      <td style="width: 30%;">0</td>
                    </tr>
                    <tr class="text-primary">
                      <td style="width: 70%;">Achieved Target</td>
                      <td style="width: 30%;">0</td>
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
   <div>SNA Action</div>
   <div class="row">
    <div class="col-xl-7 schemes_info">
      <div class="accordion" id="biogas_schemes">
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne6">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive6" aria-expanded="true" aria-controls="collapseFive6">
          Small Biogas plant
            </button>
          </h2>
          <div id="collapseFive6" class="accordion-collapse collapse" aria-labelledby="headingOne6" data-bs-parent="#biogas_schemes">
            <div class="accordion-body">
              <div class="col-md-12 table-responsive">
                <table class="table table-bordered" >
                  
                  <tbody>
                    <tr class="text-success">
                      <td style="width: 50%;">Total Application</td>
                      <td style="width: 50%;">0</td>
                    </tr>
                    <tr class="text-info">
                      <td>Completed Application</td>
                      <td>0</td>
                    </tr>
                    <tr class="text-warning">
                      <td>Installation Completed</td>
                      <td>0</td>
                    </tr>
                    <tr class="text-danger">
                      <td>Rejected</td>
                      <td>0</td>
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

  <!-- <div class="row pt-4 pb-4">
    <div class="col-xl-12">
    <div class="col-12">
              <div class="card recent-sales overflow-auto">

                

                <div class="card-body">
                  <h5 class="card-title">dummy heading </h5>
                  <div class="table-responsive"> 
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th scope="col">#</th>
                          <th scope="col">Customer</th>
                          <th scope="col">Product</th>
                          <th scope="col">Price</th>
                          <th scope="col">Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <th scope="row"><a href="#">#2457</a></th>
                          <td>Brandon Jacob</td>
                          <td><a href="#" class="text-primary">At praesentium minu</a></td>
                          <td>$64</td>
                          <td><span class="badge bg-success">Approved</span></td>
                        </tr>
                        <tr>
                          <th scope="row"><a href="#">#2147</a></th>
                          <td>Bridie Kessler</td>
                          <td><a href="#" class="text-primary">Blanditiis dolor omnis similique</a></td>
                          <td>$47</td>
                          <td><span class="badge bg-warning">Pending</span></td>
                        </tr>
                        <tr>
                          <th scope="row"><a href="#">#2049</a></th>
                          <td>Ashleigh Langosh</td>
                          <td><a href="#" class="text-primary">At recusandae consectetur</a></td>
                          <td>$147</td>
                          <td><span class="badge bg-success">Approved</span></td>
                        </tr>
                        <tr>
                          <th scope="row"><a href="#">#2644</a></th>
                          <td>Angus Grady</td>
                          <td><a href="#" class="text-primar">Ut voluptatem id earum et</a></td>
                          <td>$67</td>
                          <td><span class="badge bg-danger">Rejected</span></td>
                        </tr>
                        <tr>
                          <th scope="row"><a href="#">#2644</a></th>
                          <td>Raheem Lehner</td>
                          <td><a href="#" class="text-primary">Sunt similique distinctio</a></td>
                          <td>$165</td>
                          <td><span class="badge bg-success">Approved</span></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                </div>

              </div>
            </div><!-- End Recent Sales -->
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

</script> 
@endpush