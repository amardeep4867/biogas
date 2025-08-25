@extends('layouts.masters.backend')
@section('content')
@section('button')
   
@endsection
@section('title', 'Installers')
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/installer-list')}}" method="post">@csrf
            <div class="row pb-3">
                 <div class="col-md-2 filter_states">
                    <label>Name</label>
                    <input type="text" name="filter[name]" @if(@$filters['name'] && @$filters['name']!='')  value="{{$filters['name']}}" @endif  placeholder="name" class="form-control">
                </div>
                <div class="col-md-2 filter_states">
                    <label>Installer Id</label>
                    <input type="text" name="filter[installer_id]" placeholder="Installer Id" @if(@$filters['installer_id'] && @$filters['installer_id']!='')  value="{{$filters['installer_id']}}" @endif  class="form-control">
                </div>
                 <div class="col-md-2 filter_states">
                    <label>Mobile No</label>
                    <input type="text" name="filter[phone]" placeholder="Mobile No" @if(@$filters['phone'] && @$filters['phone']!='')  value="{{$filters['phone']}}" @endif class="form-control">
                </div>
              
                <div class="col-md-2 filter_states">
                    <label>Status</label>
                    <select class="form-control select2" name="filter[status]">
                        <option selected value="ALL">All</option>
                        <option value="1" @if(@$filters['status'] === '1') selected @endif>Acitve</option>
                        <option value="0" @if(@$filters['status'] === 'o') selected @endif>Deactive</option>
                    </select>
                </div>
                
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25" type="submit">Filter</button>
                </div>
            </div>
        </form>
        @if (Auth::getDefaultDriver() === 'mnre' || Auth::getDefaultDriver() ==='state-implementing-agency')
        <a href="{{URL::to(Auth::getDefaultDriver().'/create-installer')}}" class="btn btn-info pull-right">
            <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD INSTALLER
        </a>
    @endif
        <div class="row px-2 pt-3">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>Installer ID</th>
                            <th>Installer Name</th>
                            <th>State</th>
                            <th>Contact No.</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($installers as $installer)
                        @php
                            $state=App\Models\Installer::getInstallerStateName($installer->id);
                        @endphp
                            <tr id="row_{{$installer->id}}">
                                <td>{{$installer->installer_id}}</td>
                                <td>{{$installer->name}}</td>
                                <td>{{$state}}</td>
                                <td>{{$installer->phone}}</td>
                                <td>{{$installer->email}}</td>
                                <td>
                                     <a class="label label-primary" href="javascript:void(0)" data-text="remove this installer from blacklist" onclick="changeStatus({{$installer->id}}, {{$installer->blacklist}},4)">
                                        @if($installer->blacklist === 1) <span style="color:green">
                                       Active
                                        </span>
                                        @else <span style="color:red">
                                           Deacitve</a>
                                        </span> @endif
                                         </a>  
                                </td>
                               
                                <td>
                                    <a class="" href="{{URL::to('/'.Auth::getDefaultDriver().'/installer-detail/'.base64_encode($installer->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                    @if (Auth::getDefaultDriver() === 'mnre' || Auth::getDefaultDriver() === 'state-implementing-agency')
                                        <a class="" href="{{URL::to('/'.Auth::getDefaultDriver().'/installer/'.base64_encode($installer->id).'/edit')}}"><i class="fa-solid fa-pen" style="color:#085170"></i></a>
                                    @endif
                                   
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div>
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

