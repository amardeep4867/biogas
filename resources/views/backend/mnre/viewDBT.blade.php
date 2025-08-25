@extends('layouts.masters.backend')
@section('content')
@section('title', 'View')
@php  
$editable = empty($editable) ? '' : $editable;
if($dbt->is_data_awaited=='1')
{
  $is_data_awaited='Yes';
}elseif($dbt->is_data_awaited=='0')
{
  $is_data_awaited='No';
}
$months=Config::get('constants.financial_months');
$month_name=$months[$dbt->month];
 @endphp 
<div class="row">
<div class="pagetitle">
                    <h1>DBT</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="http://localhost/biogas_live/beneficiary">Home</a></li>
                            <li class="breadcrumb-item active">View DBT</li>
                        </ol>
                    </nav>
                </div>
    <div class="section dashboard">
         @include('layouts.partials.backend._flash')
        <div class="row">
            <table class="table table-striped">
    <tbody>
      <tr>
        <td>SCHEME CODE</td>
        <td>AD990</td>
      </tr>
      <tr>
        <td>Month & Financial Year</td>
        <td>{{$month_name.', '.$dbt->financial_year}}</td>
      </tr>
        <tr>
        <td>Number of beneficiaries covered from Normative Central or Central & State / UT share</td>
        <td>{{$dbt->beneficiaries_total_x}}</td>
      </tr>
      <tr>
        <td>Number of additional beneficiaries supported by State / UT</td>
        <td>{{$dbt->beneficiaries_state_additional_y}}</td>
      </tr>
      <tr>
        <td>Total No. of Beneficiaries</td>
        <td>{{$dbt->beneficiaries_total}}</td>
      </tr>
      <tr>
        <td>No. of beneficiaries’ records digitized</td>
        <td>{{$dbt->beneficiaries_digitised}}</td>
      </tr>
      <tr>
        <td>No. of Aadhaar authenticated Beneficiaries</td>
        <td>{{$dbt->beneficiaries_aadhaar_authenticated}}</td>
      </tr>
      <tr>
        <td>No. of Beneficiaries for whom mobile number is captured</td>
        <td>{{$dbt->beneficiaries_mobile_seeded}}</td>
      </tr>
      <tr>
        <td>Central Share Expenditure Incurred (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_state}}</td>
      </tr>
      <tr>
        <td>Normative - State Share Expenditure Incurred (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_additional_state_x}}</td>
      </tr>
      <tr>
        <td>Additional State Expenditure Incurred (in Rs) </td>
        <td>{{$dbt->expenditure_inkind_state_y}}</td>
      </tr>
      <tr>
        <td>State Share Expenditure Incurred for additional beneficiaries supported by State (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_centre}}</td>
      </tr>
      <tr>
        <td>Total Expenditure Incurred (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_total}}</td>
      </tr>
      <tr>
        <td>Central Share Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_authenticated_centre}}</td>
      </tr>
      <tr>
        <td>Normative - State Share Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_authenticated_state}}</td>
      </tr>
      <tr>
        <td>Additional State Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_authenticated_additional_state_x}}</td>
      </tr>
      <tr>
        <td>State Share Expenditure Incurred for additional beneficiaries supported by State through Aadhaar Authenticated Transactions (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_authenticated_state_y}}</td>
      </tr>
      <tr>
        <td>Total Expenditure incurred through Aadhaar Authenticated Transactions (in Rs)</td>
        <td>{{$dbt->expenditure_inkind_authenticated}}</td>
      </tr>
      <tr>
        <td>Total No. of Aadhaar authenticated Transactions</td>
        <td>{{$dbt->transaction_inkind_authenticated}}</td>
      </tr>
      <tr>
        <td>Quantity Transferred</td>
        <td>{{$dbt->quantity_transferred}}</td>
      </tr>
      <tr>
        <td>data awaited</td>
        <td>{{$dbt->is_data_awaited}}</td>
      </tr>

    </tbody>
  </table>
    
           </div>
        </div>
    </div>
</div>
@endsection
@push('backend-js')
@endpush
