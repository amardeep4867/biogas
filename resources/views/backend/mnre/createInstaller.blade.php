@extends('layouts.masters.backend')
@section('content')
@section('title', 'Installer')
@php $editable = empty($editable) ? '' : $editable; @endphp
<div class="">
    <div class="col-md-12 ">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">

            <h1>Installer Detail</h1>
            <div class="main_table_form mt-3">
                <div class="box-body ">
                    <div class="row ">
                        <table class="table">
  
  <tbody>
    <tr>
      <th>{{ __('Name of the Installer') }} </th>
      <td>{{$installer['name'] ?? ''}}</td>
    </tr>
     <tr>
      <th>{{ __('Category') }}</th>
      <td>{{$installer['category'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Phone Number') }}</th>
      <td>{{$installer['mobile_number'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Email') }}</th>
      <td>{{$installer['email'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('PAN') }}</th>
      <td>{{$installer['pan'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('GST') }}</th>
      <td>{{$installer['gst'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Address') }}</th>
      <td>{{$installer['address'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('State') }}</th>
      <td>{{$installer['states']??''}}</td>
    </tr>
   
    <tr>
      <th>{{ __('Contact Person') }}</th>
      <td>{{$installer['contact_person'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Pincode') }}</th>
      <td>{{$installer['pincode'] ?? ''}}</td>
    </tr>
    <tr>
      <th>{{ __('Training Certificate Number') }}</th>
      <td>{{$installer['bdtc_biogas_training_certificate_no'] ?? ''}}</td>
    </tr>
     <tr>
      <th>{{ __('Training Certificate') }}</th>
      <td><a class="" href="{{$installer['bdtc_biogas_training_certificate']}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  View</a>
                            </td>
     </tr>
     <tr>
      <th>{{ __('Certificate of Incorporation') }}</th>
      <td><a class="" href="{{$installer['incorporation_certificate']}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  View</a>
                            </td>
     </tr>
     <tr>
      <th>{{ __('Years of experience in installation of biogas plants') }}</th>
      <td>{{$installer['installation_experiance'] ?? ''}}</td>
     </tr><!-- comment -->
     <tr>
      <th>{{ __('Total biogas plants installed by you in the previous financial year') }}</th>
      <td>{{$installer['total_biogas_plant_installed'] ?? ''}}</td>
    </tr>
     
      <tr>
      <th>{{ __('Experience Certificate from the PIA where you worked') }}</th>
      <td><a class="" href="{{$installer['experience_certificate']}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  View</a>
                            </td>
      </tr><!-- comment -->
      
      <tr>
      <th>{{ __('Whether Installer bear the smart mobile phone ') }}</th>
      <td>{{$installer['installer_bear_smart_phone'] ?? ''}}
                            </td>
      </tr><!-- comment -->
       <tr>
      <th>{{ __('Whether Installer registered on Sandes App') }}</th>
      <td>{{$installer['installer_registered_sandes_app'] ?? ''}}
                            </td>
     </tr>
      <tr>
      <th>{{ __('Alternate Mobile No If any') }}</th>
      <td>{{$installer['company_reg_no'] ?? ''}}</td>
     </tr>
      <tr>
      <th>{{ __('Company registration no. (TIN/TAN/CIN/PAN)') }}</th>
      <td>{{$installer['company_reg_no'] ?? ''}}</td>
     </tr>

      <tr>
      <th colspan="2">{{ __('Bank Details')}}</th>  
     </tr>
      <tr>
      <th>{{ __('Account Holder Name')}}</th>  
      <td>{{$bankDetail['bank_user_name'] ?? ''}}</td>    
     </tr>
     <tr>
      <th>{{ __('Bank Name') }}</th>      
      <td>{{$bankDetail['bank_name'] ?? ''}}</td>
     </tr>
     <tr>
      <th>{{ __('Branch Address') }}</th>  
      <td>{{$bankDetail['branch_address'] ?? ''}}</td>    
     </tr>
     <tr>
      <th>{{ __('Account Number')}}</th>  
      <td>{{$bankDetail['bank_account_no'] ?? ''}}</td>    
     </tr>
     <tr>
      <th>{{ __('Whether the Account seeded to Aadhar') }}</th>     
      <td>{{$bankDetail['account_seeded_to_aadhar'] ?? ''}}</td> 
     </tr>
     <tr>
      <th>{{ __('IFSC Code of Bank')}}</th>      
      <td>{{$bankDetail['ifsc_code'] ?? ''}}</td>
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
    $(function () {
        $('#createInstallerForm').validate();
        // Upload Excel proccess
        $("#uploadExcelForm").on('submit', function (e) {
            e.preventDefault();
            var user = $("#UploadExcelModalButton").data('user');
            var url = '{{URL::to("/mnre/upload-excel")}}'
            uploadExcel(this, url, user);
        });

        @if (isset($installer['id']))
        setDistrict('{{$installer["state_id"]}}', 'district_id', '{{$installer["district_id"]}}');
        @endif
    });
    function setState (element) {
    let district = $(element).val();
            let state = $(element).find(':selected').data('state');
            let stateSelectBox = 'state_id';
            ajaxcall('GET', {}, baseUrl + '/ajax/fetchStateByDiscrict/' + district).then((resp) => {
    setDropdownHtml(resp, stateSelectBox);
            $('#' + stateSelectBox).val(state);
            $('#' + stateSelectBox).attr('readonly', true);
    });
    }
</script>
@endpush

