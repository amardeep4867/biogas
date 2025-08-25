@extends('layouts.masters.backend')
@section('content')
@section('title', 'Small Biogas Application')
<div class="text-start pb-2"><h4>Rejected Consumer List</h4></div>
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                <form action="{{url(Auth::getDefaultDriver().'/small-biogas-status-application/rejected')}}" method="post">@csrf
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
                <div class="row px-2" >
                <div class="col-md-12 inner_table_form">
                    <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Application No</th>
                                <th>Consumer name</th>
                                <th>State</th>
                                <th>Submit Date</th>
                                <th>SNA</th>
                                <th>Rejected By</th>
                                <th>Rejected Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($smallBiogasData as $biogasData)
                            @php
                            if($biogasData->status=='2' && $biogasData->inspector_status=='')
                            {
                                $rejector='Installer';

                            }elseif($biogasData->status=='6' && $biogasData->inspector_status=='8')
                            {
                                $rejector='Inspector';
                            }
                            else{
                              $rejector='';
                            }

                            @endphp
                               <tr id="row_{{$biogasData->id}}">
                                <td>{{$biogasData->consumer_id}}</td>
                                <td>{{$biogasData->name}}</td>
                                <td>{{$biogasData->state_name}}</td>
                               <td>{{date('d-m-Y',strtotime($biogasData->created_at))}}</td>
                                  <td> {{App\Models\Consumer::getSNAName($biogasData->sna_id)}}</td>
                                   <td>{{$rejector}}</td>
                                    <td>{{App\Models\ConsumerLog::applicationRejectDate($biogasData->id,$rejector)}}</td>
                                <td>
                                    <a class=""
                                        href="{{URL::to(Auth::getDefaultDriver().'/small-biogas/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a> 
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
<div class="modal" id="myModalsmall">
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
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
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
        var fd = new FormData();
        
        var files = $('#file')[0].files;
         if(files.length > 0 ){
           fd.append('file',files[0]);
       }

      $.ajax({
        url: "{{url('state-implementing-agency/save')}}",
        type: "POST",
         data: fd,
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
            $('#ajax-contact-form')[0].reset();
           alert('Forword to Mnre status has been updated successfully');
           $('#myModalsmall').modal('toggle');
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

