@extends('layouts.masters.backend')
@section('content')
<style>
    .error{color: red}
</style>
<div class="mt-5">
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        
<div class="box box-primary mt-3">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/reports-small-biogas')}}" method="post">@csrf
            <div class="row">
             <div class="row">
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
      <div class="col-md-3 col-sm-6 col-12">
        <div class="form-group">
            <select class="form-control" id="status" name="filter[status]">
                <option value="">Choose Status</option>
                <option value="1" @if(@$filters['status'] == "1") selected @endif>Verified</option>
                <option value="2" @if(@$filters['status'] == "2") selected @endif>Partial Verified</option>
                <option value="4" @if(@$filters['status'] == "4") selected @endif>Send To MNRE</option>
                <option value="3" @if(@$filters['status'] == "3") selected @endif>Reject</option>
            </select>
        </div>
    </div>
    <div class="col-md-3">
        <button class="btn  btn-info pull-right mt-25" id="search">Search</button>
    </div>
</div>    

</form>

<div class=" px-2 mt-3">
    <div class="col-md-12 inner_table_form">
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            <thead>
               <tr>
                    <th>Application ID</th>
                    <th>Beneficiary Name</th>
                    <th>Category</th>
                    <th>General Power</th>
                    <th>Plant Size</th>
                    <th>SNA Status</th>
                    <th>MNRE Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mediumBiogasData as $biogasData)
                            <!-- mediumBiogasData ek varriable hai jo mnre controller mai define kiya hai -->
                            <tr id="row_{{$biogasData->id}}">
                   
                                <td>{{$biogasData->application_id}}</td>
                                <td>{{$biogasData->beneficiary_name}}</td>
                                <td>{{$biogasData->category}}</td>
                                <td>{{$biogasData->generated_power}}</td>
                                <td>{{$biogasData->plant_size}}</td>
                                <td>@if($biogasData->status == '1')
                                    <span style="color:green">Verified</span>
                                    @elseif($biogasData->status == '2')
                                    <span>Partial Verified</span>
                                    @elseif($biogasData->status == '3')
                                    <span style="color:red">Rejected</span>
                                     @elseif($biogasData->status == '4')
                                    <span style="color:blue">Forwarded</span>
                                    @else
                                    <span>Pending</span>
                                    @endif</td>
                                     <td>@if($biogasData->status_by_mnre == '1')
                                    <span style="color:green">Verified</span>
                                    @elseif($biogasData->status_by_mnre == '2')
                                    <span>Partial Verified</span>
                                    @elseif($biogasData->status_by_mnre == '3')
                                    <span style="color:red">Rejected</span>
                                    @endif</td>
                        <td><!-- <a type="button" class="btn  btn-info" data-bs-toggle="modal" data-bs-target="#myModal"  onclick="previewForwordToMnre({{$biogasData->id}});">Preview</a>  -->
                  <a class="" href="{{URL::to(Auth::getDefaultDriver().'/displayAbove10KW/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                  <a class="" href="{{URL::to(Auth::getDefaultDriver().'/track-application-medium-above10kw/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-circle-check" style="color:#085170"></i></a>
                                    </td>
                            </tr>
                            @endforeach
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
 $(document).ready(function() {
   
     $(function() {
        $( "#from_date" ).datepicker({
           dateFormat: 'dd-mm-yy',
           onSelect: function(selected) {
               $("#to_date").datepicker("option","minDate", selected)
           }       
       });
        $( "#to_date" ).datepicker({
          dateFormat: 'dd-mm-yy',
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
    if(from_date!= '' && to_date!= '' && sDate> eDate)
    {
        alert("Please ensure that the End Date is greater than or equal to the Start Date.");
        return false;
    }
});
});   
function previewForwordToMnre(id){
   $.ajax({
    url: '{{URL::to("/".Auth::getDefaultDriver()."/previewMediumAbove10kwBiogasReportMNRE")}}',
    type: "POST",
    data: {ids:id},
    datatpe:'html',
    success: function( response ) {
        if(response)
        {
            $(".modal-body").html(response);
        }
    }
});
}
function markStatus(id){
    $("#biogas_id").val(id);
}
</script>
<script>
if ($("#ajax-contact-form").length > 0) {
$("#ajax-contact-form").validate({
  rules: {
    remarks_by_mnre_report: {
    required: true,
    maxlength: 200
  },
  },
  messages: {
  remarks_by_mnre_report: {
    required: "Please enter remarks",
    maxlength: "Your name maxlength should be 200 characters long."
  },
  },
  submitHandler: function(form) {
  $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  
  $.ajax({
   url: '{{URL::to("/".Auth::getDefaultDriver()."/markStatusMediumAbove10kwBiogasReportMNRE")}}',
   type: "POST",
   data:  new FormData(form),
   contentType: false,
         cache: false,
   processData:false,
   
   success: function(data)
      {
     $('#ajax-contact-form')[0].reset();
    alert('Forword to Mnre status has been updated successfully');
    $('#myModalmediumabove').modal('toggle');
      },
     error: function(e) 
      {
    $("#err").html(e).fadeIn();
      }          
    });
       }
  });
}

</script>
@endpush

