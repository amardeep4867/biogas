@extends('layouts.masters.backend')
@section('content')

@section('title', 'Beneficiaries')
<div class="text-start pb-2"><h4>Beneficiary List</h4></div>
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
          @if (Auth::getDefaultDriver() === 'mnre')
        <form action="{{url(Auth::getDefaultDriver().'/beneficiary-list')}}" method="post">@csrf
            <div class="row pb-3">
                <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                <div class="col-md-2 filter_states">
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
              
            </div>
        </form>
   @endif
        <div class="row px-2">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>ID</th>
                            <th>Beneficiary Name</th>
                            <th>State</th>
                            <th>District</th>
                            <th>Contact No.</th>
                            <th>Email</th>
                            <th>Registered Date</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($beneficiaries as $beneficiary)
                        <tr>
                            <td>{{$beneficiary->id}}</td>
                            <td>{{$beneficiary->name}}</td>
                            <td>{{$beneficiary->state}}</td>
                            <td>{{$beneficiary->district}}</td>
                            <td>{{$beneficiary->contact_number}}</td>
                            <td>{{$beneficiary->email}}</td>
                            <td>{{date('d M Y',strtotime($beneficiary->created_date))}}</td>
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
    $(document).ready(function () {
        $('.select2').select2({
            placeholder: 'Associate inspectors'
        });
    });
</script>
@endpush
