@extends('layouts.masters.backend')
@section('content')
@section('button')
@endsection
   <div class="text-start pb-2"><h4>Pending Dates</h4></div>
@section('title', 'DBT')
<div class="col-md-12 main_table_form mt-3">
      @include('layouts.partials.backend._flash')

<div class="box box-primary ">
    <div class="box-body">
        
        <div class="row px-2">
            <div class="col-md-12 inner_table_form table-responsive">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <tbody>
                        @if(count($pending_dates))
                        @foreach ($pending_dates as $pending_date)
                        <tr>
                             <td>{{date('d-m-Y',strtotime($pending_date))}}</td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                             <td>No data yet</td>
                        </tr>
                        @endif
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
