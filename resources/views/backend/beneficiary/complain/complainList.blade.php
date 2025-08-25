@extends('layouts.masters.backend')
@section('content')

@section('title', 'Beneficiaries')
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
         <h2 style="padding-top:20px;">Complain List</h2>
          <div class="col-md-12">
                <a href="{{URL::to('beneficiary/create-complain')}}" class="btn btn-info">
                    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>Add Complain</a>
            </div>
        <div class="row px-2">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>Application No.</th>
                            <th>Complain Date</th>
                            <th>Working Status</th>
                            <th>Complain Reason</th>
                            <th>Complain Type</th>
                            <th>Visit Time</th>
                            <th>Contact Number</th>
                           <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complains as $complain)
                        <tr>
                            <td>{{$complain->application_no}}</td>
                            <td>{{date('d M Y',strtotime($complain->complain_date))}}</td>
                            <td>{{$workingStatus[$complain->working_status]}}</td>
                            <td>{{$complainReasons[$complain->complain_reasons]}}</td>
                            <td>{{$complainType[$complain->complain_type]}}</td>
                            <td>{{date('d M Y h:i A',strtotime($complain->site_visit_date_time))}}</td>
                             <td>{{$complain->contact_number}}</td>
                              <th><a class="" data-bs-toggle="modal" data-bs-target="#myModal" onclick="popup({{$complain->id}})"><i class="fa-solid fa-eye" style="color:#085170"></i></a></th>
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

<script type="text/javascript">
    function popup(id)
    { 
      $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  
      $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/ajax-complain-detail")}}',
        type: "POST",
        data: {complain_id:id},
        datatype:'html',
        success: function( response ) {
            if(response)
            {
           $('.modal-body').html(response);
       }

        }
       });
    }
</script>
@endpush
