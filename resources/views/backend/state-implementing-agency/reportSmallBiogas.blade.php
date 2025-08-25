@extends('layouts.masters.backend')
@section('content')
<div class="mt-5">
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        <div class="row">
<!--            <div class="col-xxl-12 d-flex justify-content-start">
                <div class="" id="send_to_mnre" style="margin-right: 10px;"><a href="javascript:void(0)" class="btn btn-info pull-right">
                        <span class="btn-icon-wrapper pr-2 opacity-7"></span>  Forward to MNRE
                    </a>
                </div>

                <div class="" id="preview" style="margin-right: 10px;">
                    <span class="btn-icon-wrapper pr-2 opacity-7"></span> <button type="button" class="btn  btn-info" data-bs-toggle="modal" data-bs-target="#myModal" id="preSmallBiogas">
                        Preview 
                    </button>


                </div>
            </div>-->
        </div>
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
                                        <option value="4" @if(@$filters['status'] == "4") selected @endif>Forwarded</option>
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
<!--                                    <th><input type="checkbox" name="" id="checkall"></th>-->
                                    <th>Application ID</th>
                                    <th>Consumer name</th>
                                    <th>Email</th>
                                    <th>Contact No.</th>
                                    <th>Installer Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($smallBiogasData as $value)
                                <tr id="row_{{$value->id}}">
<!--                                    <th>
                                        @if($value->status!=4)
                                        <input type="checkbox" class="checkbox" value="{{$value->id}}">
                                        @endif
                                    </th>-->
                                    <td>{{$value->consumer_id}}</td>
                                    <td>{{$value->name}}</td>
                                    <td>{{$value->email}}</td>
                                    <td>{{$value->phone}}</td>
                                    
                                   
                                    <td>{{$value->installer_name}}</td>
                                    <td><a href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal" onclick="smallbiogasdetail({{$value->id}})" title="view">
                                            <i class="fa-solid fa-eye" style="color:#085170"></i>
                                        </a>  
                                        <a class="" href="{{URL::to(Auth::getDefaultDriver().'/track-application-small/'.base64_encode($value->id))}}"><i class="fa-solid fa-circle-check" style="color:#085170"></i></a>
                                        <!-- @if($value->status_by_mnre==1)|<a  href="{{URL::to('/'.Auth::getDefaultDriver().'/installer-assign-detail/small/'.base64_encode($value->id))}}"  title="appoint Installer">
                                           <i class="fa-solid fa-person" style="color:#085170"></i>
                                        </a>
                                        @endif -->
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
<div class="modal" id="myModal_installer">
    <div class="modal-dialog modal-xl" >
        <div class="modal-content ">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Installer</h4>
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
@endsection
@push('backend-js')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
                        $(document).ready(function() {
                        $('#send_to_mnre,#preview').hide();
                        $(function() {
                        $("#from_date").datepicker({
                        dateFormat: 'dd-mm-yy',
                                onSelect: function(selected) {
                                $("#to_date").datepicker("option", "minDate", selected)
                                }
                        });
                        $("#to_date").datepicker({
                        dateFormat: 'dd-mm-yy',
                                onSelect: function(selected) {
                                $("#from_date").datepicker("option", "maxDate", selected)
                                }
                        });
                        });
                        $("#checkall").change(function(){
                        var checked = $(this).is(':checked');
                        if (checked){
                        $(".checkbox").each(function(){
                        $(this).prop("checked", true);
                        $('#send_to_mnre,#preview').show();
                        });
                        } else{
                        $(".checkbox").each(function(){
                        $(this).prop("checked", false);
                        $('#send_to_mnre,#preview').hide();
                        });
                        }
                        });
                        // Changing state of CheckAll checkbox 
                        $("#search").click(function(){
                        var from_date = document.getElementById('from_date').value;
                        var to_date = document.getElementById('to_date').value;
                        var eDate = new Date(to_date);
                        var sDate = new Date(from_date);
                        if (from_date != '' && to_date != '' && sDate > eDate)
                        {
                        alert("Please ensure that the End Date is greater than or equal to the Start Date.");
                        return false;
                        }
                        });
                        $(".checkbox").click(function(){
                        if ($(".checkbox").length == $(".checkbox:checked").length) {
                        $("#checkall").prop("checked", true);
                        } else {
                        $("#checkall").prop("checked", false);
                        }
                        if ($(".checkbox:checked").length > 0)
                        {
                        $('#send_to_mnre,#preview').show();
                        } else{
                        $('#send_to_mnre,#preview').hide();
                        }
                        });
                        $("#preSmallBiogas").click(function(){

                        preview = [];
                        $(".checkbox:checked").each(function(){
                        preview.push($(this).val());
                        });
                        let text = preview.join();
                        $.ajax({
                        url: '{{URL::to("/".Auth::getDefaultDriver()."/previewSmallBiogasReportSNA")}}',
                                type: "POST",
                                data: {ids:text},
                                datatpe:'html',
                                success: function(response) {
                                if (response)
                                {
                                $(".modal-body").html(response);
                                $("#downloadPDF").html("<a href='{{URL::to(Auth::getDefaultDriver()." / reportSmallBiogasPdf / downloadPDF?download = pdf & id = ")}}" + text + "' class='btn btn-info pull-right'><span class='btn-icon-wrapper pr-2 opacity-7'><i class='fa fa-download fa-w-20'></i></span>Download PDF</a>");
                                }
                                }
                        });
                        });
                        $("#send_to_mnre").click(function(){
                        if (confirm("Are you sure?")) {
                        preview = [];
                        $(".checkbox:checked").each(function(){
                        preview.push($(this).val());
                        });
                        let text = preview.join();
                        $.ajaxSetup({
                        headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                        });
                        $.ajax({
                        url: '{{URL::to("/".Auth::getDefaultDriver()."/reportSendToMNRESmallBiogas")}}',
                                type: "post",
                                data: {ids:text},
                                datatype:'html',
                                success: function(response) {
                                if (response)
                                {
                                alert('Successfully sent to mnre');
                                }
                                for (var i = 0; i < preview.length; i++)
                                {
                                $("#row_" + preview[i]).find("td:eq(4)").html('<span style="color:blue">Forwarded</span>');
                                $("#row_" + preview[i]).find("th:eq(0)").html('');
                                }
                                }
                        });
                        }
                        });
                        });
                        function smallbiogasdetail(id){
                        $.ajax({
                        url: '{{URL::to("/".Auth::getDefaultDriver()."/previewSmallBiogasReportSNA")}}',
                                type: "POST",
                                data: {ids:id},
                                datatpe:'html',
                                success: function(response) {
                                if (response)
                                {
                                $(".modal-body").html(response);
                                $("#downloadPDF").html("<a href='{{URL::to(Auth::getDefaultDriver()." / reportSmallBiogasPdf / downloadPDF?download = pdf & id = ")}}" + text + "' class='btn btn-info pull-right'><span class='btn-icon-wrapper pr-2 opacity-7'><i class='fa fa-download fa-w-20'></i></span>Download PDF</a>");
                                }
                                }
                        });
                        }

                        function assignInstallerBiogas(installer_id, application_id, biogas_type){

                        if (installer_id == '')
                        {
                        alert('Please Installer Select');
                        return false;
                        }
                        $.ajax({
                        url: '{{URL::to("/".Auth::getDefaultDriver()."/assign-installer-biogas")}}',
                                type: "POST",
                                data: {installer_id:installer_id, application_id:application_id, biogas_type:biogas_type},
                                datatpe:'html',
                                success: function(response) {
                                if (response)
                                {
                                alert(response.message);
                                $("#row_" + application_id).find("td:eq(4)").html('<span style="color:blue">' + response.installer_name + '</span>');
                                }
                                }
                        });
                        }



</script>

@endpush

