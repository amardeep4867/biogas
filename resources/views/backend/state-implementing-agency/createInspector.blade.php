@extends('layouts.masters.backend')
@include('layouts.partials.backend._select2')
@section('content')
@section('title', 'Installer')
@php $editable = empty($editable) ? '' : $editable;

 @endphp
<style>
    .error{
        color: red
    }
</style>

<div class="col-md-12 ">
    @include('layouts.partials.backend._flash')
    @if(count($errors))
    <div class="alert alert-danger alert-validations text-center">
        @foreach ($errors->all() as $error)
        <span class="fs12">{{ $error }}</span><br>
        @endforeach
    </div>
    @endif
    <h2>Add Inspector</h2>
    <div class="box box-primary">
        <form action="{{URL::to('/'.Auth::getDefaultDriver().'/create-inspector')}}" id="createInspectorForm" name="createInspectorForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="box-header with-border mt-3">
               
                <a href="{{URL::to('/'.Auth::getDefaultDriver().'/installer-list')}}" class="btn-xs btn btn-info pull-right">Back</a>
            </div>
            <div class="clearfix"></div>
            <div class="main_table_form mt-3">
                <div class="box-body ">
                    <div class="row ">

                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('Name of Official to be designated as Inspector') }}  <span class="error">*</span> </label>
                                    
                                <input type="text" {{$editable ?? ''}} class="form-control" required id="name" name="name"  value="{{$inspector['name'] ?? old('name')}}" maxlength="100" autocomplete="off">
                            </div>
                        </div> 
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('Name of the  Organization/ Deptt') }} <span class="error">*</span></label>
                                   
                                <input type="text" {{$editable ?? ''}} class="form-control" required id="department" name="department"  value="{{$inspector['department'] ?? old('department')}}" maxlength="200" autocomplete="off">
                              
                            </div>
                        </div>  
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('Designation in the organization') }}  <span class="error">*</span>  </label>
                                <input type="text" {{$editable ?? ''}} class="form-control" required id="designation" name="designation"  value="{{$inspector['designation'] ?? old('designation')}}" maxlength="100" autocomplete="off">
                               
                            </div>
                        </div>      

                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Mobile Number') }}<span class="error">*</span></label>
                                
                                <input type="number" required {{$editable ?? ''}} class="form-control mobilenumber" min='0' maxlength="10" minlength="10" name="phone" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"  pattern="[1-9]{1}[0-9]{9}" value="{{$inspector['phone'] ??  old('phone')}}" maxlength="15" autocomplete="off">
                                                           
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="user_id">{{ __('State') }} <span class="error">*</span></label> 
                                <select class="form-control js-select2"  multiple="multiple" required id="state_id" name="state_id[]"  {{$editable ?? ''}}>
                                     <option value="">Select State</option>
                                  @foreach ($states as $state)
                                    @if(in_array($state->code,$siaState))
                                    <option value="{{$state->code}}" @if(isset($inspectorStates) && in_array($state->code,$inspectorStates)) selected @endif {{in_array($state->code, old("state_id") ?: []) ? "selected": ""}} >{{$state->name}}</option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Whether official bear the smart mobile phone') }} <span class="error">*</span> </label>
                                  <input type="radio" name="smart_mobile_phone" value="Yes" @if($inspector['smart_mobile_phone']??''=='Yes') checked @endif required> Yes
                                   <input type="radio" name="smart_mobile_phone"
                                   @if($inspector['smart_mobile_phone']??''=='No') @endif value="No" required> No
                                
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Whether official registered on Sandes app') }}  <span class="error">*</span> </label>
                                  <input type="radio" name="sandes_app" @if($inspector['sandes_app']??''=='Yes') checked @endif value="Yes" required> Yes <input type="radio" name="sandes_app" @if($inspector['sandes_app']??''=='No') checked @endif value="No" required> No
                                
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="email">{{ __('Email ID') }} @if(empty($inspector['id'])) <span class="error">*</span>  @endif </label>                               
                                <input type="email"  class="form-control" required id="email"  name="email" value="{{$inspector['email'] ?? old('email')}}" maxlength="100" autocomplete="off">
                               

                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="email">{{ __('Name of biogas training last attended, any (i.e. Staff Training Course) ') }}</label>
                                <input type="text" class="form-control"  required id="biogas_training_attended" name="biogas_training_attended" value="{{$inspector['biogas_training_attended'] ?? old('biogas_training_attended')}}" maxlength="200" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Whether attended BDTC staff course') }}  <span class="error">*</span></label>
                                  <input type="radio" name="bdtc_staff_course" @if($inspector['bdtc_staff_course']??''=='Yes') checked @endif required value="Yes"> Yes <input type="radio" name="bdtc_staff_course" @if($inspector['bdtc_staff_course']??''=='No') checked @endif required  value="No"> No
                                
                            </div>
                        </div>
                        <div class="col-md-6 pb-3">
                            <div class="form-group">
                                <label for="phone">{{ __('Whether Official is well versed with the Biogas Programme  ') }} <span class="error">*</span></label>
                                  <input type="radio" name="biogas_programee" @if($inspector['biogas_programee']??''=='Yes') checked @endif required value="Yes"> Yes <input type="radio" name="biogas_programee" required @if($inspector['biogas_programee']??''=='No') checked @endif value="No"> No
                                
                                
                            </div>
                        </div>
                        <div class="col-md-4 pb-3">
                            <div class="form-group">
                                <label for="picture">{{ __('ID card of inspector issued by the PIA / Parent Organization/ department') }}  <span class="error">*</span></label>
                               
                                <input type="file" {{$editable ?? ''}} class="form-control" @if(!isset($inspector['id'])) required  @endisset id="id_card" name="picture" accept="image/png, image/jpeg"><br>
                                <div id="error" style="color:red"></div>
                                <span style="color:red;"><i style="font-size: 12px;">Only Accept png & jpeg format and 1MB Size</i></span>
                               @if(isset($inspector['id']))
                                <div class="ptb-10">
                                    <a class="" href="{{URL::to('public/images/inspectors/'.$inspector['inspector_id'].'/picture/'.$inspector['picture'])}}" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>  <h1 class="btn btn-warning">View</h1></a>
                                </div>
                             @endisset
                            </div>
                        </div>
                </div>
                @isset($inspector['id'])
                <input type="hidden" name="id" value="{{$inspector['id'] ?? ''}}">
                @endisset
                @if($editable != 'disabled')
                <div class="box-footer pt-3" style="text-align:center">
                     <input type="reset" class="btn  btn-secondary pull-right" value="Reset">
                    <input type="submit" class="btn  btn-primary pull-right" value="Submit">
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
    <script type="text/javascript">
    $(document).ready(function () {

    $("form[name='createInspectorForm']").validate({
        submitHandler: function (form) { // for demo           
            return true; // for demo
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
        "use strict";
   jQuery.validator.addMethod("lettersonly", function(value, element) {
    return this.optional(element) || /^[a-zA-Z.() ]*$/.test(value);
}, "Please enter only letters");
    $.validator.addMethod('filesize', function (value, element, param) {  
    return this.optional(element) || (element.files[0].size < 1048000)
}, 'File size must be equal or less than 1 MB');
  $("form[name='createInspectorForm']").validate({  
     rules: { 
    name: {required: true,lettersonly: true},   
    department: {required: true},
    designation: {required: true},
    phone:{required:true,minlength:10,maxlength:10,digit: true},
    email:{required:true,email:true},
    smart_mobile_phone: {required: true},
    sandes_app:{required:true},
    biogas_training_attended:{required: true},
    bdtc_staff_course: {required: true},
    biogas_programee: {required: true},
    picture: {required: true},
    },
    messages: {
    name: {required: "Please enter installer name"},
    department: {required: "Please enter Name of the Organization/ Deptt"}, 
    designation: {required: "Please enter Designation in the organization"},
    phone: {required: "Please enter Mobile Number",digit:"only numeric digit is allow"}, 
    email: {required: "Please enter email id",email:"please enter correct email address"}, 
    smart_mobile_phone: {required: "Please check Yes/No"},    
    sandes_app: {required: "Please check Yes/No"}, 
    biogas_training_attended:{required: "Please enter biogas training attended"},
    bdtc_staff_course: {required: "Please check Yes/No"},
    biogas_programee: {required: "Please check Yes/No"},
    picture: {required: "Please upload incorporation  certificate"},    
     },
    submitHandler: function(form) {
      form.submit();
    }
    });
 });
</script>

<script>
$(document).ready(function () {
    $('#id_card').on('change', function () {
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
        department: 200,
        phone: 15,
        designation: 30,
        // website: 100,
        // short_info: 150,
        biogas_training_attended: 200 // Add your limit here
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
        name: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        department: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        phone: /^[0-9+]*$/,                         // Digits and +
        designation: /^[a-zA-Z\s'-]*$/,               // Letters, spaces, apostrophes, hyphens
        // website: /^[a-zA-Z0-9.:/?&=_-]*$/,          // Basic URL-safe characters
        // short_info: /^[a-zA-Z0-9 .,;:()'"!?-]*$/,   // Common sentence punctuation
        biogas_training_attended: /^[a-zA-Z\s'-]*$/,         // Letters, spaces, apostrophes, hyphens
    };

    const fields = ['email', 'name', 'department', 'phone', 'designation', 'biogas_training_attended'];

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

@endpush

