@extends('layouts.masters.backend')
@section('content')
@section('title', 'Consumer Interest Form')
<section class="about_program_section">
  <div class="container-fluid">
    <div class="row ">
      <div class="col-md-12 pt-5">
        <h3 class="hdng_green text-center">Application Status</h3>
      </div>
      </div>
      <div class="row px-2 pt-5 pb-5 mb-3">

      <div class="col-md-12 white_bg_with_border_shaddow">
        <p><h4 class="hdng_orange">Application Number</h4></p>
        <p>{{$arr['application_no']}}</p>
       <p class="table-responsive"> 
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Consumer Account Name</th>
              <th>Mobile Number</th>
              <th>Email ID</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>{{$arr['consumer_name']}}</td>
              <td>{{$arr['mobile_number']}}</td>
              <td>{{$arr['email_id']}}</td>
            </tr>
            
          </tbody>
        </table>
       </p>
      
        
       <p><h4 class="hdng_orange pt-3">Track Status</h4></p>
    
       <div class=" pt-4 pb-4" style="padding-left: 15px;">
        <div class="track_steps step1">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle"> <span class="step_count"> 1 </span> </p>  </div>
          <div class=" track_content_list">
            <div><strong>Submitted Appplication</strong></div>
            <div>@if($arr['submitted_application']!='') {{date('d M y',strtotime($arr['submitted_application']))}} @endif</div>
          </div>
        </div>
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle @if($arr['sna_review']=='') pending_now @endif"> <span class="step_count"> 2 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Application Review SNA</strong></div>
            <div>@if($arr['sna_review']!=''){{date('d M y',strtotime($arr['sna_review']))}} @endif</div>
            <p><small>{{$arr['inprincipal_remarks']}}</small></p>
          </div>
        </div>
        <div class="track_steps step3">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle @if($arr['inprincipal_approval']=='') pending_now @endif"><span class="step_count"> 3 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Inprinciple Approved Received</strong></div>
            <div>@if($arr['inprincipal_approval']!='') {{date('d M y',strtotime($arr['inprincipal_approval']))}} @endif</div>
             <p><small>{{$arr['inprincipal_remarks']}}</small></p>       
          </div>
        </div>
        <div class="track_steps step4">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle @if($arr['installer_assigned_date']=='') pending_now @endif"><span class="step_count"> 4 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Assign Installer</strong></div>
            <div>@if($arr['installer_assigned_date']!='') {{date('d M y',strtotime($arr['installer_assigned_date']))}} @endif</div>
                 
          </div>
        </div>
        <div class="track_steps step5">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 5 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Plant Installed</strong></div>
          </div>
        </div>
        <div class="track_steps step5">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 6 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Assigned Inspector</strong></div>
          </div>
        </div>
        <div class="track_steps step5">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 7 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Plant Commissioned</strong></div>
          </div>
        </div>
        <div class="track_steps step5">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 8 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Plant Completed Report Submitted (PCR Submitted)</strong></div>
          </div>
        </div>
        <div class="track_steps step5">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 9 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Ready For CFA</strong></div>
          </div>
        </div>
        <div class="track_steps  step6">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 10 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>CFA Relied/Dashboard</strong></div>
          </div>
        </div>
        
        <div class="clearfix" style="clear: both;"></div>
        <!-- <div style="text-align: end;"> <button type="button" class="btn btn-success">Ok</button></div> -->
      </div>
      </div>
    </div>
  </div>

</section>

@endsection

