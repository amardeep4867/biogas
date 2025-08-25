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
 @if(isset($arr['application_no']))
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
    
       <div class=" pt-4 pb-4 d-flex justify-content-left" style="padding-left: 15px;">
        <div class="track_steps step1">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['application_submitted']) ? 'completed' : '' }}"> <span class="step_count"> 1 </span> </p>  </div>
          <div class=" track_content_list">
            <div><strong>Submitted Appplication</strong></div>
            <div><!-- @if($arr['submitted_application']!='') {{date('d M y',strtotime($arr['submitted_application']))}} @endif -->
             {{$arr['application_submitted']}} 
            </div>
          </div>
        </div>
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['installer_assigned']) ? 'completed' : '' }}"> <span class="step_count"> 2 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Installer Assigned </strong></div>
            <div>{{$arr['installer_assigned']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @if($arr['installer_application_cancelled']!='')
         <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['installer_application_cancelled']) ? 'completed' : '' }}"><span class="step_count"> 3 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Cancelled </strong></div>
            <div>{{$arr['installer_application_cancelled']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @else
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['installer_verification']) ? 'completed' : '' }}"><span class="step_count"> 3 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Installation in progress</strong></div>
            <div>{{$arr['installer_verification']}} </div>
             <p><small></small></p>
          </div>
        </div>
       
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['installer_submitted']) ? 'completed' : '' }}"><span class="step_count"> 4 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Installation complete</strong></div>
            <div>{{$arr['installer_submitted']}} </div>
             <p><small></small></p>
          </div>
        </div>
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['inspector_assigned']) ? 'completed' : '' }}"><span class="step_count"> 5 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong> Inspector Assigned </strong></div>
            <div>{{$arr['inspector_assigned']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @if($arr['returned_to_installer'] != '')
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['returned_to_installer']) ? 'completed' : '' }}"><span class="step_count"> 6 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong> Returned to Installer </strong></div>
            <div>{{$arr['returned_to_installer']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @endif
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['inspector_submitted']) ? 'completed' : '' }}"><span class="step_count"> 6 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong> Installed and Verified </strong></div>
            <div>{{$arr['inspector_submitted']}} </div>
             <p><small></small></p>
          </div>
        </div>

        @if(isset($arr['to_be_verified']) && $arr['to_be_verified'] != '')
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['to_be_verified']) ? 'completed' : '' }}"><span class="step_count"> 7 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong> To be Verified </strong></div>
            <div>{{$arr['to_be_verified']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @elseif($arr['returned_to_inspector']!='')
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['returned_to_inspector']) ? 'completed' : '' }}"><span class="step_count"> 8 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>Returned to Inspector </strong></div>
            <div>{{$arr['returned_to_inspector']}} </div>
             <p><small></small></p>
          </div>
        </div>
        
        @elseif($arr['verified']!='')
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['verified']) ? 'completed' : '' }}"><span class="step_count"> 8 </span></p>  </div>
          <div class="track_content_list">
            <div><strong> Verified </strong></div>
            <div>{{$arr['verified']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @else
        <div class="track_steps step2">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['rejected']) ? 'completed' : '' }}"><span class="step_count"> 8 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong> Rejected by SNA </strong></div>
            <div>{{$arr['rejected']}} </div>
             <p><small></small></p>
          </div>
        </div>
        @endif
        <div class="track_steps step6">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle {{ !empty($arr['subsidy']) ? 'completed' : '' }}"><span class="step_count"> 9</span></p>  </div>
          <div class=" track_content_list">
            <div><strong> Subsidy Disbursed </strong></div>
            <div>{{$arr['subsidy']}} </div>
             <p><small></small></p>
          </div>
        </div>
      @endif
@endif

        <!-- <div class="track_steps  step6">
          <div class="d-flex justify-content-center circle_list"> <p class="track_circle pending_now"> <span class="step_count"> 10 </span></p>  </div>
          <div class=" track_content_list">
            <div><strong>CFA Relied/Dashboard</strong></div>
          </div>
        </div>  -->
        
        <div class="clearfix" style="clear: both;"></div>
        <!-- <div style="text-align: end;"> <button type="button" class="btn btn-success">Ok</button></div> -->
      </div>
      </div>
    </div>
  </div>

</section>

@endsection

