@extends('layouts.masters.backend')

@section('content')
<div class="app-main__inner">
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <form action="{{url(Auth::getDefaultDriver().'/assign-installer-small-biogas')}}" method="post">@csrf
            <div class="row pb-3">
                <div class="col-md-3 filter_states">
                    <input type="hidden" name="application_id" value="{{$application_id}}">
                     <input type="hidden" name="biogas_type" value="{{$biogas_type}}">
                    <label>Installers List</label>
                    <select class="form-control select2" name="installer_id" required onchange="getInstallerDetail(this.value)">
                        <option  value="">Select Installer</option>
                        @foreach($installers as $installer)
                         <option  value="{{$installer->id}}" @if($installer_id==$installer->id) selected @endif>{{$installer->name}} {{$installer->email}}</option>
                        @endforeach
                       
                    </select>
                </div>
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25" type="submit">Assign</button>
                </div>
            </div>
        </form>
      
        <div id="htmlRender">
              @if($installer_id)
             <h2>Basic Detail</h2>
      <table class="table">
        <tbody>
          <tr>
            <th>Name of the Progam</th>
            <td>{{$installer_detail->program_name}}</td>
            <th>Name of the Installer</th>
            <td>{{$installer_detail->name}}</td>
             <th>Category of the Installer</th>
            <td>{{$installer_detail->category}}</td>
          </tr>
          <tr>
            <th>Address</th>
            <td colspan="5">{{$installer_detail->address}}</td>
             </tr>
              <tr>
             <th>State </th>
            <td >{{$installer_detail->state}}</td>
             <th>District </th>
            <td >{{$installer_detail->district}}</td>
             <th>Pincode</th>
            <td >{{$installer_detail->pincode}}</td>
          </tr>
        </tbody>
      </table>
      <h2>Contact Details</h2>
      <table class="table">
        <tbody>
          <tr>
            <th>Name of Contact Person</th>
            <td>{{$installer_detail->contact_person}}</td>
            <th>Phone Number</th>
            <td>{{$installer_detail->phone}}</td>
             <th>Email</th>
            <td>{{$installer_detail->email}}</td>
          </tr>
          <tr>
            <th>Aadhar Card Number</th>
            <td>{{$installer_detail->aadhar_no}}</td>
            <th>BDTC biogas training certificate no.</th>
            <td>{{$installer_detail->bdtc_biogas_training_certificate_no}}</td>
             <th>Upload BDTC biogas training certificate</th>
            <td><a href="{{URL::to('public/images/installers/'.$installer_id.'/certificate/'.$installer_detail->bdtc_biogas_training_certificate)}}" target="_blank"></a></td>
          </tr>
          <tr>
            <th>Photograph of installer (TKW/Biogas Mitra/RET) </th>
            <td><a href="{{URL::to('public/images/installers/'.$installer_id.'/picture/'.$installer_detail->picture)}}" target="_blank"></a></td>
            <th>Website of installer</th>
            <td>{{$installer_detail->website}}</td>
             <th>Short description</th>
            <td>{{$installer_detail->short_info}}</td>
          </tr>
          <tr>
            <th>Company registration number </th>
            <td>{{$installer_detail->company_reg_no}}</td>
            <th>Years of experience in installation of biogas plants </th>
            <td>{{$installer_detail->installation_experiance}}</td>
             <th>Total biogas plants installed in the previous financial year</th>
            <td>{{$installer_detail->installed_plants}}</td>
          </tr>
        </tbody>
      </table>
      <h2>Bank Details</h2>
      <table class="table">
        <tbody>
          <tr>
            <th>Bank Name </th>
            <td>{{$installer_detail->bank_name}}</td>
            <th colspan="4">Branch Address</th>
            <td>{{$installer_detail->branch_address}}</td>
             
          </tr>
          <tr>
            <th>Account Number</th>
            <td>{{$installer_detail->account_no}}</td>
            <th colspan="4">Type of Bank Account </th>
            <td>{{$installer_detail->account_type}}</td>
          </tr>
          <tr>
            <th>IFSC Code of Bank  </th>
            <td>{{$installer_detail->ifsc_code}}</td>
            <th>Branch Code</th>
            <td>{{$installer_detail->branch_code}}</td>
             <th>MICR Code</th>
            <td>{{$installer_detail->micr_code}}</td>
          </tr>
         
        </tbody>
      </table>
      @endif
  </div>

        </div>
    </div>
</div>

@endsection
@push('backend-js')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
function getInstallerDetail(id){
    if(id=='')
    {
        alert('Please Installer Select');
        return false;
    }
    $.ajax({
    url: '{{URL::to("/".Auth::getDefaultDriver()."/getInstallerDetail")}}',
    type: "POST",
    data: {id:id},
    datatpe:'html',
    success: function( response ) {
        if(response)
        {
            $("#htmlRender").html(response);
        }
    }
});
}         
</script>

@endpush



