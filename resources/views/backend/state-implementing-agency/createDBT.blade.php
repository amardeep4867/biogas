@extends('layouts.masters.backend')
@section('content')
@section('title', 'Create Manage Target')
@php $editable = empty($editable) ? '' : $editable;
$months=Config::get('constants.financial_months');

 @endphp 

<style type="text/css">
     .form-control.readonly {
    background-color: #e9ecef!important;
    
}
</style>
<div class="row">
    
<div class="pagetitle">
                    <h1>DBT</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="http://localhost/biogas_live/beneficiary">Home</a></li>
                            <li class="breadcrumb-item active">Create Monthly Data</li>
                        </ol>
                    </nav>
                </div>
    <div class="section dashboard">
        @include('layouts.partials.backend._flash')
        <div class="row">
            <div class="col-md-12 pb-3">
<i><span class="text-danger">* All Fields are Mandatary</span></i>
             </div>
        </div>
        <div class="row ">
            <form action="{{URL::to('/'.Auth::getDefaultDriver().'/save-dbt')}}" id="submitForm" name="submit-form" method="POST" enctype="multipart/form-data">
                  @csrf
<table class="table table-striped">
<tr>
<td>
<label>SCHEME CODE:</label>
</td><td>AD990</td>
<td colspan="2">
</td>
</tr>
<tr>
<td><label>Year and Month:</label></td>
<td>
<div class="row">
    <div class="col-md-6">
        <select name="financial_year" id="financial_year" class="form-control">
    <option value="">Select financial year</option>
<option value="2023-2024" @if($editable=='edit') @if($dbt->financial_year=='2023-2024') selected @endif @endif>2023-2024</option>
<option value="2024-2025" @if($editable=='edit')@if($dbt->financial_year=='2024-2025') selected @endif @endif>2024-2025</option>
</select>
    </div>
    <div class="col-md-6">
        <span class="text-danger">{{ $errors->first('year') }}</span>
   <select name="month" id="month" class="form-control">
<option value="">Select Month</option>
@foreach($months as $key=>$month)
<option @if($editable=='edit') @if($dbt->month==$key) selected @endif @endif value="{{$key}}">{{$month}}</option>
@endforeach
</select>
    </div>
</div>
   
 <span class="text-danger">{{ $errors->first('month') }}</span>
</td>

</tr>
<tr>
<td><label>State:</label>

<select class="form-control"  id="state_id" name="state_code">
    <option value="" >Select State</option>
                                 
                                    @foreach ($states as $state)
                                    <option value="{{$state->code}}" @if($editable=='edit') @if($state->code==$dbt->state_code) selected @endif  @endif>{{$state->name}}</option>
                                    @endforeach
</select>
<input type="hidden" name="state_name" id="state_name" value="{{$dbt->state_name??''}}">
</td>
<td><label>District:</label>

   <span class="text-danger"></span>
   <select class="form-control"   id="district_id" name="district_code">

<option value="">Select</option>
@isset($districts)
 @foreach ($districts as $district)
<option value="{{$district->code}}"  @if($editable=='edit')  @if($district->code==$dbt->district_code) selected @endif @endif>{{$district->name}}</option>
 @endforeach
 @endisset
</select>
<input type="hidden" name="district_name" id="district_name" value="{{$dbt->district_name??''}}">
 <span class="text-danger"></span>
</td>
<td><label>Number of beneficiaries covered from Normative Central or Central & State / UT share </td>
<td>
<input type="number" name="beneficiaries_total_x" id="beneficiaries_total_x" class="form-control form-control add_ben" value="{{$dbt->beneficiaries_total_x??''}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('beneficiaries_total_x') }}</span>
</td>
</tr>


<tr>
<td><label>Number of additional beneficiaries supported by State / UT
</td>
<td>
<input type="textNormative - State Share Expenditure Incurred (in Rs)" name="beneficiaries_state_additional_y" id="beneficiaries_state_additional_y" readonly class="form-control add_ben readonly" value="0" maxlength="11" autocomplete="off"></span>
 <span class="text-danger">{{ $errors->first('beneficiaries_state_additional_y') }}</span>
</td>
<td><label>Total No. of Beneficiaries</td>
<td>
<input type="number" name="beneficiaries_total"  id="beneficiaries_total" class="form-control readonly" value="{{$dbt->beneficiaries_total??''}}" readonly>
 <span class="text-danger">{{ $errors->first('beneficiaries_total') }}</span>
 <span class="beneficiaries_total" style="color:blue;font-size:12px;font-style: italic;">Total No. of Beneficiaries equal to Number of beneficiaries covered from Normative Central or Central & State / UT share and Number of additional beneficiaries supported by State / UT</span>
</td>
</tr>
<tr>
<td><label>No. of beneficiaries’ records digitized</td>
<td>
<input type="number" name="beneficiaries_digitised" id="beneficiaries_digitised" class="form-control" value="{{$dbt->beneficiaries_digitised??''}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('beneficiaries_digitised') }}</span>
 <span class="beneficiaries_digitised" style="color:blue;font-size:12px;font-style: italic;">No. of beneficiaries’ records digitized Should be less than or equal Total No. of Beneficiaries</span>
</td>
<td><label>No. of Aadhaar authenticated Beneficiaries</td>
<td>
<input type="number" name="beneficiaries_aadhaar_authenticated" id="beneficiaries_aadhaar_authenticated" class="form-control" value="{{$dbt->beneficiaries_aadhaar_authenticated??''}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('beneficiaries_aadhaar_authenticated') }}</span>
 <span class="beneficiaries_aadhaar_authenticated" style="color:blue;font-size:12px;font-style: italic;">No. of Aadhaar authenticated Beneficiaries Should be less than or equal Total No. of Beneficiaries</span>
</td>
</tr>
<tr class="cash_scheme">
<td><label>No. of Beneficiaries for whom mobile number is captured</td>
<td>
<input type="number" name="beneficiaries_mobile_seeded" id="beneficiaries_mobile_seeded" class="form-control" value="{{$dbt->beneficiaries_mobile_seeded??''}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('beneficiaries_mobile_seeded') }}</span>
 <span class="beneficiaries_mobile_seeded" style="color:blue;font-size:12px;font-style: italic;">No. of Beneficiaries for whom mobile number is captured Should be less than or equal Total No. of Beneficiaries</span>
</td>
<td><label>Central Share Expenditure Incurred (in Rs)</td>
<td>
<input type="text" name="expenditure_inkind_centre" id="expenditure_inkind_centre" class="form-control add_exp" value="{{$dbt->expenditure_inkind_centre??''}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_centre') }}</span>
</td>
</tr>
<tr class="cash_scheme">
<td><label>Normative - State Share Expenditure Incurred (in Rs)</td>
<td>
<input type="text" name="expenditure_inkind_state" id="expenditure_inkind_state" class="form-control add_exp readonly" readonly value="0">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_state') }}</span>
</td>
<td><label>Additional State Expenditure Incurred (in Rs)</td>
<td>
<input type="text" name="expenditure_inkind_additional_state_x" id="expenditure_inkind_additional_state_x" readonly class="form-control add_exp readonly" value="0">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_additional_state_x') }}</span>
</td>
</tr>
<tr class="cash_scheme">
<td><label>State Share Expenditure Incurred for additional beneficiaries supported by State (in Rs)</td>
<td>
<input type="text" name="expenditure_inkind_state_y" id="expenditure_inkind_state_y" class="form-control add_exp readonly" readonly  value="0">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_state_y') }}</span>
</td>
<td></td>
<td></td>
</tr>
<tr class="inkind_scheme">
<td><label>Total Expenditure Incurred (in Rs)</td>
<td>
<input type="text" name="expenditure_inkind_total" readonly id="expenditure_inkind_total" class="form-control readonly" value="{{$dbt->expenditure_inkind_total??'0'}}">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_total') }}</span>
 <span class="expenditure_inkind_total" style="color:blue;font-size:12px;font-style: italic;">Total Expenditure Incurred should be  equal to Central Share Expenditure Incurred plus Normative - State Share Expenditure Incurred plus Additional State Expenditure Incurred plus State Share Expenditure Incurred for additional beneficiaries supported by State</span>
</td>
<td><label>Central Share Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)
</td>
<td>
<input type="text" name="expenditure_inkind_authenticated_centre" id="expenditure_inkind_authenticated_centre" class="form-control" value="{{$dbt->expenditure_inkind_authenticated_centre??''}}" maxlength="11" autocomplete="off">
 <span class="expenditure_inkind_authenticated_centre" class="text-danger">{{ $errors->first('expenditure_inkind_authenticated_centre') }}</span>
 <span class="expenditure_inkind_authenticated_centre" style="color:blue;font-size:12px;font-style: italic;">Central Share Expenditure Incurred through Aadhaar Authenticated Transactions should be less than or equal Central Share Expenditure Incurred</span>
</td>
</tr>
<tr class="inkind_scheme">
<td><label>Normative - State Share Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)
</td>
<td>
<input type="text" name="expenditure_inkind_authenticated_state"  id="expenditure_inkind_authenticated_state" class="form-control readonly"  value="0">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_authenticated_state') }}</span>
 <span class="expenditure_inkind_authenticated_state" style="color:blue;font-size:12px;font-style: italic;">Normative - State Share Expenditure Incurred through 
Aadhaar Authenticated Transactions  should be less than or equal Normative - State Share Expenditure Incurred</span>
</td>
<td><label>Additional State Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)
</td>
<td>
<input type="text" name="expenditure_inkind_authenticated_additional_state_x" id="expenditure_inkind_authenticated_additional_state_x" readonly class="form-control readonly" value="0">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_authenticated_additional_state_x') }}</span>
 <span class="expenditure_inkind_authenticated_additional_state_x" style="color:blue;font-size:12px;font-style: italic;">Additional State Expenditure Incurred through Aadhaar Authenticated Transactions  should be less than or equal Additional State Expenditure Incurred</span>
</td>
</tr>
<tr class="inkind_scheme">
<td><label>State Share Expenditure Incurred for additional beneficiaries supported by State through Aadhaar Authenticated Transactions (in Rs)
</td>
<td>
<input type="text" name="expenditure_inkind_authenticated_state_y" id="expenditure_inkind_authenticated_state_y" readonly class="form-control readonly" value="0">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_authenticated_state_y') }}</span>
 <span class="expenditure_inkind_authenticated_state_y" style="color:blue;font-size:12px;font-style: italic;">State Share Expenditure Incurred for additional beneficiaries supported by State through Aadhaar Authenticated Transactions  should be less than or equal State Share Expenditure Incurred for additional beneficiaries supported by State</span>
</td>
<td></td>
<td></td>
</tr>
<tr class="cash_scheme">
<td><label>Total Expenditure incurred through Aadhaar Authenticated Transactions (in Rs)</td>
<td>
<input type="text" name="expenditure_inkind_authenticated" id="expenditure_inkind_authenticated" class="form-control" value="{{$dbt->expenditure_inkind_authenticated??old('expenditure_inkind_authenticated')}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('expenditure_inkind_authenticated') }}</span>
 <span class="expenditure_inkind_authenticated" style="color:blue;font-size:12px;font-style: italic;">Total Expenditure incurred through Aadhaar Authenticated Transactions should be less than or equal Total Expenditure Incurred</span>
</td>
<td><label>Total No. of Aadhaar authenticated Transactions</td>
<td>
<input type="number" name="transaction_inkind_authenticated" id="transaction_inkind_authenticated" class="form-control" value="{{$dbt->transaction_inkind_authenticated??old('transaction_inkind_authenticated')}}" maxlength="11" autocomplete="off">
 <span class="text-danger">{{ $errors->first('transaction_inkind_authenticated') }}</span>
</td>
</tr>
<tr class="cash_scheme">
<td><label>Quantity Transferred</td>
<td>
<input type="number" name="quantity_transferred" id="quantity_transferred" class="form-control" value="{{$dbt->quantity_transferred??''}}" maxlength="11" autocomplete="off">
  <span class="text-danger">{{ $errors->first('quantity_transferred') }}</span>
</td>
<td><label>Is data awaited? </td>
<td>
    <select name="is_data_awaited" id="is_data_awaited" class="form-control">
        <option value="">Select</option>
        <option value='1' @if($editable=='edit') @if($dbt->is_data_awaited=='1') selected @endif @endif >Yes</option>
        <option value='0' @if($editable=='edit') @if($dbt->is_data_awaited=='0') selected @endif @endif>No</option>
    </select>
     <span class="text-danger">{{ $errors->first('is_data_awaited') }}</span>
</td>
</tr>

<td colspan="4">
    <input type="hidden" name="dbt_id" value="{{$dbt->id??''}}">
<input type="submit" class="mt-1 btn btn-success btn-sm" name="submit" 
                                    value="Submit">
                                <input type="submit" class="mt-1 btn btn-primary btn-sm" name="draft" value="Save as Draft"> 




</td>
</tr>
</table>
</form></div><!-- end of col -->
        </div>
    </div>
</div>
@endsection
@push('backend-js')   
<script type="text/javascript">
    $('#state_id').on('change', function() {
  $("#state_name").val(($(this).find("option:selected").text()));
});
     $('#district_id').on('change', function() {
  $("#district_name").val(($(this).find("option:selected").text()));
});
      $('#financial_year').on('change', function() {
        $('#state_id option')[0].selected = true;
        $('#district_id option')[0].selected = true;
        $('#month option')[0].selected = true;
});
      $('#month').on('change', function() {
        $('#state_id option')[0].selected = true;
        $('#district_id option')[0].selected = true;
});
    

 $(document).ready(function() {

  $('#submitForm').submit(function(e) {

      var financial_year = $('#financial_year').val();
       var state_id = $('#state_id').val();
       var district_id = $('#district_id').val();
      var month = $('#month').val();
      var beneficiaries_total_x = $('#beneficiaries_total_x').val();
      var beneficiaries_state_additional_y = $('#beneficiaries_state_additional_y').val();
      var beneficiaries_total = $('#beneficiaries_total').val();
      var beneficiaries_digitised = $('#beneficiaries_digitised').val();
      var beneficiaries_aadhaar_authenticated = $('#beneficiaries_aadhaar_authenticated').val();
      var beneficiaries_mobile_seeded = $('#beneficiaries_mobile_seeded').val();
      var expenditure_inkind_centre = $('#expenditure_inkind_centre').val();

      var expenditure_inkind_state = $('#expenditure_inkind_state').val();
      var expenditure_inkind_additional_state_x = $('#expenditure_inkind_additional_state_x').val();
      var expenditure_inkind_centre = $('#expenditure_inkind_centre').val();
      var expenditure_inkind_total = $('#expenditure_inkind_total').val();
      var expenditure_inkind_authenticated_centre = $('#expenditure_inkind_authenticated_centre').val();
var expenditure_inkind_authenticated_state = $('#expenditure_inkind_authenticated_state').val();
var expenditure_inkind_authenticated_additional_state_x = $('#expenditure_inkind_authenticated_additional_state_x').val();
var expenditure_inkind_authenticated_state_y = $('#expenditure_inkind_authenticated_state_y').val();
      var expenditure_inkind_authenticated = $('#expenditure_inkind_authenticated').val();
      var transaction_inkind_authenticated = $('#transaction_inkind_authenticated').val();
      var quantity_transferred = $('#quantity_transferred').val();
      var is_data_awaited = $('#is_data_awaited').val();
      
    $(".error").remove();
    var error=true;


    if (district_id=='') {
      $('#district_id').after('<span class="error">Select district</span>');
      error=false;
    }
    if (state_id=='') {
      $('#state_id').after('<span class="error">Select state</span>');
      error=false;
    }
    if (financial_year=='') {
      $('#financial_year').after('<span class="error">Select financial year</span>');
      error=false;
    }
    if (financial_year=='') {
      $('#financial_year').after('<span class="error">Select financial year</span>');
      error=false;
    }
     if (month=='') {
      $('#month').after('<span class="error">Select month</span>');
      error=false;
    }
     
     if (beneficiaries_total_x=='') {
      $('#beneficiaries_total_x').after('<span class="error">This field is required</span>');
      error=false;
    }
     if (beneficiaries_state_additional_y=='') {
      $('#beneficiaries_state_additional_y').after('<span class="error">This field is required</span>');
      error=false;
    }
     if (beneficiaries_total=='') {
      $('#beneficiaries_total').after('<span class="error">This field is required</span>');
      error=false;
    }   
    if (beneficiaries_total!='' && parseInt(beneficiaries_total_x)+parseInt(beneficiaries_state_additional_y)!=parseInt(beneficiaries_total)) {
      $('#beneficiaries_total').after('<span class="error">Total No. of Beneficiaries equal to Number of beneficiaries covered from Normative Central or Central & State / UT share and Number of additional beneficiaries supported by State / UT</span>');
      $('.beneficiaries_total').remove();
      error=false;
    }
     if (beneficiaries_digitised=='') {
      $('#beneficiaries_digitised').after('<span class="error">This field is required</span>');
      error=false;
    }
     if(parseInt(beneficiaries_digitised)>parseInt(beneficiaries_total)){
      $('#beneficiaries_digitised').after('<span class="error">No. of beneficiaries’ records digitized Should be less than or equal Total No. of Beneficiaries</span>');
       $('.beneficiaries_digitised').remove();
      error=false;
    }
     if (beneficiaries_aadhaar_authenticated=='') {
      $('#beneficiaries_aadhaar_authenticated').after('<span class="error">This field is required</span>');
      error=false;
    }
    if(parseInt(beneficiaries_aadhaar_authenticated)>parseInt(beneficiaries_total)){
      $('#beneficiaries_aadhaar_authenticated').after('<span class="error">No. of Aadhaar authenticated Beneficiaries Should be less than or equal Total No. of Beneficiaries</span>');
        $('.beneficiaries_aadhaar_authenticated').remove();
      error=false;
    }
     if (beneficiaries_mobile_seeded=='') {
      $('#beneficiaries_mobile_seeded').after('<span class="error">This field is required</span>');
      error=false;
    }
    if(parseInt(beneficiaries_mobile_seeded)>parseInt(beneficiaries_total)){
      $('#beneficiaries_mobile_seeded').after('<span class="error">No. of Beneficiaries for whom mobile number is captured Should be less than or equal Total No. of Beneficiaries</span>');
        $('.beneficiaries_mobile_seeded').remove();
      error=false;
    }
     if (expenditure_inkind_centre=='') {
      $('#expenditure_inkind_centre').after('<span class="error">This field is required</span>');
      error=false;
    }
    

    if (expenditure_inkind_state=='') {
      $('#expenditure_inkind_state').after('<span class="error">This field is required</span>');
      error=false;
    }
    if (expenditure_inkind_additional_state_x=='') {
      $('#expenditure_inkind_additional_state_x').after('<span class="error">This field is required</span>');
      error=false;
    }
    if (expenditure_inkind_state_y=='') {
      $('#expenditure_inkind_state_y').after('<span class="error">This field is required</span>');
      error=false;
    }
     if (expenditure_inkind_total=='') {
      $('#expenditure_inkind_total').after('<span class="error">This field is required</span>');
      error=false;
    }
   // var totalInkind=parseInt(expenditure_inkind_centre)+parseInt(expenditure_inkind_state)+parseInt(expenditure_inkind_additional_state_x)+parseInt(expenditure_inkind_state_y);

   //  if(expenditure_inkind_total!='' && (parseInt(expenditure_inkind_total)!=parseInt(totalInkind))){
   //    $('#expenditure_inkind_total').after('<span class="error">Total Expenditure Incurred should be  equal to Central Share Expenditure Incurred plus Normative - State Share Expenditure Incurred plus Additional State Expenditure Incurred plus State Share Expenditure Incurred for additional beneficiaries supported by State </span>');
   //    $('.expenditure_inkind_total').remove();
   //    error=false;
   //  }

     if (expenditure_inkind_authenticated_centre.length=='') {
      $('#expenditure_inkind_authenticated_centre').after('<span class="error">This field is required</span>');
      error=false;
    }

    if(parseInt(expenditure_inkind_authenticated_centre)>parseInt(expenditure_inkind_centre)){
      $('#expenditure_inkind_authenticated_centre').after('<span class="error">Central Share Expenditure Incurred through Aadhaar Authenticated Transactions should be less than or equal Central Share Expenditure Incurred</span>');
       $('.expenditure_inkind_authenticated_centre').remove();
      error=false;
    }

    if (expenditure_inkind_authenticated_state.length=='') {
      $('#expenditure_inkind_authenticated_state').after('<span class="error">This field is required</span>');
      error=false;
    }

if(parseFloat(expenditure_inkind_authenticated_state)>parseFloat(expenditure_inkind_state)){
      $('#expenditure_inkind_authenticated_state').after('<span class="error">Normative - State Share Expenditure Incurred through Aadhaar Authenticated Transactions Should be less than or equal Normative - State Share Expenditure Incurred</span>');
        $('.expenditure_inkind_authenticated_state').remove();
      error=false;
    }




    if (expenditure_inkind_authenticated_additional_state_x.length=='') {
      $('#expenditure_inkind_authenticated_additional_state_x').after('<span class="error">This field is required</span>');
      error=false;
    }

if(parseFloat(expenditure_inkind_authenticated_additional_state_x)>parseFloat(expenditure_inkind_additional_state_x)){
      $('#expenditure_inkind_authenticated_additional_state_x').after('<span class="error">Additional State Expenditure Incurred through Aadhaar Authenticated Transactions Should be less than or equal Additional State Expenditure Incurred</span>');
        $('.expenditure_inkind_authenticated_additional_state_x').remove();
      error=false;
    }

    if (expenditure_inkind_authenticated_state_y.length=='') {
      $('#expenditure_inkind_authenticated_state_y').after('<span class="error">This field is required</span>');
      error=false;
    }
if(parseFloat(expenditure_inkind_authenticated_state_y)>parseFloat(expenditure_inkind_state_y)){
      $('#expenditure_inkind_authenticated_state_y').after('<span class="error">State Share Expenditure Incurred for additional beneficiaries supported by State through Aadhaar Authenticated Transactions  Should be less than or equal State Share Expenditure Incurred for additional beneficiaries supported by State</span>');
        $('.expenditure_inkind_authenticated_state_y').remove();
      error=false;
    }



    if (expenditure_inkind_authenticated=='') {
      $('#expenditure_inkind_authenticated').after('<span class="error">This field is required</span>');
      error=false;
    }
     if(parseFloat(expenditure_inkind_authenticated)>parseFloat(expenditure_inkind_total)){
      $('#expenditure_inkind_authenticated').after('<span class="error">Total Expenditure incurred through Aadhaar Authenticated Transactions should be less than or equal Total Expenditure Incurred</span>');
       $('.expenditure_inkind_authenticated').remove();
      error=false;
    }
    if (transaction_inkind_authenticated=='') {
      $('#transaction_inkind_authenticated').after('<span class="error">This field is required</span>');
      error=false;
    }
      
    if (quantity_transferred=='') {
      $('#quantity_transferred').after('<span class="error">This field is required</span>');
      error=false;
    }
    if (is_data_awaited=='') {
      $('#is_data_awaited').after('<span class="error">Please Select Yes or No</span>');
      error=false;
    }
    
    if(error==false)
    { 
     return false;
    }else{
       return true;  
    }

  });
var total=0;
    $(".add_ben").keyup(function(){
       var beneficiaries_total_x = $('#beneficiaries_total_x').val();
    var beneficiaries_state_additional_y = $('#beneficiaries_state_additional_y').val();   
         total = parseInt(beneficiaries_total_x)+parseInt(beneficiaries_state_additional_y);
       $('#beneficiaries_total').val(total);
    });

var total=0;
    $(".add_ben").keyup(function(){
          $('#beneficiaries_total').val(total);
       var beneficiaries_total_x = $('#beneficiaries_total_x').val();
    var beneficiaries_state_additional_y = $('#beneficiaries_state_additional_y').val();   
         total = parseInt(beneficiaries_total_x)+parseInt(beneficiaries_state_additional_y);
       $('#beneficiaries_total').val(total);
    });

    var total_exp=0;
    $(".add_exp").keyup(function(){
        $('#expenditure_inkind_total').val(total_exp);
       var expenditure_inkind_centre = $('#expenditure_inkind_centre').val();
    var expenditure_inkind_state = $('#expenditure_inkind_state').val(); 
    var expenditure_inkind_additional_state_x = $('#expenditure_inkind_additional_state_x').val();
    var expenditure_inkind_state_y = $('#expenditure_inkind_state_y').val();  
         total_exp = parseFloat(expenditure_inkind_centre)+parseFloat(expenditure_inkind_state)+parseFloat(expenditure_inkind_additional_state_x)+parseFloat(expenditure_inkind_state_y);
        
       $('#expenditure_inkind_total').val(total_exp);
    });

  $("#state_id").change(function(){
    var state=$(this).val();
    var financial_year=$('#financial_year').val();
    var month=$('#month').val();
 

if(state=='' || financial_year=='' || month=='')
{
    alert('Please select financial year, month and state');
    return false;
}
    $.ajax({
    url: '{{URL::to("/".Auth::getDefaultDriver()."/get-district-dbt")}}',
    type: "POST",
    data: {state:state,financial_year:financial_year,month:month},
    datatpe:'json',
    success: function( response ) {
        if(response)
        {
           var html_code = '';
              html_code += '<option value="">Select District</option>';
                $.each(response.data, function(key, value){
                 html_code += '<option value="'+value.code+'">'+value.name+'</option>';
                 });
            $('#district_id').html(html_code);  
        }
    }
});



  });
 }); 
</script>

@endpush
