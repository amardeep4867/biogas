@extends('layouts.masters.backend')
@section('content')
@section('title', ' Proposal for Medium Biogas Plants ( Above 25 M^3 to 25 M3) - Above 10 KW')
<div class="col-md-12">
     @include('layouts.partials.backend._flash')
    <div class="frontPagesBox">
        <div class="box box-primary">
           
                        
                <div class="box-header with-border text-right">
                </div>
                <div class="box-body">
                    <form action='{{URL::to(Auth::getDefaultDriver().'/mnre-add-medium-biogas-upto10-remarks')}}'   method="post" method="post" enctype="multipart/form-data">
                         @csrf
                          <input type="hidden" name="medium_below_plant_id" value="{{$consumer->id}}">
                    <table class="table table-bordered">
                        <tr>
                            <td width="20%">Name of state Govt. Nodal Deptt. / Nodal Agency / BDTC/ KVIC other Approved
                                Organization </td>
                            <th width="30%">{{$consumer['organization_name'] ?? ''}}
                                <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="organization_name" value="Please enter correct information for organization name"> @elseif($consumer_log && $consumer_log->organization_name==1)<input type="checkbox" checked name="organization_name" value="Please enter correct information for organization name"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" > @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" > @else &nbsp; @endif </span>
                            </th>
                            <td width="20%">Address of state Govt. Nodal Deptt./Nodal Agency/BDTC/ KVIC other Approved
                                Organization</td>
                            <th width="30%">{{$consumer['organization_address'] ?? ''}}
                                <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="organization_address" value="Please enter correct information for organization address"> @elseif($consumer_log && $consumer_log->organization_address==1)<input type="checkbox" checked name="organization_address" value="Please enter correct information for organization address"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                 @else &nbsp; @endif </span>
                            </th>
                        </tr>
                       
                         <tr>
                            <td>State</td>
                            <th>{{$consumer['state_name'] ?? ''}} 
                                 <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="state_id" value="Please enter correct state"> @elseif($consumer_log && $consumer_log->state_id==1)<input type="checkbox" checked name="state_id" value="Please enter correct state"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                  @else &nbsp; @endif </span>
                            </th>
                            <td>District</td>
                            <th>{{$consumer['district_name'] ?? ''}} 
                                 <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="district_id" value="Please enter correct district"> @elseif($consumer_log && $consumer_log->district_id==1)<input type="checkbox" checked name="district_id" value="Please enter correct district"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                  @else &nbsp; @endif </span>
                            </th>
                        </tr>
                       
                        
                         <tr>
                            <td>Sub District</td>
                            <th>{{$consumer['sub_district_name'] ?? ''}} 
                                 <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="sub_district_id" value="Please enter correct sub district name"> @elseif($consumer_log && $consumer_log->sub_district_id==1)<input type="checkbox" checked name="sub_district_id" value="Please enter correct sub district name"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                  @else &nbsp; @endif </span>
                            </th>
                      
                            <td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td>
                            <th>{{$consumer['project_name'] ?? ''}} 
                                 <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="project_name" value="Please enter correct information for project name"> @elseif($consumer_log && $consumer_log->project_name==1)<input type="checkbox" checked name="project_name" value="Please enter correct information for project name"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                  @else &nbsp; @endif </span>
                            </th>
                        </tr>
                        <tr>
                            <td>Address of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)
                            </td>
                            <th>{{$consumer['project_address'] ?? ''}}
                                 <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="project_address" value="Please enter correct information for project address"> @elseif($consumer_log && $consumer_log->project_address==1)<input type="checkbox" checked name="project_address" value="Please enter correct information for project name"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                  @else &nbsp; @endif </span>
                            </th>
                       
                            <td>Details of site indicating location and address with expected load and use of
                                electricity or biogas for thermal applications</td>
                            <th>{{$consumer['applications_details'] ?? ''}}
                                <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="applications_details" value="Please enter correct information for applications details"> @elseif($consumer_log && $consumer_log->organization_address==1)<input type="checkbox" checked name="applications_details" value="Please enter correct information for applications details"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                 @else &nbsp; @endif </span>
                            </th>
                        </tr>
                        <tr>
                            <td>Capacity of biogas plant (cubic meter per day/per hour)</td>
                            <th>{{$consumer['capacity'] ?? ''}}
                                <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="capacity" value="Please enter correct information for capacity"> @elseif($consumer_log && $consumer_log->capacity==1)<input type="checkbox" checked name="capacity" value="Please enter correct information for capacity"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" > 
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                @else &nbsp; @endif </span>
                            </th>
                       
                            <td>Mention details of cattles</td>
                            <th>Adult: {{$consumer['cattles_details']['no_adult'] ?? ''}}<br>
                                Age: {{$consumer['cattles_details']['age'] ?? ''}}<br>
                                Weight: {{$consumer['cattles_details']['weight'] ?? ''}}
                            </th>
                        </tr>
                        <tr>
                            <td>Any other source of waste (goats, pigs, poultry diary effluent, food, kitchen, Agro/
                                Food processing waste etc.)</td>
                            <th>{{$consumer['other_sources']}}</th>
                      
                            <td>Name of manufacturer/supplier and cost of 100% biogas engines, DG-Genset and associated
                                control panel etc')</td>
                            <th>{{$consumer['manufacturer_name'] ?? ''}}
                            <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="manufacturer_name" value="Please enter correct information for manufacturer name"> @elseif($consumer_log && $consumer_log->manufacturer_name==1)<input type="checkbox" checked name="manufacturer_name" value="Please enter correct information for manufacturer name"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                             @else &nbsp; @endif </span></th>
                        </tr>
                        <tr>
                            <td>Required daily demand /power in KWh/day')</td>
                            <th>{{$consumer['required_daily_power'] ?? ''}}
                            <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="required_daily_power" value="Please enter correct information for required daily power"> @elseif($consumer_log && $consumer_log->required_daily_power==1)<input type="checkbox" checked name="required_daily_power" value="Please enter correct information for required daily power"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                             @else &nbsp; @endif </span></th>
                      
                            <td>Required amount of biogas generation daily( in cubic metre) including cooking/
                                heating/cooling etc.(Kcal requirement per day for thermal energy applications)</td>
                            <th>{{$consumer['biogas_generation'] ?? ''}}
                            <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="biogas_generation" value="Please enter correct information for biogas generation"> @elseif($consumer_log && $consumer_log->biogas_generation==1)<input type="checkbox" checked name="biogas_generation" value="Please enter correct information for biogas generation"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                             @else &nbsp; @endif </span></th>
                        </tr>
                        <tr>
                            <td>No. of biogas plants units with capacity of each cubic metre proposed</td>
                            <th>{{$consumer['no_of_plants'] ?? ''}}
                            <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="no_of_plants" value="Please enter correct information for no of plants"> @elseif($consumer_log && $consumer_log->no_of_plants==1)<input type="checkbox" checked name="no_of_plants" value="Please enter correct information for no of plants"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                             @else &nbsp; @endif </span></th>
                       
                            <td>Estimated actual cost worked out by concerned user agency /manufacturer and verified by
                                concerned SND / SNA / KVIC /BDTC etc</td>
                            <th>{{$consumer['actual_cost'] ?? ''}}
                                <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="actual_cost" value="Please enter correct information for actual cost"> @elseif($consumer_log && $consumer_log->actual_cost==1)<input type="checkbox" checked name="actual_cost" value="Please enter correct information for actual cost"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                 @else &nbsp; @endif </span>
                            </th>
                             </tr>
                        <tr>
                            <td>Proposed operational hours per day entirely based on Biogas (100% biogas utilization
                                basis)</td>
                            <th>{{$consumer['operational_hours'] ?? ''}}
                            <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="operational_hours" value="Please enter correct information for operational hours"> @elseif($consumer_log && $consumer_log->operational_hours==1)<input type="checkbox" checked name="operational_hours" value="Please enter correct information for operational hours"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                             @else &nbsp; @endif </span></th>
                       
                            <td>Total estimated project cost (in Rs.)</td>
                            <th>{{$consumer['project_cost'] ?? ''}}
                                 <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="project_cost" value="Please enter correct information for project cost"> @elseif($consumer_log && $consumer_log->project_cost==1)<input type="checkbox" checked name="project_cost" value="Please enter correct information for project cost"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                    @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                                  @else &nbsp; @endif </span>
                            </th>
                             </tr>
                        <tr>
                            <td>Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)
                            </td>
                            <th>{{$consumer['amount_of_cfa'] ?? ''}}
                            <span class="approved_reject1"></span><span class="papproved">@if(!$consumer_log) <input type="checkbox" name="amount_of_cfa" value="Please enter correct information for amount of cfa"> @elseif($consumer_log && $consumer_log->amount_of_cfa==1)<input type="checkbox" checked name="amount_of_cfa" value="Please enter correct information for amount of cfa"> @elseif($consumer_log && $consumer_log->status==1) <img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >
                                @elseif($consumer_log && $consumer_log->status==3) <img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >
                             @else &nbsp; @endif </span></th>
                       
                            <td> Upload Undertaking on Non- Judical Stamp/e - Stamp paper</td>
                            <th><a href="{{url('storage/documents/systems/BioDocument/'.$consumer['undertaking'])}}">View</a>
                            </th>
                        </tr>
                         <tr>
    <td>SNA Status</td>
    <th colspan="3">
       <span style="color:blue;">Forwarded</span>
   </th>
</tr>
<tr>
    <td>SNA Remarks</td>
    <th colspan="3"><span style="color:green;">{{$consumer->sna_remarks}}</span></th>
</tr>
<tr>
    <td>Remarks To MNRE</td>
    <th colspan="3">
     <span style="color:blue;">{{$consumer->mnre_remarks_by_sna}}</span>
 </th>
</tr>
@if($consumer->status_by_mnre!=0)
<tr>
    <td>MNRE Status</td>
    <th colspan="3">
 @if($consumer->status_by_mnre==1)
                            <span style="color:green;">Verified</span>
                             @elseif($consumer->status_by_mnre==2)
                             <span style="color:blue;">Partial Verified</span>
                              @elseif($consumer->status_by_mnre==3)
                             <span style="color:red;">Rejected</span>
                             @endif
      
</tr>
<tr>
    <td>MNRE Remarks</td>
    <th colspan="3">
@if($consumer->status_by_mnre==1)
                            <span style="color:green;">{{$consumer->remarks_by_mnre_report}}</span>
                             @elseif($consumer->status_by_mnre==2)
                             <span style="color:blue;">{{$consumer->remarks_by_mnre_report}}</span>
                              @elseif($consumer->status_by_mnre==3)
                             <span style="color:red;">{{$consumer->remarks_by_mnre_report}}</span>
                             @endif
 </th>
</tr>
@endif
@if($consumer->status_by_mnre==0) 
<tr>
    <td>Status By MNRE *</td>
    <th colspan="3">
        <input type="radio" name="status" class="status" id="approved" value="1"> Verified
        <input type="radio" style="margin-left: 30px;" name="status" class="status" id="partial_approved" value="2"> Send Back For Correction <span style="color:red;">(please do checkbox check for incorrect detail)</span>
        <input type="radio" style="margin-left: 30px;" name="status" class="status" id="reject" value="3"> Reject
    </th>
</tr>
<tr id="remarks">
    <td>Remarks By MNRE *</td>
    <th colspan="3"><textarea name="comment" id="sna_remarks" required class="form-control"></textarea>
      
    </th>
   </tr>
   
    
    <tr><td></td><th colspan="3"><input type="submit" class="btn btn-success" name="submit" id="submit" value="Status Update"></th></tr>
  @endif
  <tr>       
                <tr>
                <td></td>
                        <th colspan="3">
                          <a href="{{URL::to(Auth::getDefaultDriver().'/medium-biogas-10KW-list/')}}"<button type="button" class="btn btn-primary">Back</button></a>
                    </th>
                    </tr>
                    </table>
                </form> 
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
     var arr = [];
      $(document).ready(function(){
        var sna_remarks = $("#sna_remarks").val();
        if(sna_remarks!='')
        {
           arr = sna_remarks.split(",");
        }
        $('input[type="checkbox"]').click(function(){
            if($(this).prop("checked") == true){
                arr.push($(this).val());
                $("#sna_remarks").val(arr);
            }
            else if($(this).prop("checked") == false){
                 var x = arr.indexOf($(this).val());
                arr.splice(x,1);
                 $("#sna_remarks").val(arr);
            }
         });
         });

  $("#approved").click(function(){
  $("#uploadfile").html('');
    arr = [];
  $(".approved_reject1").show();
  $(".approved_reject1").html('<img src="{{ URL::asset('public/images/checked.png') }}" width="16" height="16" >');
  $("input:checkbox").each(function() {
            this.checked = false;
        });
  $(".papproved").hide();
  $("#sna_remarks").val("Proposal has been verified");
  var upload="<tr id='uploadfile'><th>Upload in Principal Apporval *</th><td><input name='upload_file_by_mnre_report' type='file' class='form-control' required accept='application/pdf'> <span style='color:red'><i>File should be only pdf format</i></span></td></tr>";
  $("#remarks").after(upload);
});
   $("#partial_approved").click(function(){ 
  $(".approved_reject1").hide();
  $(".papproved").show();
  $("#uploadfile").html('');
});
  $("#reject").click(function(){
    arr = [];
  $("#uploadfile").html('');
  $(".approved_reject1").show();
   $(".approved_reject1").html('<img src="{{ URL::asset('public/images/cross.png') }}" width="16" height="16" >');
  $(".papproved").hide();
   $("input:checkbox").each(function() {
            this.checked = false;
        });
  $("#sna_remarks").val("Proposal has been rejected");
});
    $("#submit").click(function(){
        var sna_remarks = $("#sna_remarks").val();
        var status = $(".status").val();
        var error=0;
        if ($('input[name="status"]:checked').length == 0) {
         alert('please choose status by MNRE');
         return false;
        }
        if(sna_remarks=="")
        {
            alert('please enter remarks');
            return false;
        }
        var statusValue = $('input[name="status"]:checked').val();
         var numberOfChecked = $('input:checkbox:checked').length;
      if(statusValue==2 && numberOfChecked==0)
      {
        alert('Please at least one checkbox check for send back for correction');
         return false;
      }
    });
    
</script>
<!-- popup jquery -->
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
        url: '{{URL::to("/".Auth::getDefaultDriver()."/medium/below/save")}}',
        type: "POST",
        data: $('#ajax-contact-form').serialize(),
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
            $('#ajax-contact-form')[0].reset();
           alert('Forworded to Mnre status has been updated successfully');
           $('#myModal').modal('toggle'); 
           window.location = '{{URL::to(Auth::getDefaultDriver().'/medium-biogas-10KW-list/')}}';
       }

        }
       });
  }
  })
}
</script>
@include('modals.consumerInstallerAssociation')
@endsection
<!-- @section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection -->