@extends('layouts.masters.backend')
@section('content')
@section('title', 'Inspector')
@php $editable = empty($editable) ? '' : $editable; @endphp
<div class="">
    <div class="col-md-12 ">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">

            <h1>Inspector Detail</h1>
            <div class="main_table_form mt-3">
                <div class="box-body ">
                    <div class="row ">
                        <table class="table">
  
  <tbody>
    <tr>
      <th>{{ __('Inspector Id') }} </th>
      <td>{{$inspector['inspector_id'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Name of Official to be designated as Inspector') }} </th>
      <td>{{$inspector['name'] ?? ''}}</td>
    </tr>
     <tr>
      <th>{{ __('Name of the Organization/ Deptt') }}</th>
      <td>{{$inspector['department'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Designation in the organization') }}</th>
      <td>{{$inspector['designation'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Mobile Number') }}</th>
      <td>{{$inspector['phone'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('State') }}</th>
      <td>{{$inspector['states'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Whether official bear the smart mobile phone') }}</th>
      <td>{{$inspector['smart_mobile_phone'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Whether official registered on Sandes app') }}</th>
      <td>{{$inspector['sandes_app'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Email ID') }}</th>
      <td>{{$inspector['email']}}</td>
    </tr>
    
    <tr>
      <th>{{ __('Name of biogas training last attended, any (i.e. Staff Training Course)') }}</th>
      <td>{{$inspector['biogas_training_attended'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Whether attended BDTC staff course') }}</th>
      <td>{{$inspector['bdtc_staff_course'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Whether Official is well versed with the Biogas Programme') }}</th>
      <td>{{$inspector['biogas_programee'] ?? ''}}</td>
    </tr>
     <tr>
      <th>{{ __('ID card of inspector issued by the PIA / Parent Organization/ department') }}</th>
      <td><a class="" href="{{$inspector['picture']??''}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  View</a>
                            </td>
     </tr>
     
  </tbody>
</table>  
                   
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@push('backend-js')
<script>
</script>
@endpush

