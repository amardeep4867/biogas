@extends('layouts.masters.backend')
@section('content')
@section('button')
    
@endsection
<div class="text-start pb-2"><h4>SIA List</h4></div>

@section('title', 'State Implementing Agencies')
<div class="col-md-12 main_table_form mt-3">
<div class="box box-primary">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/state-implementing-agency-list')}}" method="post">@csrf
            <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                  <div class="col-md-3 filter_states">
                    <label>State</label>
                    <select class="form-control" name="filter[state]">
                        <option selected value="All">All</option>
                        @foreach($states as $state)
                        <option value="{{$state['code']}}" @if($state['code'] == @$filters['state']) selected @endif>{{$state['name']}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25" type="submit">Filter</button>
                </div>
            </div>
        </div>
        </form>
            <div class="row px-2">
                <div class="col-md-12 inner_table_form table-responsive">
                    <a href="{{URL::to('/mnre/create-state-implementing-agency')}}" class="btn btn-info pull-right">
        <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD STATE IMPLEMENTING AGENCY
    </a>
                    <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr style="background: #ffffff;">
                                <th>Agency ID</th>
                                <th>Agency Name</th>
                                <th>State</th>
                                <th>Contact Person</th>
                                <th>Contact No.</th>
                                 <th>Username</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stateImplementingAgencyUsers as $user)
                            @php
                            $state=App\Models\StateImplementingAgencyUser::getAllStatesSIA($user->id);
                           
                            @endphp
                            <tr id="row_{{$user->id}}">
                                <td>{{$user->state_implementing_agency_id}}</td>
                                <td>{{$user->name}}</td>
                                <td>{{$state[0]->state_name}}</td>
                                <td>{{$user->contact_person}}</td>
                                <td>{{$user->phone}}</td>
                                <td>{{$user->username}}</td>
                                <td>{{$user->email}}</td>
                                <td><a class="label label-primary" href="javascript:void(0)" data-text="remove this installer from blacklist" onclick="changeStatus({{$user->id}}, {{$user->status}})">
                                        @if($user->status === '1') <span style="color:green">
                                       Active
                                        </span>
                                        @else <span style="color:red">
                                           Deacitve</a>
                                        </span> @endif
                                         </a>  </td>
                                <td>
                                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/state-implementing-agency-detail/'.base64_encode($user->id))}}" class="" ><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                    <a href="{{URL::to('/'.Auth::getDefaultDriver().'/state-implementing-agency/'.base64_encode($user->id).'/edit')}}" class="" ><i class="fa-solid fa-pen" style="color:#085170"></i></a>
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
@include('layouts.partials.backend._scripts')
@endsection
@push('backend-js')
    <script type="text/javascript">
        function changeStatus(id,status) {
         if(status==0)
         {
            var mess="Are you sure, you want to active SNA?";
         }else{
             var mess="Are you sure, you want to de-active SNA?";
         }
    if (confirm(mess)) {
       $.ajax({
                        url: '{{URL::to("/".Auth::getDefaultDriver()."/sna/change-status")}}',
                                type: "POST",
                                data: {id:id, status:status},
                                datatpe:'html',
                                success: function(response) {
                                $("#row_" + id).find("td:eq(7) ").html(response);
                                }
                        });
    }
    return false;
}
    </script>
@endpush

