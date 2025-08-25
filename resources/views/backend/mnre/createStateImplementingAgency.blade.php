@extends('layouts.masters.backend')
@include('layouts.partials.backend._select2')
@section('content')
@section('title', 'State Implementing Agency')
@php $editable = empty($editable) ? '' : $editable; @endphp
<div class="">
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
    <form action="{{URL::to('mnre/create-state-implementing-agency')}}" id="createStateIMplementingAgencyForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="box-header with-border">
                </div>
                <div class="box-body">
                    <div class="row">
                        
                        <div class="col-md-4 pb-3" >
                            <div class="form-group">
                                <label for="name">{{ __('State / National Level Biogas Programme Implementing Agency/ Department') }} <span class="error">*</span></label>
                                <input type="text" {{$editable ?? ''}} class="form-control" required id="name" name="name" value="{{$stateImplementingAgencyUser['name'] ?? ''}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3" >
                            <div class="form-group">
                                <label for="nodal">{{ __('Are you a Nodal Agency ?') }} <span class="error">*</span></label>
                                <select class="form-control" required name="nodal" {{$editable ?? ''}}>
                                    <option value="" selected disabled>Select Nodal</option>
                                    <option value="1" @if('1' == ($stateImplementingAgencyUser['nodal'] ?? '')) selected @endif>Yes</option>
                                    <option value="0" @if('0' == ($stateImplementingAgencyUser['nodal'] ?? '')) selected @endif>No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 pb-3" >
                            <div class="form-group state_fltr">
                                <label for="user_id">{{ __('State') }} <span class="error">*</span></label>
                                <select  id="state_id" multiple="multiple" name='state_id[]' class="form-control js-select2" required   {{$editable ?? ''}}>
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{$state->code}}" @if(isset($siaStates) && in_array($state->code,$siaStates)) selected @endif>{{$state->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group pb-3">
                        <label for="address">{{ __('Address') }} <span class="error">*</span></label>
                        <textarea {{$editable ?? ''}} row="3" class="form-control" required id="address" name="address" maxlength="350" autocomplete="off">{{$stateImplementingAgencyUser['address'] ?? ''}}</textarea>
                    </div>
                    <div class="row">
                        <!-- <div class="col-md-4 pb-3 filter_states" >
                            <div class="form-group">
                                <label for="user_id">{{ __('District') }}</label>
                                <select class="form-control select2" id="district_id" name="district_id" {{$editable ?? ''}}>
                                    <option value="" selected disabled>Select District</option>
                                    @if(isset($stateImplementingAgencyUser['district_id']))
                                     @foreach ($districts as $district)
                                        <option value="{{$district->code}}" @if($district->code == ($stateImplementingAgencyUser['district_id'] ?? '')) selected @endif>{{$district->name}}</option>
                                    @endforeach
                                     <option value="0"  @if('0' == ($stateImplementingAgencyUser['district_id'] ?? '')) selected @endif>N/A</option>
                                    @endif
                                </select>
                            </div>
                        </div> -->
                       <!--  <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="pincode">{{ __('Pincode') }} <span class="error">*</span></label>
                                <input type="text" {{$editable ?? ''}} class="form-control" required maxlength="6" minlength="6" name="pincode" value="{{$stateImplementingAgencyUser['pincode'] ?? ''}}">
                            </div>
                        </div> -->
                    </div>
                </div>
                <div class="box-header with-border">
                    <h3 class="box-title">Contact Details</h3>
                </div>
                <div class="box-body col-md-12 inner_table_form mb-3">
                    <div class="row">
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="contact_person">{{ __('Name of Contact Person') }} <span class="error">*</span></label>
                                <input type="text" {{$editable ?? ''}} class="form-control required" id="contact_person" name="contact_person" value="{{$stateImplementingAgencyUser['contact_person'] ?? ''}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Contact Number') }} <span class="error">*</span></label>
                                <input type="text" {{$editable ?? ''}} class="form-control number" required maxlength="10" minlength="10" id="phone" name="phone" value="{{$stateImplementingAgencyUser['phone'] ?? ''}}" autocomplete="off"> 
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="email">{{ __('Email') }} <span class="error">*</span></label>
                                <input type="email" {{$editable ?? ''}} class="form-control" required id="email" name="email" value="{{$stateImplementingAgencyUser['email'] ?? ''}}" maxlength="70" autocomplete="off">
                            </div>
                        </div>
                         <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="email">{{ __('Username') }} <span class="error">*</span></label>
                                <input type="text" {{$editable ?? ''}} class="form-control" id="username" name="username" value="{{$stateImplementingAgencyUser['username'] ?? ''}}" maxlength="50" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="website">{{ __('Agency Website') }}</label>
                                <input type="text" {{$editable ?? ''}} class="form-control" id="website" name="website" value="{{$stateImplementingAgencyUser['website'] ?? ''}}" maxlength="100" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="logo">{{ __('Logo of the Agency') }}</label>
                                <input type="file" {{$editable ?? ''}} class="form-control" id="fileInput" name="logo" accept=".jpg,.jpeg,.png,.gif">
                                <div id="error" style="color: red;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="short_info">{{ __('Short description') }}</label>
                        <textarea class="form-control" {{$editable ?? ''}} id="short_info" name="short_info" cols="30" rows="4" placeholder="Write here..." maxlength="400" autocomplete="off">{{$stateImplementingAgencyUser['short_info'] ?? ''}}</textarea>
                    </div>
                </div>
                @isset($stateImplementingAgencyUser['id'])
                    <input type="hidden" name="id" value="{{$stateImplementingAgencyUser['id'] ?? ''}}">
                @endisset
                @if($editable != 'disabled')
                <div class="box-footer" style="text-align:right">
                    <input type="submit" class="btn btn-primary  pull-right" value="Submit">
                </div>
                @endif
            </form>
        </div>
    </div>
</div>



@endsection
@push('backend-js')
<script type="text/javascript">
   $(document).ready(function(){
            $(".js-select2").select2({
            closeOnSelect : false,
            placeholder : "Select State",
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
$(document).ready(function () {
    $('#fileInput').on('change', function () {
        const file = this.files[0];
        const $errorEl = $('#error');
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
    });
});
</script>

<script>
  $(document).ready(function () {
    const maxLengths = {
        email: 100,
        name: 100,
        contact_person: 100,
        phone: 15,
        username: 30,
        website: 100,
        short_info: 150,
        address: 200 // Add your limit here
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
        name: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        contact_person: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        phone: /^[0-9+]*$/,                         // Digits and +
        username: /^[a-zA-Z0-9_-]*$/,               // Alphanumerics, underscores, hyphens
        website: /^[a-zA-Z0-9.:/?&=_-]*$/,          // Basic URL-safe characters
        short_info: /^[a-zA-Z0-9 .,;:()'"!?-]*$/,   // Common sentence punctuation
        address: /^[a-zA-Z0-9\s.,#:/()-]*$/         // Letters, digits, punctuation, space
    };

    const fields = ['email', 'name', 'contact_person', 'phone', 'username', 'website', 'short_info', 'address'];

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

<script>
    jQuery.validator.addMethod("lettersonly", function(value, element) {
    return this.optional(element) || /^[a-zA-Z.() ]*$/.test(value);
}, "Please enter only letters");
$("#createStateIMplementingAgencyForm1").validate({    
     rules: {    
   
    name: {required: true,lettersonly: true },
    nodal: {required: true},
    address: {required: true},
    state_id: {required: true},
   
    pincode:{required:true,minlength:6, maxlength:6,digit: true},
    contact_person:{required: true,lettersonly: true },
    email:{required:true,email:true},
    phone:{required:true,minlength:10, maxlength:10,digit: true},
    username:{required:true,lettersonly: true},   
    },
    messages: {
   
    name: {required: "Please enter agency name"}, 
    nodal: {required: "Please select nodal agency"},
    address: {required: "Please enter address"},
    state_id: {required: "Please select state"}, 
    pincode: {required: "Please enter contact number",digit:"only numeric digit is allow"}, 
    contact_person:{required: "Please enter contact person"}, 
    email: {required: "Please enter email id",email:"please enter correct email address"},
    phone: {required: "Please enter contact number",digit:"only numeric digit is allow"}, 
    username: {required: "Please enter username",digit:"only numeric digit is allow"},   
     },
    submitHandler: function(form) {
      submit();
    }
    });
</script>
@endpush
