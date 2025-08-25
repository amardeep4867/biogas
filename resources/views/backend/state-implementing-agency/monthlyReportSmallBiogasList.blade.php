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
<a href="{{URL::to(Auth::getDefaultDriver().'/monthly-report-small-biogas-plant')}}" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span> Monthly Progress Report
</a>
@section('title', 'Manage Target List')
<div class="col-md-12 main_table_form mt-3">
<div class="box box-primary ">
    <div class="box-body">
        <div class="row px-2">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Serial No.</th>
                            <th>Month & Year</th>
                            <th>Report Status</th>
                            <th>MNRE Status</th>
                             <th>Action</th>
                        </tr>
                        @foreach($data as $key=>$value)
                        @php
                        $dataedit="";
                        if($value->final_submission==0 || $value->mnre_status==2)
                        {
                         $url = $app->make('url')->to('/').'/state-implementing-agency/monthly-report-small-biogas-plant-list/'.base64_encode($value ->id).'/edit';
                         $dataedit='<a href='.$url.'>Edit</a> |';
                     }
                     $urlview = $app->make('url')->to('/').'/state-implementing-agency/monthly-report-small-biogas-plant-list/'.base64_encode($value ->id).'/view';
                         $dataview='<a href='.$urlview.'>View</a>';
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
                      }elseif($value->mnre_status==4)
                      {
                        $status='Re Submitted';
                        $color="red";
                      }else{
                         $color="";
                         $status='Under Review';
                      }
                        @endphp
                         <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$months[$value->month]}}, {{$value->year}}</td>
                            @if($value->final_submission==0)
                            <td>Draft</td>
                           @else
                           <td>Submitted</td>
                           @endif
                           <td><span style="color:{{$color}}">{{$status}}</span></td>
                               <th><?php echo $dataedit.' '.$dataview; ?> </th>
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
