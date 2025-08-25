@extends('layouts.masters.backend')
@include('layouts.partials.backend._select2')

@section('content')
@section('title', 'Installer')
@php $editable = empty($editable) ? '' : $editable;
$title=isset($installer['id'])?'Edit Installer':'Add Installer';
 @endphp

<style>
    .error{
        color: red
    }
</style>

<!-- Styles -->

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />


<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.0/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
<div class="col-md-12 ">
    @include('layouts.partials.backend._flash')
    @if(count($errors))
    <div class="alert alert-danger alert-validations text-center">
        @foreach ($errors->all() as $error)
        <span class="fs12">{{ $error }}</span><br>
        @endforeach
    </div>
    @endif

    <h2>{{$title}}</h2>
    <div class="box box-primary">
        <form action="{{URL::to('/'.Auth::getDefaultDriver().'/create-installer')}}" id="createInstallerForm" method="POST" name="createInstallerForm" enctype="multipart/form-data">
            @csrf
           
            <div class="clearfix"></div>
            <div class="main_table_form mt-3">
                <div class="box-body ">
                    <div class="row">
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('Name of the Installer') }} <span class="error">*</span></label>
                                <input type="text"  class="form-control" required id="name" name="name"  value="{{$installer['name'] ?? old('name')}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>   
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Category') }} <span class="error">*</span></label>
                                <select class="form-control" name="category" required>
                                    <option value="">Select</option>
                                    <option value="Individual" @if($installer['category']??old('category')=='Individual') selected @endif >Individual</option><!-- comment -->
                                    <option value="Institution" @if($installer['category']??old('category')=='Institution') selected @endif>Institution</option>
                                </select>
                                </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Mobile Number') }} <span class="error">*</span></label>
                                <input type="number" required  class="form-control mobilenumber" min='0' maxlength="10" minlength="10" id="phone" name="phone" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"  pattern="[1-9]{1}[0-9]{9}" value="{{$installer['phone'] ??  old('phone')}}" maxlength="15" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="email">{{ __('Email ID') }} <span class="error">*</span></label>
                                  <input type="email"  class="form-control" required id="email" name="email" value="{{$installer['email'] ?? old('email')}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>
                         <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('PAN') }} <span class="error">*</span></label>
                                <input type="text"  class="form-control" required id="pan" name="pan"  value="{{$installer['pan'] ?? old('pan')}}" maxlength="10" autocomplete="off">
                            </div>
                        </div>
                      <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="">{{ __('GST No.') }}<span class="error">*</span></label>
                                  <input type="text"  class="form-control" required id="gst" name="gst"  value="{{$installer['gst'] ?? old('gst')}}" maxlength="15" autocomplete="off"> 
                            </div>
                        </div>
                    </div>
                   
                    
                    <div class="form-group col-md-12 pb-3">
                        <label for="address">{{ __('Address') }} <span class="error">*</span></label>                        
                        <textarea type="text"  class="form-control" required id="address" name="address" value="{{$installer['address'] ??  old('address')}}" rows="3" id="comment" maxlength="200" autocomplete="off">{{$installer['address'] ??  old('address')}}</textarea>
                    </div>
                   
                        <div class="row">
                        <div class="col-md-4 pb-3 ">
                            <div class="form-group">
                                <label for="user_id">{{ __('State') }} <span class="error">*</span></label> 
                                <select class="form-control js-select2" multiple="multiple" required id="state_id" name="state_id[]">
                                    <option value="">Select State</option>
                                  @foreach ($states as $state)
                                    @if(in_array($state->code,$siaState))
                                    <option value="{{$state->code}}" @if(isset($installerStates) && in_array($state->code,$installerStates)) selected @endif >{{$state->name}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                       
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="pincode">{{ __('Pincode') }} <span class="error">*</span></label>
                                <input type="text"  class="form-control" required id="pincode" name="pincode" value="{{$installer['pincode'] ?? old('pincode')}}" maxlength="6" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('Contact Person') }} <span class="error">*</span></label>
                                <input type="text"  class="form-control" required id="contact_person" name="contact_person"  value="{{$installer['contact_person'] ?? old('contact_person')}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>  
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="">{{ __('Training Certificate Number') }} <span class="error">*</span></label>
                                <input type="text"  class="form-control" required id="bdtc_biogas_training_certificate_no" name="bdtc_biogas_training_certificate_no" value="{{$installer['bdtc_biogas_training_certificate_no'] ?? old('bdtc_biogas_training_certificate_no')}}" maxlength="30" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bdtc_biogas_training_certificate">{{ __('Training Certificate') }} @if(!isset($installer['id'])) <span class="error">*</span> @endisset </label>
                                <input type="file" class="form-control" @if(!isset($installer['id']))  required @endif id="bdtc_biogas_training_certificate" name="bdtc_biogas_training_certificate" accept="application/pdf">
                                <div id="bdtc_biogas_training_certificate_error" style="color: red;"></div>
                                <span style="color:red;"><i style="font-size: 12px;">Only Accept PDF format</i></span>
                                  @if(isset($installer['id']))
                                <div class="ptb-10">
                                    <a class="" href="{{URL::to('public/images/installers/'.$installer['installer_id'].'/certificate/'.$installer['bdtc_biogas_training_certificate'])}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  <h1 class="btn btn-warning">View</h1></a>
                                </div>
                                     @endisset
                            </div>
                        </div>
                         <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bdtc_biogas_training_certificate">{{ __('Certificate of Incorporation') }} @if(!isset($installer['id'])) <span class="error">*</span> @endisset </label>
                                <input type="file"  class="form-control"   @if(!isset($installer['id']))  required @endif id="incorporation_certificate"  name="incorporation_certificate" accept="application/pdf">
                                <div id="incorporation_certificate_error" style="color: red;"></div>
                                <span style="color:red;"><i style="font-size: 12px;">Only Accept PDF format</i></span>
                                  @if(isset($installer['id']))
                                <div class="ptb-10">
                                    <a class="" href="{{URL::to('public/images/installers/'.$installer['installer_id'].'/incorporation_certificate/'.$installer['incorporation_certificate'])}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  <h1 class="btn btn-warning">View</h1></a>
                                </div>
                                     @endisset
                            </div>
                        </div>
                        
                       
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bdtc_biogas_training_certificate">{{ __('Years of experience in installation of biogas plants ') }}<span class="error">*</span> </label>
                                <input type="text"  class="form-control" required id="installation_experiance" name="installation_experiance" value="{{$installer['installation_experiance'] ?? old('installation_experiance')}}" maxlength="2" autocomplete="off">
                           
                                
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bdtc_biogas_training_certificate">{{ __('Total biogas plants installed by you in the previous financial year') }}<span class="error">*</span></label>
                                <input type="number" class="form-control" required id="total_biogas_plant_installed" name="total_biogas_plant_installed" value="{{$installer['total_biogas_plant_installed'] ?? old('total_biogas_plant_installed')}}" maxlength="5" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bdtc_biogas_training_certificate">{{ __('Experience Certificate from the PIA where you worked') }} @if(!isset($installer['id'])) <span class="error">*</span> @endisset</label>
                                <input type="file"  class="form-control" @if(!isset($installer['id']))  required @endif  name="experience_certificate" id="experience_certificate" accept="application/pdf">
                                <div id="experience_certificate_error" style="color: red;"></div>
                                <span style="color:red;"><i style="font-size: 12px;">Only Accept PDF format</i></span>
                                  @if(isset($installer['id']))
                                <div class="ptb-10">
                                    <a class="" href="{{URL::to('public/images/installers/'.$installer['installer_id'].'/experience_certificate/'.$installer['experience_certificate'])}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  <h1 class="btn btn-warning">View</h1></a>
                                </div>
                                     @endisset
                            </div>
                        </div>
                        
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="">{{ __('Whether Installer bear the smart mobile phone') }} <span class="error">*</span> </label>
                                <select class="form-control" name="installer_bear_smart_phone" required>
                                    <option value="">Select</option>
                                    <option value="Yes" @if($installer['installer_bear_smart_phone']??old('installer_bear_smart_phone')=='Yes') selected @endif>Yes</option>
                                    <option value="No" @if($installer['installer_bear_smart_phone']??old('installer_bear_smart_phone')=='No') selected @endif>No</option>
                                </select>
                            </div>
                        </div>
                        
                         <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="">{{ __('Whether Installer registered on Sandes App ') }}<span class="error">*</span></label>
                                <select class="form-control" name="installer_registered_sandes_app" required>
                                    <option value="">Select</option>
                                    <option value="Yes"  @if($installer['installer_registered_sandes_app']??old('installer_registered_sandes_app')=='Yes') selected @endif>Yes</option>
                                    <option value="No"  @if($installer['installer_registered_sandes_app']??old('installer_registered_sandes_app')=='No') selected @endif>No</option>
                                </select>
                            </div>
                        </div>
                         <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bdtc_biogas_training_certificate">{{ __('Alternate Mobile No If any') }}</label>
                                <input type="number"  class="form-control"    name="alternative_mobile_no" value="{{$installer['alternative_mobile_no'] ?? old('alternative_mobile_no')}}">
                            </div>
                        </div>

                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="company_reg_no">{{ __('Company registration no. (TIN/TAN/CIN/PAN)') }} </label>
                                <input type="text"  class="form-control" id="company_reg_no" name="company_reg_no" value="{{$installer['company_reg_no'] ?? old('company_reg_no')}}" maxlength="30" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    <div class="box-header with-border pt-4">
                    <h3 class="box-title">Bank Details</h3>
                </div>
                <div class="box-body inner_table_form">
                    <div class="row">
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bank_name">Account Holder Name</label>
                                <input type="text" class="form-control" id="bank_user_name" name="bank_user_name" value="{{$bankDetail['bank_user_name'] ?? old('bank_user_name')}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bank_name">Bank Name</label>
                                <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{$bankDetail['bank_name'] ?? old('bank_name')}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="bank_name">Branch Address</label>
                                <textarea class="form-control" id="branch_address" name="branch_address" rows="3" maxlength="150" autocomplete="off">{{$bankDetail['branch_address'] ?? old('branch_address')}}</textarea>
                            </div>
                        </div>
                    </div>
                   
                    <div class="row">
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="account_no">Account Number</label>
                                <input type="text" class="form-control number" minlength="8" id="bank_account_no" name="bank_account_no" value="{{$bankDetail['bank_account_no'] ?? old('bank_account_no')}}" maxlength="20" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="account_type">Whether the Account seeded to Aadhar</label>
                                <select class="form-control " name="account_seeded_to_aadhar">
                                    <option value="">Select</option>
                                                                        <option value="Yes" @if(isset($bankDetail['account_seeded_to_aadhar']) && $bankDetail['account_seeded_to_aadhar']==='Yes') selected @endif)>Yes</option>    
                                                                        <option value="No"  @if(isset($bankDetail['account_seeded_to_aadhar']) &&  $bankDetail['account_seeded_to_aadhar']==='No') selected @endif)>No</option>    
                                                                    </select>
                            </div>

                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="account_type">IFSC Code of Bank</label>
                                 <input type="text" class="form-control number" minlength="8" id="ifsc_code" name="ifsc_code" value="{{$bankDetail['ifsc_code'] ?? old('ifsc_code')}}" maxlength="11" autocomplete="off">
                            </div>
                            
                        </div>
                        
                    </div>
                    
                </div>


                </div>
                @isset($installer['id'])
                <input type="hidden" name="id" value="{{$installer['id'] ?? ''}}">
                @endisset
                @isset($bankDetail['id'])
                <input type="hidden" name="bankDetail_id" value="{{$bankDetail['id'] ?? ''}}">
                @endisset
                @if($editable != 'disabled')
                <div class="box-footer pt-3" style="text-align:center">
                    @if(!isset($installer['id']))
                     <input type="reset" class="btn  btn-secondary pull-right" value="Reset">
                    @endif
                    
                    <input type="submit" class="btn  btn-primary pull-right" @if(isset($installer['id'])) value="Update" @else value="Submit" @endif>
                </div>
                @endif
        </form>
    </div>
</div>
</div>
@endsection
@push('backend-js')
<script>
    
    $(document).ready(function () {    
    
            $('.mobilenumber').keypress(function (e) {    
    
                var charCode = (e.which) ? e.which : event.keyCode    
    
                if (String.fromCharCode(charCode).match(/[^0-9]/g))    
    
                    return false;                        
    
            });    
    
        });  
   
</script>
<script type="text/javascript">
    $(document).ready(function () {

    $("form[name='createInstallerForm']").validate({
        submitHandler: function (form) { // for demo           


            var accountField = $('#bank_account_no');
                var panField = $('#pan');
                var originalAccountNumber = accountField.val();
                var originalPan = panField.val();

                // Prevent masked value from being submitted for account number and PAN
                if (!/^[0-9]{9,20}$/.test(originalAccountNumber)) {
                    alert("Please enter a valid bank account number.");
                    return false;
                }
                if (!/^[A-Z0-9]{10}$/.test(originalPan)) { // Assuming PAN is alphanumeric and 10 characters
                    alert("Please enter a valid PAN number.");
                    return false;
                }

                // Session-based salt (Blade syntax)
                var saltedAccount = '{{ Session::get('random_session_id2') }}' + originalAccountNumber + '{{ Session::get('random_session_id1') }}';
                var saltedPan = '{{ Session::get('random_session_id2') }}' + originalPan + '{{ Session::get('random_session_id1') }}';

                // AES encryption
                var key = CryptoJS.enc.Hex.parse("0123456789abcdef0123456789abcdef");
                var iv = CryptoJS.enc.Hex.parse("abcdef9876543210abcdef9876543210");

                var encryptedAccount = CryptoJS.AES.encrypt(saltedAccount, key, { iv, padding: CryptoJS.pad.ZeroPadding }).toString();
                var encryptedPan = CryptoJS.AES.encrypt(saltedPan, key, { iv, padding: CryptoJS.pad.ZeroPadding }).toString();

                // Set encrypted values back to the fields before submitting
                accountField.val(encryptedAccount);
                panField.val(encryptedPan);

                // Submit the form with encrypted values
                form.submit();
            // return true; // for demo

        }
    });

    // must be called after validate()
    $('select.state_id').each(function () {
        $(this).rules('add', {
            required: true
        });
    });

});
    
</script>
<script type="text/javascript">
   
    $(function() {
   jQuery.validator.addMethod("lettersonly", function(value, element) {
    return this.optional(element) || /^[a-zA-Z.() ]*$/.test(value);
}, "Please enter only letters");
    $.validator.addMethod('filesize', function (value, element, param) {  
    return this.optional(element) || (element.files[0].size < 1048000)
}, 'File size must be equal or less than 1 MB');
  $("form[name='createInstallerForm']").validate({
  
     rules: { 
    name: {required: true,lettersonly: true},   
    category: {required: true},
    phone:{required:true,minlength:10,maxlength:10,digit: true},
    email:{required:true,email:true},
    pan: {required: true},
    gst: {required: true},
    address: {required: true},
    state_id: {required: true},
    pincode:{required:true,minlength:6,maxlength:6,digit: true},
    contact_person:{required: true,lettersonly: true },
    bdtc_biogas_training_certificate_no: {required: true},
    bdtc_biogas_training_certificate: {required: true,filesize: true},
    incorporation_certificate: {required: true,filesize: true},
    installation_experiance: {required:true,digit: true},
    total_biogas_plant_installed: {required:true,digit: true},
    experience_certificate: {required: true,filesize: true},
    installer_bear_smart_phone: {required: true},
    installer_registered_sandes_app: {required: true},
    },
    messages: {
    name: {required: "Please enter installer name"},
    category: {required: "Please select category"}, 
    phone: {required: "Please enter contact number",digit:"only numeric digit is allow"}, 
    email: {required: "Please enter email id",email:"please enter correct email address"},
    pan: {required: "Please enter pan"},
    gst: {required: "Please enter gst"},
    address: {required: "Please enter address"},
    state_id: {required: "Please select state"}, 
    pincode: {required: "Please enter pincode",digit:"only numeric digit is allow"}, 
    contact_person:{required: "Please enter contact person"},
    bdtc_biogas_training_certificate_no: {required: "Please enter bdtc biogas training certificate no"},
    bdtc_biogas_training_certificate: {required: "Please upload bdtc biogas training certificate"},
    incorporation_certificate: {required: "Please upload incorporation  certificate"},
    installation_experiance: {required: "Please enter contact number",digit:"only numeric digit is allow"}, 
    total_biogas_plant_installed: {required: "Please enter contact number",digit:"only numeric digit is allow"}, 
    experience_certificate: {required: "Please upload bdtc biogas training certificate no"},
    installer_bear_smart_phone: {required: "Please select installer bear smart phone"},
    installer_registered_sandes_app: {required: "Please select installer registered sandes app"},
     },
    submitHandler: function(form) {

       


      form.submit();
    }
    });
 });
</script>
<script type="text/javascript">
   $(document).ready(function(){
            $(".js-select2").select2({
            closeOnSelect : false,
            placeholder : " Select State",
            allowHtml: true,
            allowClear: true,
            tags: true 
        });

                function iformat(icon, badge,) {
                    var originalOption = icon.element;
                    var originalOptionBadge = $(originalOption).data('badge');
                 
                    return $('<span><i class="fa ' + $(originalOption).data('icon') + '"></i> ' + icon.text + '<span class="badge">' + originalOptionBadge + '</span></span>');
                }
});
</script>
<script>
//     $( '#district_id' ).select2( {
//     theme: "bootstrap-5",
//     width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
//     placeholder: $( this ).data( 'placeholder' ),
//     closeOnSelect: false,
// } );
    </script>

<script>
$(document).ready(function () {
    function validateFileInput($input) {
        const file = $input[0].files[0];
        const inputId = $input.attr('id'); 
        const errorId = inputId + '_error'; // Use consistent naming
        const $errorEl = $('#' + errorId);

        $errorEl.text(''); // Clear previous error

        if (file) {
            const filename = file.name;
            const lowerFilename = filename.toLowerCase();

            // Count how many dots exist in the filename
            const dotCount = (lowerFilename.match(/\./g) || []).length;

            // Get actual extension
            const extension = lowerFilename.substring(lowerFilename.lastIndexOf('.') + 1);

            // Disallow files with more than 1 dot (e.g., file.jpg.php, file.jpg.jpg)
            if (dotCount > 1) {
                $errorEl.text('Files with multiple extensions (e.g., .jpg.php, .docx.exe) are not allowed.');
                $(this).val('');
            }
            // Additional check (optional): disallow dangerous extensions
            else if (['php', 'exe', 'sh', 'bat', 'js'].includes(extension)) {
                $errorEl.text('This file type is not allowed.');
                $(this).val('');
            }
        }
    }

    // Bind change handler to specific input fields
    $('#bdtc_biogas_training_certificate, #incorporation_certificate, #experience_certificate').on('change', function () {
        validateFileInput($(this));
    });
});
</script>

<script>
$(document).ready(function () {
    const maxLengths = {
        email: 100,
        name: 50,
        phone: 15,
        username: 30,
        website: 100,
        short_info: 150,
        address: 200,
        pan: 10,
        gst: 15,
        pincode: 6,
        bdtc_biogas_training_certificate_no: 30,
        installation_experiance: 2,
        total_biogas_plant_installed: 5,
        company_reg_no: 30,
        bank_user_name: 100,
        bank_name: 100,
        branch_address: 150,
        bank_account_no: 20,
        ifsc_code: 11
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
        name: /^[a-zA-Z\s'-]*$/,
        phone: /^[0-9+]*$/,
        username: /^[a-zA-Z0-9_-]*$/,
        website: /^[a-zA-Z0-9.:/?&=_-]*$/,
        short_info: /^[a-zA-Z0-9 .,;:()'"!?-]*$/,
        address: /^[a-zA-Z0-9\s.,#:/()-]*$/,
        pan: /^[A-Z0-9]*$/,
        gst: /^[A-Z0-9]*$/,
        pincode: /^[0-9]*$/,
        bdtc_biogas_training_certificate_no: /^[a-zA-Z0-9/-]*$/,
        installation_experiance: /^[0-9]*$/,
        total_biogas_plant_installed: /^[0-9]*$/,
        company_reg_no: /^[a-zA-Z0-9/-]*$/,
        bank_user_name: /^[a-zA-Z\s.]*$/,
        bank_name: /^[a-zA-Z\s.]*$/,
        branch_address: /^[a-zA-Z0-9\s.,/-]*$/,
        bank_account_no: /^[0-9]*$/,
        ifsc_code: /^[A-Z0-9]*$/
    };

    const fields = Object.keys(maxLengths);

    fields.forEach(function (field) {
        const $input = $('#' + field);
        const $errorEl = $('#' + field + '_error');

        // Keypress restriction
        $input.on('keypress', function (e) {
            const char = String.fromCharCode(e.which);
            if (!patterns[field].test(char)) {
                e.preventDefault();
            }
        });

        // Paste restriction
        $input.on('paste', function (e) {
            const pasteData = e.originalEvent.clipboardData.getData('text');
            if (!patterns[field].test(pasteData) || pasteData.length > maxLengths[field]) {
                e.preventDefault();
                if ($errorEl.length) {
                    $errorEl.text('Pasted content contains invalid characters or is too long.');
                }
            }
        });

        // Blur/change validation
        $input.on('blur change', function () {
            const val = $input.val().trim();
            if ($errorEl.length) $errorEl.text('');

            if (val.length > maxLengths[field]) {
                $errorEl.text('Input is too long.');
            } else if (!patterns[field].test(val)) {
                $errorEl.text('Invalid characters used.');
            }

            // Extra email-specific validation
            if (field === 'email') {
                const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!emailPattern.test(val)) {
                    $errorEl.text('Please enter a valid email address.');
                } else if (val.includes('..') || val.split('@').length !== 2) {
                    $errorEl.text('Invalid email format.');
                }
            }
        });
    });
});
</script>

@endpush

