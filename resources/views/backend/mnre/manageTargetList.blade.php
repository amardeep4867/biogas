@extends('layouts.masters.backend')
@section('content')
@section('button')

@endsection

<a href="{{URL::to(Auth::getDefaultDriver().'/create-manage-target')}}" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD Target List
</a>
<a href="{{URL::to(Auth::getDefaultDriver().'/manage-target/downloadPDF?download=pdf')}}" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-download fa-w-20"></i></span>   Download PDF
</a>
@section('title', 'Manage Target List')
<div class="col-md-12 main_table_form mt-3">
<div class="box box-primary ">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/manage-target-list')}}" method="post">@csrf
            <div class="row pb-3">
                <div class="col-md-3 filter_states">
                    <label>State</label>
                    <select class="form-control select2" name="filter[state]">
                        <option selected value="All">All</option>
                        @foreach($states as $state)
                        <option value="{{$state['code']}}" @if($state['code'] == @$filters['state']) selected @endif>{{$state['name']}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25">Filter</button>
                </div>

            </div>
        </form>
        <div class="row px-2">
            <div class="col-md-12 inner_table_form table-responsive">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>State</th>
                            <th>PIA</th>
                            <th>General</th>
                            <th>SC</th>
                            <th>ST</th>
                            <th>Total</th>
                            <th>BGP Sanitary Toilet</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($targets as $user)
                        <tr id="row_{{$user->id}}">
                            <td>{{$user->state_name}}</td>
                            <td>{{$user->state_pia}}</td>
                            <td>{{$user->general}}</td>
                            <td>{{$user->sc}}</td>
                            <td>{{$user->st}}</td>
                            <td>{{$user->general+$user->sc+$user->st}}</td>
                            <td>{{$user->bgp_sanitary_toilet}}</td>
                            <td>
                                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/manage-target-list/'.base64_encode($user->id).'/edit')}}" class=""><i class="fa-solid fa-pen" style="color:#085170"></i></a>
                                <a  onclick="deleteTarget({{$user->id}})" class="btn btn-primary-hallow btn-xs"><i class="fa-solid fa-trash-can" style="color:red"></i></a>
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
@include('layouts.partials.backend._modals')

@include('layouts.partials.backend._scripts')
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script>
 function deleteTarget(id){
    if (confirm("Do you want to delete")) {
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
      $.ajax({
         url: '{{URL::to("/".Auth::getDefaultDriver()."/deleteTarget")}}',
        type: "post",
        data: {id:id},
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
            $('#row_'+id).remove();
            }
        }
       });
} 

}

</script>

@endsection
