@extends('layouts.masters.backend')
@section('content')
@section('button')
    @if (Auth::getDefaultDriver() === 'mnre')
        <a href="{{URL::to('mnre/create-inspector')}}" class="btn btn-info pull-right">
            <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD INSPECTOR
        </a>
    @endif
@endsection
@section('title', 'Inspectors')
 <div class="text-start pb-2"><h4>Inspector List</h4></div>
<div class="col-md-12 main_table_form">

<div class="box box-primary">
    <div class="box-body">
<!--        <form action="{{url(Auth::getDefaultDriver().'/inspector-list')}}" method="post">@csrf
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
                <div class="col-md-3 filter_states">
                    <label>Status</label>
                    <select class="form-control select2" name="filter[status]">
                        <option selected value="All">All</option>
                        <option value="PEND" @if(@$filters['status'] === 'PEND') selected @endif>Pending</option>
                        <option value="ASSO" @if(@$filters['status'] === 'ASSO') selected @endif>Associated</option>
                    </select>
                </div>
                
                <div class="col-md-3 pt-4">
                    <button class="btn btn-info pull-right mt-25">Filter</button>
                </div>
            </div>
        </form>-->
          @if (Auth::getDefaultDriver() ==='state-implementing-agency')
        <a href="{{URL::to(Auth::getDefaultDriver().'/create-inspector')}}" class="btn btn-info pull-right">
            <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD INSPECTOR
        </a>
    @endif
        <div class="row px-2 pt-3">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>Inspector ID</th>
                            <th>Inspector Name</th>
                            <th>State</th>
                            <th>Contact No.</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inspectors as $inspector)
                         @php
                            $state=App\Models\Inspector::getInspectorStateName($inspector->id);
                        @endphp
                        <tr id="row_{{$inspector->id}}">
                            <td>{{$inspector->inspector_id}}</td>
                            <td>{{$inspector->name}}</td>
                            <td>{{$state}}</td>
                            <td>{{$inspector->phone}}</td>
                            <td>{{$inspector->email}}</td>
                             <td>
                                     <a class="label label-primary" href="javascript:void(0)" data-text="remove this installer from blacklist" onclick="changeStatus({{$inspector->id}},{{$inspector->blacklist}},5)">
                                        @if($inspector->blacklist === 1) <span style="color:green">
                                       Active
                                        </span>
                                        @else <span style="color:red">
                                           Deacitve</a>
                                        </span> @endif
                                         </a>  
                                </td>
                             <td>
                                  <a class="" href="{{URL::to('/'.Auth::getDefaultDriver().'/inspector-detail/'.base64_encode($inspector->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                  <a class="" href="{{URL::to('/'.Auth::getDefaultDriver().'/inspector/'.base64_encode($inspector->id).'/edit')}}"><i class="fa-solid fa-pen" style="color:#085170"></i></a>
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
@endsection
@push('backend-js')
<script type="text/javascript">
     function changeStatus(id,status,type) {
         if(status==0)
         {
            var mess="Are you sure, you want to active?";
         }else{
             var mess="Are you sure, you want to de-active?";
         }

    if (confirm(mess)) {
       $.ajax({
                        url: '{{URL::to("/".Auth::getDefaultDriver()."/change-status")}}',
                                type: "POST",
                                data: {id:id, status:status,type:type},
                                datatpe:'html',
                                success: function(response) {
                                $("#row_" + id).find("td:eq(5) ").html(response);
                                }
                        });
    }
    return false;
}
</script>
@endpush
