    @extends('layouts.masters.backend')
@section('content')
@section('title', ' Proposal for Small Biogas Plants (1 M^3 to 25 M^3)')
@php
                            
                            $color="";
                            $status="";
                            $status_data1="";
                            $status_data2="";
                            $status_data21="";
                            $status_data3="";
                            $status_data31="";
                            $status_data4="";
                            $status_data5="";
                            $status_data6="";
                            $status_data7="";
                            $status_data8="";
                            $status_data9="";

                            $biogas_plant_type=Config::get('constants.biogas_plant_type');

                            if($consumer['biogas_plant_type']==1)
                            {
                                $plant_type=$biogas_plant_type[$consumer['biogas_plant_type']];
                                $text1='Upload GST Bill with Beneficiary details';
                                $text2='Post Installation with BG Plant and User';
                            }
                            elseif($consumer['biogas_plant_type']==2)
                            {
                                $plant_type=$biogas_plant_type[$consumer['biogas_plant_type']];
                               $text1='Construction Phase (Mid - Installation)';
                               $text2='Post Installation with BG Plant and User'; 
                            }
                            elseif($consumer['biogas_plant_type']==3)
                            {
                                 $plant_type=$biogas_plant_type[$consumer['biogas_plant_type']];
                               $text1='Construction Phase (Mid - Installation)';
                               $text2='Post Installation with BG Plant and User';   
                            }
                            else
                            {
                                $plant_type='';
                                $text1='Construction Phase (Mid - Installation)';
                                $text2='Post Installation with BG Plant and User';    
                            }



                           if($consumer['status']==0)
                           {
                            $color="#000000";
                            $status='No Action';
                           }elseif($consumer['status']==1)
                           {
                            $color="green";
                            $status='Installer Assigned';
                           }
                           elseif($consumer['status']==2)
                           {

                             $small_biogas_application_cancel_reason_list=Config::get('constants.small_biogas_application_cancel_reason_list');

                             $installer_cancel_reason_arr=explode(',',$consumer['installer_cancel_reason']);
                            //  dd([$installer_cancel_reason_arr]);
                             $arr_value=[];
                             foreach($installer_cancel_reason_arr as $arr)
                             {
                                   $arr_value[]=$small_biogas_application_cancel_reason_list[$arr]; 
                             }
                             $arr_value=implode(', ',$arr_value);
                             $color="#808080";
                            $status='Cancelled';
                            $status_data1='Cancel Reason: ' .$arr_value;
                             $status_data2='Cancel Remarks:'.$consumer['installer_cancel_remarks'];                       
                              }
                           elseif($consumer['status']==3)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($consumer['status']==4)
                           {
                            $color="green";
                            $status='Installation';
                            $status_data1='Biogas Plant Type:' .$plant_type;

                            $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/before/').'/'.$consumer['installer_upload_photo_before'];
                            $status_data2=$text1;                           
                           }
                           elseif($consumer['status']==5)
                           {
                            $color="green";
                            $status='Installation';
                            $status_data1='Biogas Plant Type: ' .$plant_type;
                            $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/before/').'/'.$consumer['installer_upload_photo_before'];
                            $status_data2=$text1;  
                             $status_data31 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/after/').'/'.$consumer['installer_upload_photo_after'];
                            $status_data3=$text2;  
                           }
                           elseif($consumer['status']==6)
                           {
                            $color="red";
                            $status='Assign Inspector';
                            if($consumer['biogas_plant_type'])
                            {
                            $status_data1='Biogas Plant Type: '.$plant_type;
                            }else
                            {
                                $status_data1='';
                            }
                            if(isset($consumer['reverify_installer_upload_photo_before']) && $consumer['reverify_installer_upload_photo_before'] != ''){
                                //  return 12346556464;
                                 $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/reverifyBefore/').'/'.$consumer['reverify_installer_upload_photo_before'];                              
                            
                              
                            $status_data31 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/reverifyAfter/').'/'.$consumer['reverify_installer_upload_photo_after'];
                            }else{
                                // return 7878888;
                                 $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/before/').'/'.$consumer['installer_upload_photo_before'];                              
                            
                              
                            $status_data31 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/after/').'/'.$consumer['installer_upload_photo_after'];
                            }

                            $status_data2=$text1;  
                            $status_data3=$text2; 
                            if($SmallBiogasPlantInformation)
                            { 
                            $status_data4='Suitable Plant: ' .$SmallBiogasPlantInformation->suitable_plant;
                            $status_data5='Suitable Plant Size:' .$SmallBiogasPlantInformation->suitable_plant_size;  
                            $status_data6='User Service Cards:' .$SmallBiogasPlantInformation->user_service_cards;   
                            $status_data7='Contact Details:' .$SmallBiogasPlantInformation->contact_details;
                            if(isset($consumer['reverify_plant_lat']) && $consumer['reverify_plant_lat'] != ''){
                                $status_data8='Latitude:' .$consumer['reverify_plant_lat'];  
                                $status_data9='Longitude:' .$consumer['reverify_plant_long'];  
                            }else{
                                $status_data8='Latitude:' .$consumer['plant_lat'];  
                                $status_data9='Longitude:' .$consumer['plant_long'];    
                            }  
                            }
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==7)
                           {
                            $color="green";
                            $status='Inspector Assigned';
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==8)
                           {
                            $color="green";
                            $status='Application Cancelled by inspector';
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==9 || $consumer['inspector_status']==10)
                           {
                            $color="green";
                            $status='Installed and Verified';
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==11)
                           {
                            $color="orange";
                            $status='Returned to Inspector';
                           }
                           if($consumer['status']==7 && $consumer['inspector_status']==8)
                           {
                            $color="orange";
                            $status='Returned to Installer';
                           }
                            @endphp
                            <style type="text/css">
                                .inspctr_asigns .select2-container{}
                                
                            </style>
<div class="col-md-12 ">
    @include('layouts.partials.backend._flash')
    <div class="frontPagesBox">
        <div class="box box-primary">

            <div class="box-body">

                <div class="card-header border-0">
                    <h3 class="card-title text-center"> Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25
                        M<sup>3</sup>) <br>
                        Application No. : {{$consumer['consumer_id'] ?? ''}}
                    </h3>
                    <br>

                </div>
               <a href="{{URL::to(Auth::getDefaultDriver().'/download-small-biogas/'.$consumer['id'].'/downloadPDF?download=pdf')}}" class="btn btn-info pull-right mb-4">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-download fa-w-20"></i></span>Download PDF</a>
                    <div class="table-responsive" style="padding: 15px;
                         background: #ffffff;
                         border: 1px solid #dedede;
                         border-radius: 8px;
                         box-shadow: 0 0 15px #00000033;">
                    <form action="{{url('state-implementing-agency/assignInstallerSmallBiogas')}}" method="post">
                    @csrf
                    <input type="hidden" name="small_plant_id" value="{{$consumer->id}}">
                        <table class="table ">
                            <tr>
                                <td width="20%">Name </td>
                                <th width="30%">{{$consumer['name'] ?? ''}}</th>
                                <td width="20%">Contact Number</td>
                                <th width="30%">{{$consumer['phone'] ?? ''}} </th>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <th>{{$consumer['email']}}</th>
                                <td>Category</td>
                                <th style="padding-bottom: 20px!important;">
                                    @if($consumer->category == 'gen')
                                    <span>General</span>
                                    @elseif(($consumer->category == 'sc'))
                                    <span>SC</span>
                                    @elseif(($consumer->category == 'st'))
                                    <span>ST</span>
                                    @else
                                    <span>Not Defined</span>
                                    @endif
                                         </th>
                            </tr>
                            <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Address Details
                                    
                                </th>
                            </tr>
                            <tr>
                                <td>State</td>
                                <th><span class="approved_reject1"></span><span class="papproved"> {{$consumer['state_name'] ?? ''}} </span>
                                </th>
                                <td>District</td>
                                <th>{{$consumer['district_name'] ?? ''}}</th>                                       
                            </tr>

                            <tr>
                                <td>Sub District</td>
                                <th>{{$consumer['sub_districts_name'] ?? ''}}</th>
                                <td>Block</td>
                                <th>{{$consumer['blocks_name'] ?? ''}} </th>
                                </th>
                            </tr>
                            <tr>
                                <td>Village</td>
                                <th>{{$consumer['village_name'] ?? ''}} </th>
                                <td>Localbody Type</td>
                                <th>
                                    @if($consumer->localbody_type == '2')
                                    <span>Urban</span>
                                    @else
                                    <span>Rural</span>
                                    @endif
                                </th>
                            </tr>
                            <tr>
                                <td>Panchayat</td>
                                <th>{{$consumer['localbody_name'] ?? ''}} 
                                    </th>
                                <td>Ward No.</td>
                                <th>{{$consumer['ward_name'] ?? ''}}</th>
                            </tr>
                            <tr>
                                <td>Post office</td>
                                <th>{{$consumer['post'] ?? ''}} 
                                  </th>
                                <td>House No.</td>
                                <th style="padding-bottom: 20px!important;">{{$consumer['house_no'] ?? ''}} </th>
                            </tr>
                            <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Other Details
                                    
                                </th>
                            </tr>
                            
                            <tr>
                                <td>Do you require toilet linked biogas plants?</td>
                                <th>
                                    @if($consumer->toilet_linked == '1')
                                    <span>yes</span>
                                    @else
                                    <span>No</span>
                                    @endif
                               
                                </th>
                                <td>Do you already have a biogas plant installed?</td>
                                <th>
                                    @if($consumer->existing_biogas_plant == '1')
                                    <span>yes</span>
                                    @else
                                    <span>No</span>
                                    @endif
                                  </th>
                            </tr>
                            <tr>
                                <td>Do you require biogas slurry filter unit?</td>
                                <th>
                                    @if($consumer->slurry_filter_unit == '1')
                                    <span>yes</span>
                                    @else
                                    <span>No</span>
                                    @endif
                                </th>
                                <td>Number of cattle available</td>
                                <th >@if($consumer->cattle_available ==1) <span>Yes</span>@endif 
                                    @if($consumer->cattle_available == '1')
                                    <span>Big Buffaloe: {{$consumer['number_of_cattles']['BuffaloesBig'] ?? ''}} <br>
                                        Small Buffaloe: {{$consumer['number_of_cattles']['BuffaloesSmall'] ?? ''}}<br>
                                        Big Cow: {{$consumer['number_of_cattles']['CowsBig'] ?? ''}}<br>
                                        Small Cow: {{$consumer['number_of_cattles']['CowsSmall'] ?? ''}}</span>
                                    @endif
                                </th>
                            </tr>
                            <tr>
                                <td colspan="4" style="padding-bottom: 20px!important;">Status: <strong style="color:{{$color}}">{{$status}}</strong></td>
                            </tr>
                             @if(Auth::getDefaultDriver()=='state-implementing-agency')
                             <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Bank Details
                                    
                                </th>
                            </tr>
                             
                            <tr>
                                <td>Bank Account Name</td>
                                <th>{{$bankDetail->bank_user_name??''}}</th>
                                <td>Bank Name</td>
                                <th>{{$bankDetail->bank_name??''}}</th>
                            </tr>
                            <tr>
                                <td>Bank Address</td>
                                <th>{{$bankDetail->branch_address??''}}</th>
                                <td>Account No</td>
                                <th>{{$bankDetail->bank_account_no??''}}</th>
                            </tr>
                            <tr>
                                <td>Account Seeded to Aadhar</td>
                                <th>{{$bankDetail->account_seeded_to_aadhar??''}}</th>
                                <td>IFSC Code</td>
                                <th style="padding-bottom: 20px!important;">{{$bankDetail->ifsc_code??''}}</th>
                            </tr>
                            @endif
                           <tr>
                             @if($consumer->installer_id)
                             <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Installation Detail:
                                    
                                </th>
                            </tr>
                        
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Installer Name:</strong> {{$installerdetail->name}}</p>
                                <p><strong>Installer Email:</strong> {{$installerdetail->email}}</p>
                                <p><strong>Installer Contact No.:</strong> {{$installerdetail->phone}}</p>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="4" style="padding-bottom: 20px!important;">
                                <p>{{$status_data1}}</p>
                                <p>{{$status_data2}}
                                @if($status_data21) 
                                    <a class="btn btn-primary" href="{{$status_data21}}" target="_blank">View</a>
                                    @endif
                                </p>
                                <p>{{$status_data3}}
                                     @if($status_data31) 
                                    <a class="btn btn-primary" href="{{$status_data31}}" target="_blank">View</a>
                                    @endif
                                </p>
                                <p>{{$status_data4}}</p>
                                <p>{{$status_data5}}</p>
                                <p>{{$status_data6}}</p>
                                <p>{{$status_data7}}</p>
                                <p>{{$status_data8}}</p>
                                <p>{{$status_data9}}</p>
                            </td>
                        </tr>
                         @if($consumer->inspector_id)
                         <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Inspection Detail:
                                    
                                </th>
                            </tr>
                        
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Inspector Name:</strong> {{$inspectordetail->name}}</p>
                                <p><strong>Inspector Email:</strong> {{$inspectordetail->email}}</p>
                                <p><strong>Inspector Contact No.:</strong> {{$inspectordetail->phone}}</p>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="4">
                                
                                @if($consumer['inspector_status']=='9' || $consumer['inspector_status']=='10')
                                <p><b>Inspector Inspections</b></p>
                                <p>Confirm the size: {{$inspection->confirm_size??''}}</p>
                                <p>Confirm the application no.: {{$inspection->confirm_application_no??''}}</p>
                                <p>Name of the Installer: {{$inspection->confirm_installer_name??''}}</p>
                                <p>Confirm Bank Account: {{$inspection->confirm_account_details??''}}</p>
                                <p>Quality of biogas construction/Installation/Biogas plant: {{$inspection->quality_of_biogas_plant??''}}</p>
                                <p>Installed Biogas plant linked with sanitary toiled: {{$inspection->linked_sanitary_toilet??''}}</p>
                                <p>The installed biogas linked with slurry filter unit: {{$inspection->linked_slurry_filter_unit??''}}</p>
                                <p>Is the flame quality at biogas stove good: {{$inspection->flame_quality_biogas_stove??''}}</p>
                                <p>Whether use has started biogas plant for cooking: {{$inspection->biogas_plant_cooking??''}}</p>
                                <p>Quality of digested slurry at outlet/slurry tank: {{$inspection->quality_slurry_tank??''}}</p>
                                <p>Did the installer provide the double burner stove: {{$inspection->service_cards??''}}</p>
                                <p>Whether user service cards given by the installer: {{$inspection->service_cards??''}}</p>
                                @php
                                if(isset($inspection->reinspected_installed_plant_image) && $inspection->reinspected_installed_plant_image !=''){
                                    $installed_plant_image= $inspection->reinspected_installed_plant_image??'';
                                    $inspectorVarification=url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/inspector/Reverification/').'/'.$installed_plant_image;
                                }else{
                                    $installed_plant_image= $inspection->installed_plant_image??'';
                                    $inspectorVarification=url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/inspector/varification/').'/'.$installed_plant_image;
                                }
                                $completion_certificate=$inspection->completion_certificate??'';
                                $completionCertificate=url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/inspector/completion_certificate/').'/'.$completion_certificate;
                               
                                @endphp
                                <p>Geo tagged with inspector and biogas user in front of biogas plant
                                    <a href="{{$inspectorVarification}}" target="_blank" class="btn btn-primary">View</a>
                                </p>
                                @endif
                                 @if($consumer['inspector_status']=='10')
                                 <p>Completion Certificate <a href="{{$completionCertificate}}" target="_blank" class="btn btn-primary">View</a></p>
                                 @endif
                            </td>
                        </tr>
                       
                        @if($consumer->is_verified)
                         <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">SNA Verification:
                                </th>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Verification Status:</strong>
                                    @php 
                                    if($consumer->is_verified==1)
                                    {
                                        $verify='To be Verified';
                                    }
                                    elseif($consumer->is_verified==2)
                                    {
                                        $verify='Verified';
                                    }
                                    elseif($consumer->is_verified==3)
                                    {
                                        $verify='Rejected';
                                    }elseif($consumer->is_verified==4)
                                    {
                                        $verify='Returned to Inspector';
                                    }
                                    else{
                                       $verify='Pending';  
                                    }
                                    @endphp
                                 {{$verify}}</p> @if($consumer->is_verified==2) 
                                    {{-- <a class="btn btn-primary" href="{{url('storage/documents/systems/smallBiogas/'.$consumer->id.'/SNA/Verification').'/'.$consumer->verification_doc}}" target="_blank">View</a> --}}
                                    @endif
                            </td>
                        </tr>
                        @endif
                        @if($consumer->is_subsidy)
                         <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Subsidy Status:
                                </th>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Subsidy Status:</strong>
                                    @php 
                                    if($consumer->is_subsidy==0)
                                    {
                                        $subsidy='Subsidy to be disbursed';
                                    }
                                    elseif($consumer->is_subsidy==1)
                                    {
                                        $subsidy='Subsidy Disbursed';
                                    }
                                    @endphp
                                 {{$subsidy}}</p>
                            </td>
                        </tr>
                        @endif
                        <tr>
                              @if(Auth::getDefaultDriver()=='state-implementing-agency' && ($consumer->sna_id==Auth::user()->id || $consumer->sna_id==''))
                              @if($consumer->status<6 && $consumer->status!='2' && $consumer->beneficiary_id!=0)
                              
                            <tr>
                                <td><strong>Installer Assign</strong> <span class="error">*</span></td>
                                <th colspan="2">
                                   <select class='form-control custom-select' name="installer_id" required id="installer_id">
                                       <option value="">Assign Installer</option>
                                       @foreach($installers as $installer)
                                        <option value="{{$installer->id}}">{{$installer->name . ' (' . $installer->email .' - '.$installer->installer_id. ')'}}</option>
                                       @endforeach
                                   </select>
                                </th>
                            </tr>  
                            <tr>
                                <td></td>
                                <th colspan="3">
                                    <input type="submit"  class="btn btn-success" name="submit" id="submit" value="Assign Installer">
                                </th>
                            </tr>
                              @endif
                            @endif

                        </table>
                              </form>
                        <!-- Inspector Part  -->
                         @if($consumer->status==6 && $consumer->inspector_status!='10' && $consumer->inspector_status!='11')
                         <form action="{{url('state-implementing-agency/assignInspectorSmallBiogas')}}" method="post">
                    @csrf
                    <input type="hidden" name="small_plant_id" value="{{$consumer->id}}">
                    <table class="table">
                            <tr class="inspctr_asigns">
                                <td colspan="4"><label class="pb-2" ><strong>Inspector Assign</strong> <span class="error">*</span></label>
<select class='form-control' name="inspector_id" required id="inspector_id">
                                       <option value="">Assign Inspector</option>
                                       @foreach($inspectors as $inspector)
                                        <option value="{{$inspector->id}}">{{$inspector->name . ' (' . $inspector->email . ' - '.$inspector->inspector_id. ')'}}</option>
                                       @endforeach
                                   </select>
                                   <input type="submit" class="btn btn-success mt-3 mb-4" name="submit" id="submit" value="Assign Inspector">
                                </td>
                                
                            </tr>
                            <tr>
                                <td></td>
                                <th colspan="4" class="">
                                    
                                </th>
                            </tr>
                           
                        </table>
                    </form>
                    @endif
                     <!-- Verified Part  -->
                         @if($consumer->status==6 && $consumer->inspector_status=='10' && $consumer->is_verified!='2'&& $consumer->is_verified!='3'&& $consumer->is_verified!='4')
                         <form action="{{url('state-implementing-agency/verifyBySna')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="small_plant_id" value="{{$consumer->id}}">
                    <table class="table">
                            <tr class="inspctr_asigns">
                                <td colspan="4"><label class="pb-2" ><strong>Verification Outcome</strong> <span class="error">*</span></label>
<select class='form-control' name="is_verified" required id="is_verified">
                                        {{-- <option value="0" @if($consumer->is_verified=='0') selected @endif>Pending</option> --}}
                                        {{-- <option value="1" @if($consumer->is_verified=='1') selected @endif>To be Verified</option> --}}
                                        <option value="2"  @if($consumer->is_verified=='2') selected @endif>Verified</option>
                                        @if($consumer->sna_return_count == 0)
                                        <option value="4"  @if($consumer->is_verified=='4') selected @endif>Return to inspector</option>
                                        @endif
                                        <option value="3"  @if($consumer->is_verified=='3') selected @endif>Rejected</option>
                                   </select>
                                   <div id="vYDoc"></div>
                                   <div id="vDropdown"></div>
                                   <input type="submit" class="btn btn-success mt-3 mb-4" name="submit" id="submit" value="Submit">
                                </td>
                                
                            </tr>
                            <tr>
                                <td></td>
                                <th colspan="4" class="">
                                    
                                </th>
                            </tr>
                           
                        </table>
                    </form>
                      @endif
<!-- Subsidy Part  -->
                         @if($consumer->status==6 && $consumer->inspector_status=='10' && $consumer->is_verified=='2' && $consumer->is_subsidy!='1')
                         <form action="{{url('state-implementing-agency/subsidyBySna')}}" method="post">
                    @csrf
                    <input type="hidden" name="small_plant_id" value="{{$consumer->id}}">
                    <table class="table">
                            <tr class="inspctr_asigns">
                                <td colspan="4"><label class="pb-2" ><strong>Subsidy Status</strong> <span class="error">*</span></label>
<select class='form-control' name="is_subsidy" required id="is_subsidy">
                                        <option value="0" @if($consumer->is_subsidy=='0') selected @endif>Subsidy to be disbursed</option>
                                        <option value="1" @if($consumer->is_subsidy=='1') selected @endif>Subsidy Disbursed</option>
                                   </select>
                                   <input type="submit" class="btn btn-success mt-3 mb-4" name="submit" id="submit" value="Subsidy">
                                </td>
                                
                            </tr>
                            <tr>
                                <td></td>
                                <th colspan="4" class="">
                                    
                                </th>
                            </tr>
                           
                        </table>
                    </form>
                      @endif




                    </table>
                    @if(count($complains)>0)
                    <p style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;"><strong>Complain List</strong></p>
                    
                    <div class="table-responsive">
                     <table class="table table-bordered table-striped">
                            <thead>
                        <tr style="background: #f1feff;">
                            <th>Application No.</th>
                            <th>Complaint Raised On</th>
                            <th>Working Status</th>
                            <th>Complain Reason</th>
                            <th>Complain Type</th>
                            <th>Visit Time</th>
                            <th>Contact Number</th>
                            <th>Complain Status</th>
                            <th>Complaint Resolved Date</th>
                           <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($complains as $complain)
                        @php
                        if($complain->complain_status=='1')
                        {
                         $complain_resolved_date=date('d M Y h:i A',strtotime($complain->complain_resolved_date));
                        }else{
                          $complain_resolved_date='';  
                        }
                        @endphp
                        <tr>
                            <td>{{$complain->application_no}}</td>
                            <td>{{date('d M Y',strtotime($complain->complain_date))}}</td>
                            <td>{{$workingStatus[$complain->working_status]}}</td>
                            <td>{{$complainReasons[$complain->complain_reasons]}}</td>
                            <td>{{$complainType[$complain->complain_type]}}</td>
                            <td>{{date('d M Y h:i A',strtotime($complain->site_visit_date_time))}}</td>
                             <td>{{$complain->contact_number}}</td>
                             <td>@if($complain->complain_status=='1') Closed @else Open @endif</td>
                             <td>{{$complain_resolved_date}}</td>
                              <td><a class="" data-bs-toggle="modal" data-bs-target="#myModal" onclick="popup({{$complain->id}})"><i class="fa-solid fa-eye" style="color:#085170"></i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                        </table>
                    </div>
                       @endif
                        <table>
                             <tr>
                                <td></td>
                                <th colspan="3">
                                    <a href="{{URL::to(Auth::getDefaultDriver().'/small-biogas-list/')}}"<button type="button" class="btn btn-primary">Back</button></a>
                                </th>
                            </tr>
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
        <h4 class="modal-title">Details</h4>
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
@section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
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

<script type="text/javascript">
function installerDistrict(district_id){
$.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/ajaxInstallerListDistrictWise")}}',
        type: "post",
        data: {district_id:district_id},
        datatype:'json',
        success: function( response ) {
            if(response)
            {
               let dataArray=response.data;
               let html = "<option value=''>Select</option>";
    $.each(dataArray, (index, node) => {
        html += '<option value="' + node.id + '">' + node.name +' (' + node.email + ')'+ "</option>";
    });
    $("#installer_id").html(html);
              
          
         }
     }
 })
}
$(document).ready(function(){   
  $("#is_verified").change(function(){
    var is_verified = $(this).val();

    if (is_verified == '3' || is_verified == '4') { 
        var actionText = (is_verified == '3') ? "reject" : "return to inspector";
        var docReason = (is_verified == '3') ? "document" : "reason";

        if (confirm("Are you sure you want to " + actionText + "? Once confirmed, a " + docReason + " will be required.")) {
            showRejectionOptions(is_verified);
        } else {
            $("#is_verified").val(""); // Reset selection if canceled
            $("#vDropdown").empty();
            $("#vYDoc").empty();
        }
    } else {
        $("#vDropdown").empty();  
        $("#vYDoc").empty();  
    }
  });

  function showRejectionOptions(is_verified) {
    var htmlContent = "";
    // if (is_verified == '3') { 
    // Common document upload input for both cases
    htmlContent += '<br><input type="file" id="VDoc" required class="form-control" name="verification_doc">';
    // }
    if (is_verified == '4') { 
        // If Rejected, show checkboxes with reasons
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" name="rejection_reason" value="Not valid"> Not valid</label>';
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" name="rejection_reason" value="Picture not clear"> Picture not clear</label>';
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" name="rejection_reason" value="Incorrect details"> Incorrect details</label>';
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" id="otherReason" value="Other"> Other</label>';
        htmlContent += '<br><input type="text" id="otherText" name="other_reason_text" class="form-control mt-2" placeholder="Enter reason" style="display:none;">';
    }  

    $("#vDropdown").html(htmlContent);
  }

  // Ensure only one checkbox is selected at a time
  $(document).on("change", ".reason-checkbox", function() {
    $(".reason-checkbox").not(this).prop("checked", false);

    if ($("#otherReason").is(":checked")) {
        $("#otherText").show().attr("required", true);
    } else {
        $("#otherText").hide().removeAttr("required");
    }
  });

});

</script>
@endpush
