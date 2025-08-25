@extends('layouts.masters.backend')
@section('content')

<style type="text/css">
    .fa-solid, .fas {
    margin-right: 5px;
    margin-left: 5px;
}
</style>
<div class="text-start pb-2"><h4>Notification List</h4></div>
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                <form action="{{url(Auth::getDefaultDriver().'/small-biogas-list')}}" method="post">@csrf
                    @php
                        if(isset($notification)){
                    @endphp
                     <div style="padding: 10px;">
           
                </form> 
                
                <div class="row px-2" >
                <div class="col-md-12 inner_table_form table-responsive">
                    <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr style="background: #ffffff;">
                                <th>ID</th>
                                <th>Notification message</th>
                                <th>Send From</th>
                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($notification as $key => $notify)
                                @php

                                    if($notify['from_user_type'] == 0){
                                        $usertype = 'Guests';
                                    }
                                    elseif($notify['from_user_type'] == 1){
                                        $usertype = 'MNRE';
                                    }
                                    elseif($notify['from_user_type'] == 2){
                                        $usertype = 'State Implementing Agency Users';
                                    }
                                    elseif($notify['from_user_type'] == 3){
                                        $usertype = 'Localbody';
                                    }
                                    elseif($notify['from_user_type'] == 4){
                                        $usertype = 'Installer';
                                    }
                                    elseif($notify['from_user_type'] == 5){
                                        $usertype = 'Inspector';
                                    }
                                    elseif($notify['from_user_type'] == 6){
                                        $usertype = 'Beneficiary';
                                    }
                                @endphp
                               <tr id="">
                                <td>{{$key+1}}</td>
                                <td>{{$notify['notification_message']}}</td>
                                <td>{{$usertype}}</td>
                                
                            </tr>
                            @endforeach
                        </tbody>
                        @php
                        App\Models\Notification::notificationRead();
                        @endphp
                    </table>
                </div>
                </div>
                @php
                    }elseif(isset($notificationId)){
                @endphp

                <div class="row px-2" >
                <div class="col-md-12 inner_table_form table-responsive">
                    <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr style="background: #ffffff;">
                                <th>Notification message</th>
                                <th>Send From</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                                @php

                                    if($notificationId->from_user_type == 0){
                                        $usertype = 'Guests';
                                    }
                                    elseif($notificationId->from_user_type == 1){
                                        $usertype = 'MNRE';
                                    }
                                    elseif($notificationId->from_user_type == 2){
                                        $usertype = 'State Implementing Agency Users';
                                    }
                                    elseif($notificationId->from_user_type == 3){
                                        $usertype = 'Localbody';
                                    }
                                    elseif($notificationId->from_user_type == 4){
                                        $usertype = 'Installer';
                                    }
                                    elseif($notificationId->from_user_type == 5){
                                        $usertype = 'Inspector';
                                    }
                                    elseif($notificationId->from_user_type == 6){
                                        $usertype = 'Beneficiary';
                                    }
                                @endphp
                               <tr>
                                
                                <td>{{$notificationId->notification_message}}</td>
                                <td>{{$usertype}}</td>
                                
                            </tr>
                            
                        </tbody>
                        @php
                        App\Models\Notification::singleNotificationRead($id);
                        @endphp
                    </table>
                </div>
                </div>
                @php
                }
                @endphp
            </div>
        </div>
    </div>

@endsection
{{-- @push('backend-js') --}}
<script>              
</script>
{{-- @endpush --}}

