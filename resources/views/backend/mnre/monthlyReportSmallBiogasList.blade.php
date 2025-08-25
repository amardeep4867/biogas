@extends('layouts.masters.backend')
@section('content')
@section('button')

@endsection
@php 
$months=Config::get('constants.months');
@endphp
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>


<h3>Monthly Progress Report of Setting up small Biogas Plants ( for 1 to 25 M3)</h3>

@section('title', 'Manage Target List')
 @include('layouts.partials.backend._flash')
<div class="col-md-12 main_table_form mt-3">
<div class="box box-primary ">
    <div class="box-body">
        <div class="row px-2">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Serial No.</th>
                            <th>SNA</th>
                            <th>Month & Year</th>
                            <th>Submitted On</th>
                             <th>Last Modify</th>
                            <th>Present Status</th>
                             <th>Action</th>
                        </tr>
                        @foreach($data as $key=>$value)
                        @php
                        $dataedit="";
                        if($value->final_submission==0)
                        {
                         $url = $app->make('url')->to('/').'/state-implementing-agency/monthly-report-small-biogas-plant-list/'.base64_encode($value ->id).'/edit';
                         $dataedit='<a href='.$url.'>Edit</a> |';
                     }
                     $urlview = $app->make('url')->to('/').'/state-implementing-agency/monthly-report-small-biogas-plant-list/'.base64_encode($value ->id).'/view';
                      if($value->mnre_status==1)
                      {
                        $status='Approved';
                        $color="green";
                      }elseif($value->mnre_status==2)
                      {
                        $status='Partial Approved';
                        $color="blue";
                      }elseif($value->mnre_status==3)
                      {
                        $status='Rejected';
                        $color="red";
                      }
                      elseif($value->mnre_status==4)
                      {
                        $status='Re Submited';
                        $color="red";
                      }else{
                         $color="";
                         $status='Pending';
                      }

                         $dataview='<a href='.$urlview.'>View</a>';
                        @endphp
                         <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$value->name}}</td>
                            <td>{{$months[$value->month]}}, {{$value->year}}</td>
                            <td>{{date('d-m-Y h:ia',strtotime($value->submitted_on))}}</td>
                            <td>{{date('d-m-Y H:i',strtotime($value->updated_date))}}</td>
                            <td><span style="color:{{$color}}">{{$status}}</span></td>
                               <th><a href="{{URL::to('/'.Auth::getDefaultDriver().'/monthly-report-small-biogas-plant-list/'.base64_encode($value->id).'/view')}}" class="">View</a></th>
                             </tr>
                       @endforeach
                    </thead>
                    <tbody>
                        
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

<script>
 
</script>

@endsection
