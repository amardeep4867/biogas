@extends('layouts.masters.backend')
@section('content')
@section('title', ' Proposal for Small Biogas Plants (1 M^3 to 25 M^3)')
@php
                            
                            $color="";
                            $status="";
                            $status_data1="";
                            $status_data2="";
                            $status_data3="";
                            $status_data4="";
                            $status_data5="";
                            $status_data6="";
                            $status_data7="";
                           if($consumer['status']==0)
                           {
                            $color="#000000";
                            $status='No Action';
                           }elseif($consumer['status']==1)
                           {
                            $color="green";
                            $status='Installer Assign';
                           }
                           elseif($consumer['status']==2)
                           {
                             $color="#808080";
                            
                            $status='Cancelled';
                            $status_data1='Cancel Reason:' .$consumer['installer_cancel_reason'];
                             $status_data2='Cancel Remarks:'.$consumer['installer_cancel_remarks'];                       
                              }
                           elseif($consumer['status']==3)
                           {
                            $color="green";
                            $status='Verification Completed';
                           }
                           elseif($consumer['status']==4)
                           {
                            $color="green";
                            $status='Installation Before Site`s Picture Uploaded';
                            $status_data1='Biogas Plant Type:' .$consumer['biogas_plant_type'];
                            $status_data2='Installer Upload Photo Before:' .$consumer['installer_upload_photo_before'];                           
                           }
                           elseif($consumer['status']==5)
                           {
                            $color="green";
                            $status='Installation After Site`s Picture Uploaded';
                            $status_data1='Biogas Plant Type:' .$consumer['biogas_plant_type'];
                            $status_data2='Installer Upload Photo Before:' .$consumer['installer_upload_photo_before'];  
                            $status_data3='Installer Upload Photo After:' .$consumer['installer_upload_photo_after'];  
                           }
                           elseif($consumer['status']==6)
                           {
                            $color="green";
                            $status='Installation Completed';
                            $status_data1='Biogas Plant Type:' .$consumer['biogas_plant_type'];
                            $status_data2='Installer Upload Photo Before:' .$consumer['installer_upload_photo_before'];  
                            $status_data3='Installer Upload Photo After:' .$consumer['installer_upload_photo_after']; 
                            if($SmallBiogasPlantInformation)
                            { 
                            $status_data4='Suitable Plant:' .$SmallBiogasPlantInformation->suitable_plant;
                            $status_data5='Suitable Plant Size:' .$SmallBiogasPlantInformation->suitable_plant_size;  
                            $status_data6='User Service Cards:' .$SmallBiogasPlantInformation->user_service_cards;   
                            $status_data7='Contact Details:' .$SmallBiogasPlantInformation->contact_details;  
                                }
                           }
                            @endphp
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
               
                    <div class="table-responsive" style="padding: 15px;
                         background: #ffffff;
                         border: 1px solid #dedede;
                         border-radius: 8px;
                         box-shadow: 0 0 15px #00000033;">
                        <table class="table table-bordered">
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
                                <th>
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
                            <tr colspan="4">
                                <th colspan="4">Address Details
                                    <hr>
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
                                <th>{{$consumer['house_no'] ?? ''}} </th>
                            </tr>
                            <tr>
                                <th colspan="4">Other Details
                                    <hr>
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
                                <th>@if($consumer->cattle_available ==1) <span>Yes</span>@endif <br>
                                    @if($consumer->cattle_available == '1')
                                    <span>Big Buffaloe: {{$consumer['number_of_cattles']['BuffaloesBig'] ?? ''}} <br>
                                        Small Buffaloe: {{$consumer['number_of_cattles']['BuffaloesSmall'] ?? ''}}<br>
                                        Big Cow: {{$consumer['number_of_cattles']['CowsBig'] ?? ''}}<br>
                                        Small Cow: {{$consumer['number_of_cattles']['CowsSmall'] ?? ''}}</span>
                                    @endif
                                </th>
                            </tr>
                            <tr>
                                <td colspan="4">Status: <strong style="color:{{$color}}">{{$status}}</strong></td>
                            </tr>
                           <tr>
                            <td colspan="4">
                                <p>{{$status_data1}}</p>
                                <p>{{$status_data2}}</p>
                                <p>{{$status_data3}}</p>
                                <p>{{$status_data4}}</p>
                                <p>{{$status_data5}}</p>
                                <p>{{$status_data6}}</p>
                                <p>{{$status_data7}}</p>
                            </td>
                        </tr>
                        @if($consumer->installer_id)
                        <tr>
                                <td colspan="4">Installer Detail:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Installer Name:</strong> {{$installerdetail->name}}</p>
                                <p><strong>Installer Email:</strong> {{$installerdetail->email}}</p>
                                <p><strong>Installer Contact No.:</strong> {{$installerdetail->phone}}</p>
                            </td>
                        </tr>
                        @endif
                         @if($consumer->inspector_id)
                        <tr>
                                <td colspan="4">Inspector Detail:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Inspector Name:</strong> {{$inspectordetail->name}}</p>
                                <p><strong>Inspector Email:</strong> {{$inspectordetail->email}}</p>
                                <p><strong>Inspector Contact No.:</strong> {{$inspectordetail->phone}}</p>
                            </td>
                        </tr>
                        @endif
                           @if($consumer->is_verified)
                        <tr>
                                <td colspan="4">SNA Verification:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Verification Mode:</strong>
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
                                    }else{
                                       $verify='Pending';  
                                    }
                                    @endphp
                                 {{$verify}}</p>
                            </td>
                        </tr>
                        @endif
                         @if($consumer->is_subsidy)
                        <tr>
                                <td colspan="4">Subsidy Mode:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                 <p><strong>Subsidy Mode:</strong>
                                    @php 
                                    if($consumer->is_subsidy==0)
                                    {
                                        $subsidy='Subsidy Pending';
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

                        </table>
                        
                        <!-- Inspector Part  -->
                         
                    <table>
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
@endsection
@section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection
@push('backend-js')
@endpush
