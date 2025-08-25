@extends('layouts.masters.backend')
@section('content')
@section('button')

@endsection
@php  
$editable = empty($editable) ? '' : $editable;
$months=Config::get('constants.financial_months');
 @endphp 
   <div class="text-start pb-2"><h4>DBT Insert Data</h4></div>

@section('title', 'DBT')
<div class="col-md-12 main_table_form mt-3">
      @include('layouts.partials.backend._flash')

<div class="box box-primary">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/dbt-insert-data')}}" method="post">@csrf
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
                       
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Insert Data</button>
                        </div>
                    </div>
                </div>
                </form>
        <div>{{Session::get('status')}}</div>
    </div>
</div>
</div>
</div>
@include('layouts.partials.backend._scripts')
@endsection
