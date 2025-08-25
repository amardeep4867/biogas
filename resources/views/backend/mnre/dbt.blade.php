@extends('layouts.masters.backend')
@section('content')
@section('button')

@endsection
@php  
$editable = empty($editable) ? '' : $editable;
$months=Config::get('constants.financial_months');
 @endphp 
   <div class="text-start pb-2"><h4>DBT Monthly Data</h4></div>
   <a href="{{URL::to(Auth::getDefaultDriver().'/create-dbt')}}" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD Monthly Data
</a>

<a href="{{URL::to(Auth::getDefaultDriver().'/dbt-insert-data')}}" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD Nil Monthly Data
</a>

@section('title', 'DBT')
<div class="col-md-12 main_table_form mt-3">
      @include('layouts.partials.backend._flash')

<div class="box box-primary ">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/dbt')}}" method="post">@csrf
                     <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                      
                        <div class="col-md-3">
                            <label>Financial Year</label>
                             <select name="filter[financial_year]" id="financial_year" class="form-control">
                        <option value="">Select financial year</option>
                        
                        <option @if('2023-2024' == @$filters['financial_year']) selected @endif value="2023-2024" >2023-2024</option>
                        <option @if('2024-2025' == @$filters['financial_year']) selected @endif value="2024-2025" >2024-2025</option>
                        </select>
                            
                        </div>
                        <div class="col-md-3">
                            <label>Month</label>
                            <select name="filter[month]" id="month" class="form-control">
                            <option value="">Select Month</option>
                            @foreach($months as $key=>$month)
                            <option @if($key == @$filters['month']) selected @endif  value="{{$key}}">{{$month}}</option>
                            @endforeach
                            </select>
                          
                        </div>
                        <div class="col-md-3">
                            <label>State</label>
                            <select name="filter[state_code]" id="state_id" class="form-control" onchange="fetchCities(this, 'district_id')">
                            <option value="" >Select State</option>
                                    @foreach ($states as $state)
                                    <option value="{{$state->code}}" @if($state->code == @$filters['state_code']) selected @endif>{{$state->name}}</option>
                                    @endforeach
                                    </select>
                          
                        </div>
                        <div class="col-md-3">
                            <label>District</label>
                            <select class="form-control" id="district_id" name="filter[district_code]">
                          <option value="">Select</option>
@isset($districts)
 @foreach ($districts as $district)
<option value="{{$district->code}}" @if($district->code==@$filters['district_code']) selected @endif >{{$district->name}}</option>
 @endforeach
 @endisset
                        </select>
                        </div>
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                              <div class="col-md-3 pull-right pt-4">
                            <a href="javascript:void(0)" id="dbtDownload" class="btn btn-info pull-right mt-25">Excel Download</a>
                        </div>
                    </div>
                </div>
                </form>
        <div class="row px-2">
            <div class="col-md-12 inner_table_form table-responsive">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>State</th>
                            <th>District</th>
                            <th>Financial Year</th>
                           <!--  <th>Year</th> -->
                            <th>Month</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dbts as $dbt)
                        <tr id="row_{{$dbt->id}}">
                             <td>{{$dbt->state_name}}</td>
                             <td>{{$dbt->district_name}}</td>
                            <td>{{$dbt->financial_year}}</td>
                            <!--  <td>{{$dbt->year}}</td> -->
                            <td>{{$months[$dbt->month]}}</td>
                            <td>
                                @if($dbt->is_submitted)
                                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/dbt/'.base64_encode($dbt->id).'/view')}}" class=""><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                @else
                                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/dbt/'.base64_encode($dbt->id).'/edit')}}" class=""><i class="fa-solid fa-pen" style="color:#085170"></i></a>
                                @endif
                                <!-- <a  onclick="deleteTarget({{$dbt->id}})" class="btn btn-primary-hallow btn-xs"><i class="fa-solid fa-trash-can" style="color:red"></i></a> -->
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
<span id="exceldata" style="display:none;"></span>
</div>
@include('layouts.partials.backend._modals')

@include('layouts.partials.backend._scripts')
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script>
$(document).ready(function(){
  $("#dbtDownload").click(function(){
    var financial_year=$("#financial_year").val();
    var month=$("#month").val();
    var state_id=$("#state_id").val();
    var district_id=$("#district_id").val();
  //  $("#dbtDownload").attr("href", "https://coenvink.com/")
    $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/dbtDownload")}}',
        type: "post",
        data: {financial_year:financial_year,month:month,state_id:state_id,district_id:district_id},
        datatype:'html',
          success: function(data) {
           // $('#loading-bg-ajax').addClass('hide');
            if (data.status == 'error') {
                $('#exceldata').html('Error');
            } else {
                $('#exceldata').html(data.result);
                ExportToExcel('xlsx');
            }
        }

 });
  });
});

function ExportToExcel(type, fn, dl) {

    var elt = document.getElementById('exceldata');
    var wb = XLSX.utils.table_to_book(elt,{
        sheet: "sheet1"
    });
    var wscols = [{
        wpx: 100
    }];
    wb['cols'] = wscols;
    return dl ?
        XLSX.write(wb, {
            bookType: type,
            bookSST: true,
            type: 'base64'
        }) :
        XLSX.writeFile(wb, fn || ('dbt.' + (type || 'xlsx')));
}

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
