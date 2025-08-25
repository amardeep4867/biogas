@extends('layouts.masters.backend')
@section('content')
@section('title', 'Create Manage Target')
@php $editable = empty($editable) ? '' : $editable; @endphp 

<div class="row">

    <div class="pagetitle">
        <h1>Update Status</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{URL::to('/'.Auth::getDefaultDriver())}}">Home</a></li>
                <li class="breadcrumb-item active"><a href="{{URL::to('/'.Auth::getDefaultDriver().'/assign-application')}}">Assigned Applications</a></li>
                <li class="breadcrumb-item active">Update Status</li>
            </ol>
        </nav>
    </div>
    <div class="section dashboard">
        @include('layouts.partials.backend._flash')
          
        <div class="row ">
          @if($consumer->installer_status!='2')
            <form action="{{URL::to('/'.Auth::getDefaultDriver().'/installer-review/'.base64_decode($consumer->id))}}" id="submit-form" name="submit-form" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="col-xxl-12 padding_left_right15">
                    <div class="row form_cmn_stng">
                        <div class="col-xxl-12">
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-3 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="program_id">{{ __('Status') }}</label>
                                            <select class="form-control" id="status" name="status" >
                                                <option value="1" @if($consumer->installer_status=='1') selected @endif>Pending</option>
                                                <option value="2" @if($consumer->installer_status=='2') selected @endif>Installed</option>
                                                <option value="3" @if($consumer->installer_status=='3') selected @endif>Rejected</option>
                                                <option value="4" @if($consumer->installer_status=='4') selected @endif>On Hold</option>
                                            </select>
                                            <span class="text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6 col-12">
                                        <div class="form-group">
                                            <label for="name">{{ __('Remarks') }} <div id="addrequied"></div></label>
                                            <textarea  class="form-control" name="remarks" id="remarks"></textarea>
                                            <span class="text-danger">{{ $errors->first('remarks') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-footer pt-3">
                                <input type="submit" class="btn btn-info pull-right" value="Submit">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            @endif
            <div>Application No: {{$consumer->consumer_id}}</div>   
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Status</th>
                        <th scope="col">Remarks</th>
                        <th scope="col">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $key=>$log)
                    @php
                    if($log->status=='1')
                    {
                    $installer_status='Pending';
                    }
                    elseif($log->status=='2')
                    {
                    $installer_status='Installed';
                    }
                    elseif($log->status=='3')
                    {
                    $installer_status='Rejected';
                    }
                    elseif($log->status=='4')
                    {
                    $installer_status='On Hold';
                    }
                    @endphp
                    <tr>
                        <th scope="row">{{$key+1}}</th>
                        <td>{{$installer_status}}</td>
                        <td>{{$log->remarks}}</td>
                        <td>{{date('d M Y',strtotime($log->created_date))}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
</div>
@endsection
@push('backend-js')
<script>
    $(document).ready(function () {
        if({{$consumer->installer_status}}==2)
        {
             $("#remarks").attr("required", false);
                $("#addrequied").html("");
        }else{
               $("#remarks").attr("required", true);
                $("#addrequied").html("<span class='error'>*</span");
        }
        $("#status").change(function () {
            if ($(this).val() == 2)
            {
                $("#remarks").attr("required", false);
                $("#addrequied").html("");
                var upload="<tr id='uploadfile'><th>Please Upload Completion Certificate of Biogas Plant *</th><td><input name='installer_certificate' type='file' class='form-control' required accept='application/pdf'> <span style='color:red'><i>File should be only pdf format</i></span>\n\
     <a href='{{url('public/annexures/SNA/Completion Certificate of Biogas Plant.docx')}}' download><i class='fa-solid fa-download'></i></a></td></tr>";
  $("#remarks").after(upload);

            } else {
                $("#remarks").attr("required", true);
                $("#addrequied").html("<span class='error'>*</span");
                 $("#uploadfile").html('');
            }

        });
    });
    function changeState(state_id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            url: '{{URL::to("/".Auth::getDefaultDriver()."/getSNA")}}',
            type: "post",
            data: {state_id: state_id},
            datatpe: 'html',
            success: function (response) {
                if (response)
                {
                    $('#state_pia').val(response);
                }
            }
        });
    }
</script>

@endpush
