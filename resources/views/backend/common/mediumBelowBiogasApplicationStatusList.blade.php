@extends('layouts.masters.backend')
@section('content')
@section('title', 'Medium Biogas Requests')


  <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<div class="">
    <div class="col-md-12 main_table_form ">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                <form action="{{url(Auth::getDefaultDriver().'/medium-upto10KW-biogas-status-application/rejected')}}" method="post">@csrf
                    <div class="row pb-3">
                        @if (Auth::getDefaultDriver() === 'mnre')
                        <div class="col-md-3 filter_states">
                            <label>State</label>
                            <select class="form-control select2" name="filter[state]">
                                <option selected value="All">All</option>
                                @foreach($states as $state)
                                <option value="{{$state['code']}}" @if($state['code'] == @$filters['state']) selected @endif>{{$state['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                        </div>
                         @endif
                    </div>
                </form>
                <div class="mt-25">
                    <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Applicasdsadastion ID</th>
                                <th>Organization Name</th>
                                <th>Project Name</th>
                                <th>Manufacturer Name</th>
                                <th>No of Plants</th>
                                 <th>Status</th>
                                 
                                 <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mediumBiogasData as $biogasData)
                            <!-- mediumBiogasData ek varriable hai jo mnre controller mai define kiya hai -->
                            <tr id="row_{{$biogasData->id}}">
                                <td>{{$biogasData->application_id}}</td>
                                <td>{{$biogasData->organization_name}}</td>
                                <td>{{$biogasData->project_name}}</td>
                                <td>{{$biogasData->manufacturer_name}}</td>
                                <td>{{$biogasData->no_of_plants}}</td>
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
                                <td>
                                    <a class=""
                                        href="{{URL::to(Auth::getDefaultDriver().'/displayBelow10KW/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a>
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
<!-- ///popup /// -->
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Remarks</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form name="ajax-contact-form" id="ajax-contact-form" method="post" action="javascript:void(0)">
            <input type="hidden" name="small_biogas_id" id="small_biogas_id" value="">
            <input type="hidden" name="status" id="mnre_status" value="">
            <textarea name="mnre_remarks_by_sna" id="mnre_remarks_by_sna"></textarea>
            <input type="submit" id="submit" name="submit" value="Forward to Mnre">
        </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<script>
    function popup(id)
    { 
       $("#small_biogas_id").val(id);
       $("#mnre_status").val(4);
    }   
</script>
<script>
if ($("#ajax-contact-form").length > 0) {
$("#ajax-contact-form").validate({
  rules: {
    mnre_remarks_by_sna: {
    required: true,
    maxlength: 200
  },
  },
  messages: {
  mnre_remarks_by_sna: {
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
        url: "{{url('state-implementing-agency/medium/below/save')}}",
        type: "POST",
        data: $('#ajax-contact-form').serialize(),
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
            $('#ajax-contact-form')[0].reset();
           alert('Forword to Mnre status has been updated successfully');
           $('#myModal').modal('toggle');
           $("#row_"+response).find("td:eq(5)").html('<span style="color:blue">Forwarded</span>');
           $('#forwardToMnre_'+response).hide();
       }

        }
       });
  }
  })
}
</script>
@endsection