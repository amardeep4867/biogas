@extends('layouts.masters.backend')
@section('content')
@section('title', 'Edit Profile')
@php

@endphp
<style>
    .error{color:red}
</style>
<div class="row">
    <div class="col-md-3"></div>
    <div class="col-md-6 main_table_form mt-5">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                <p style="text-align: center; color:#000000; font-size:30px;">Create Complain</p>
                <form id="complainForm" action="{{URL::to('/beneficiary/create-complain')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Working Status') }}</strong><span class="error">*</span></label>
                                @foreach($workingStatus as $key=>$working)
                               <input type="radio" name="working_status" {{old('working_status') == $key ? 'checked' : ''}} value="{{$key}}"> {{$working}}
                               @endforeach
                                <span class="text-danger">{{ $errors->first('working_status') }}</span>
                            </div>
                        </div> 
                       <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Complain Reasons') }}</strong><span class="error">*</span></label>
                                 @foreach($complainReasons as $key=>$reasons)
                               <input type="radio" class="complainReasons"  name="complain_reasons" {{old('complain_reasons') == $key ? 'checked' : ''}}  value="{{$key}}"> {{$reasons}}
                               @endforeach
                               <span class="text-danger">{{ $errors->first('complain_reasons') }}</span>
                            </div>
                             <div class="col-md-12 pt-3">
                            <div class="form-group" id="issue_comment">
                                
                            </div>
                        </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Complain type') }}</strong><span class="error">*</span> </label>
                                 @foreach($complainType as $key=>$type)
                               <input type="radio" name="complain_type" value="{{$key}}" {{old('complain_type') == $key ? 'checked' : ''}} > {{$type}}
                               @endforeach  
                               <span class="text-danger">{{ $errors->first('complain_type') }}</span>                              
                            </div>
                        </div>
                        <div class="col-md-6 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Visiting Date') }}</strong><span class="error">*</span></label>
                                <input type="date" placeholder="dd-mm-yyyy" class="form-control" name="site_visit_date" id="site_visit_date" value="{{old('site_visit_date')}}">
                                <span class="text-danger">{{ $errors->first('site_visit_date') }}</span>
                                
                            </div>
                        </div> 
                        <div class="col-md-6 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Visiting Time') }}</strong><span class="error">*</span></label>
                                <input type="time" class="form-control" name="site_visit_time" id="site_visit_time" value="{{old('site_visit_time')}}">
                                <span class="text-danger">{{ $errors->first('site_visit_time') }}</span>
                                
                            </div>
                        </div> 
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Contact No ') }}</strong><span class="error">*</span></label>
                               <input type="text" class="form-control" name="contact_number" id="contact_number" value="{{old('contact_number')}}" maxlength="10" autocomplete="off">
                                <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                               
                            </div>
                        </div> 
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><strong>{{ __('Comments If Any') }}</strong></label>
                                <textarea class="form-control" name="comments" id="comments" maxlength="800" autocomplete="off"></textarea>
                            </div>
                        </div> 
                    </div>
                    <div class="text-center pt-3"><input type="submit" class="mt-1 btn btn-primary" value="Submit"></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('backend-js')
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script src="{{asset('public/js/custom.js')}}"></script>
<script>

if ($("#complainForm1").length > 0) {
$("#complainForm").validate({
  rules: {
    working_status: {required: true},
    complain_reasons: {required: true},
    complain_type: {required: true},
    site_visit_date: {required: true},
    site_visit_time: {required: true},
    contact_number: {required: true},

  },
  messages: {
  working_status: {required: "Please select any one working status"},
  complain_reasons: {required: "Please select any one complain reason"},
  complain_type: {required: "Please select any one complain type"},
  site_visit_date: {required: "Please enter visiting date"},
  site_visit_time: {required: "Please enter visiting time"},
  contact_number: {required: "Please enter contact number"},
  },
  submitHandler: function(form) {
    submit();
  }
  })
}
$(document).ready(function(){
    const complainReasons = document.getElementsByClassName('complainReasons');
   $(".complainReasons").click(function(){
  for (i = 0; i < complainReasons.length; i++) {
                if (complainReasons[i].checked)
                {
                    if(complainReasons[i].value==4)
                    {
                        var html = '<textarea name="issue_comment" class="form-control issue_comment" placeholder="Complain reason comment"></textarea>';
                        $('#issue_comment').html(html);
                    }else{
                        $('.issue_comment').remove();
                    }
                }
            }
   });

   


});
</script>

<script>

$(document).ready(function(){
//-- unnecessary input string , special characters validation

    const maxLengths = {
        contact_number: 10,
        comments: 800,
    };

   const patterns = {
        contact_number: /^[0-9+]*$/,     
        comments: /^[a-zA-Z0-9 .,;:()'"!?-]*$/,     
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


