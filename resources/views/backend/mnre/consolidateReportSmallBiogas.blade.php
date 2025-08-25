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
                    <th>Consumer name</th>
                    <th>Email</th>
                    <th>Contact No.</th>
                    <th>SNA Status</th>
                    <th>Mnre Status</th>
                     <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach($smallBiogasData as $value)
                <tr id="row_{{$value->id}}">
                    <td>{{$value->consumer_id}}</td>
                    <td>{{$value->name}}</td>
                    <td>{{$value->email}}</td>
                    <td>{{$value->phone}}</td>
                    
                    <td>@if($value->status == '4')
                        <span style="color:blue">Forwarded</span>
                    @endif</td>
                    <td>@if($value->status_by_mnre == '1')
                        <span style="color:green">Accepted</span>
                        @elseif($value->status_by_mnre == '2')
                        <span>Partial Accepted</span>
                        @elseif($value->status_by_mnre == '3')
                        <span style="color:red">Rejected</span>
                        @else
                        <span>Pending</span>
                    @endif</td>
                     <td>                       <!--  <a type="button" class="btn  btn-info" data-bs-toggle="modal" data-bs-target="#myModal" onclick="previewForwordToMnre({{$value->id}});">Preview</a>  -->
                      
                          
                 <a class="" href="{{URL::to(Auth::getDefaultDriver().'/small-biogas/'.base64_encode($value->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a> 
                  <a class="" href="{{URL::to(Auth::getDefaultDriver().'/track-application-small/'.base64_encode($value->id))}}"><i class="fa-solid fa-circle-check" style="color:#085170"></i></a>
                          
             </span>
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
<!-- ///popup /// -->

<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content ">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Preview</h4>
        <span id="downloadPDF" style="margin-left: 15px; margin-right: 15px;"></span>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <!-- Modal body -->
    <div class="modal-body">
    </div>
    <!-- Modal footer -->
    <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
    </div>
</div>
</div>
</div>
<!-- Mark Status POPUP -->
<div class="modal" id="myModalsmall">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content ">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Mark Status</h4>
        <span id="downloadPDF" style="margin-left: 15px; margin-right: 15px;"></span>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <!-- Modal body -->
    <div class="modal-body_pop">
        <form name="ajax-contact-form" id="ajax-contact-form" method="post" action="javascript:void(0)">
            <input type="hidden" name="small_biogas_id" id="small_biogas_id" value="">
            <textarea name="remarks_by_mnre_report" id="remarks_by_mnre_report"></textarea>
            <input type="file" name="upload_file_by_mnre_report" id="upload_file_by_mnre_report"> 
            <input type="submit" id="submit" name="submit" value="Forward to SNA">
        </form>
    </div>
    <!-- Modal footer -->
    <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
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
    url: '{{URL::to("/".Auth::getDefaultDriver()."/previewSmallBiogasReportMNRE")}}',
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
    $("#small_biogas_id").val(id);
}
</script>
<script>

// if ($("#ajax-contact-form").length > 0) {
// $("#ajax-contact-form").validate({
//   rules: {
//     remarks_by_mnre_report: {
//     required: true,
//     maxlength: 200
//   },
//   },
//   messages: {
//   remarks_by_mnre_report: {
//     required: "Please enter remarks",
//     maxlength: "Your name maxlength should be 200 characters long."
//   },
//   },
//   submitHandler: function(form) {

//   $.ajaxSetup({
//     headers: {
//     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//     }
//   });
//       $.ajax({
//           url: '{{URL::to("/".Auth::getDefaultDriver()."/markStatusSmallBiogasReportMNRE")}}',
//         type: "POST",
//         data:  new FormData(this),
//         contentType: false,
//         cache: false,
//         processData:false,
//         datatpe:'html',
//         success: function( response ) {
//             if(response)
//             {
//             $('#ajax-contact-form')[0].reset();
//            alert('Forword to Mnre status has been updated successfully');
//            $('#myModalsmall').modal('toggle');
//        }
//         }
//        });
//   }
//   })
// }
$(document).ready(function (e) {
 $("#ajax-contact-form").on('submit',(function(e) {
  e.preventDefault();
  $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  $.ajax({
         url: '{{URL::to("/".Auth::getDefaultDriver()."/markStatusSmallBiogasReportMNRE")}}',
   type: "POST",
   data:  new FormData(this),
   contentType: false,
         cache: false,
   processData:false,
   
   success: function(data)
      {
     $('#ajax-contact-form')[0].reset();
     alert('Forword to Mnre status has been updated successfully');
     $('#mark_'+data.id).html('Sent to SNA');
    $('#myModalsmall').modal('toggle');

      },
     error: function(e) 
      {
    $("#err").html(e).fadeIn();
      }          
    });
 }));
});
</script>
@endpush

