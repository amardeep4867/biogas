@extends('layouts.masters.backend')
@section('content')
@section('title', 'Small Biogas Application')
@php
 $segments = request()->segments();
 $query_str= (!empty($segments[1]))? $segments[1] : '';     
@endphp
<div class="">
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                @if($query_str=='view-small-biogas-list')
                <form action="{{url(Auth::getDefaultDriver().'/view-small-biogas-list')}}" method="post">
                     @elseif($query_str=='view-small-biogas-old-list')
                     <form action="{{url(Auth::getDefaultDriver().'/view-small-biogas-old-list')}}" method="post">
                        @endif
                    @csrf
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
                        @endif
                        
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                        </div>
                    </div>
                </form>
                <div class="row px-2" >
                <div class="col-md-12 inner_table_form">
                    <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Consumer name</th>
                                <th>State</th>
                                <th>Submit Date</th>
                                <th>SNA Action</th>
                                <th>Application Status</th>
                                <th>Installer Assign</th>
                                <th>Inspector Assign</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             @foreach ($smallBiogasData as $biogasData)
                            @php
                            $date = strtotime($biogasData->installer_assigned_date);
                            if( $date>'0'){
                           $installer_assign_date =  ' ('.$date.')';
                           }
                            else{
                            $installer_assign_date ='';
                            }
                            $color="";
                            $status='';
                           if($biogasData->status==0)
                           {
                            $color="#000000";
                            $status='No Action';
                           }elseif($biogasData->status==1)
                           {
                            $color="green";
                            $status='Installer Assigned';
                           }
                           elseif($biogasData->status==2)
                           {
                             $color="#808080";
                            
                            $status='Cancelled';
                           }
                           elseif($biogasData->status==3)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($biogasData->status==4)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($biogasData->status==5)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($biogasData->status==6)
                           {
                            $color="red";
                            $status='Assign Inspector';
                           }
                           elseif($biogasData->status==7)
                           {
                            $color="orange";
                            $status='Returned to Installer';
                           }
                           if($biogasData->inspector_status==7)
                           {
                            $color="green";
                            $status='Inspector Assigned';
                           }
                           elseif($biogasData->inspector_status==8)
                           {
                            $color="#808080";
                            $status='Cancelled';
                           }
                           elseif($biogasData->inspector_status==9)
                           {
                            $color="green";
                            $status='Inspector Assigned';
                           }
                           elseif($biogasData->inspector_status==10)
                           {
                            $color="green";
                            $status='Installed and Verified';
                           }
                           elseif($biogasData->inspector_status==11)
                           {
                            $color="orange";
                            $status='Returned from SNA';
                           }
                           elseif($biogasData->inspector_status==12)
                           {
                            $color="#808080";
                            $status='Rejected by Inspector';
                           }
                            @endphp
                                <tr id="row_{{$biogasData->id}}">
                                <td>{{$biogasData->consumer_id}}</td>
                                <td>{{$biogasData->name}}</td>
                                <td>{{$biogasData->state_name}}</td>
                                <td>{{date('d-m-Y',strtotime($biogasData->created_at))}}</td>
                                <td> {{App\Models\Consumer::getSNAName($biogasData->sna_id)}}</td>
                                <td style="color:{{$color}}"><strong>{{$status}}</strong></td>
                                <td>@if(App\Traits\General::installerName($biogasData->installer_id)){{App\Traits\General::installerName($biogasData->installer_id). ' ( ' .App\Traits\General::installerId($biogasData->installer_id).' )'}}@endif</td>
                                <td>@if(App\Traits\General::inspectorName($biogasData->inspector_id)){{App\Traits\General::installerName($biogasData->inspector_id). ' ( ' .App\Traits\General::inspectorId($biogasData->inspector_id).' )'}}@endif</td> 
                                 <td>
                                    <a href="{{URL::to(Auth::getDefaultDriver().'/small-biogas/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a> 
                                        <a href="{{URL::to(Auth::getDefaultDriver().'/track-application-small/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-circle-check" style="color:#085170"></i></a>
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
@endsection

