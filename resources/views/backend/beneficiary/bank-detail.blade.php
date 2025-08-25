@extends('layouts.masters.backend')
@section('content')
@section('title', 'Edit Profile')
<style>
    .error{color:red}
</style>
<div class="row">
    <div class="col-md-4"></div>
    <div class="col-md-4 main_table_form mt-5">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                <p style="text-align: center; color:#000000; font-size:30px;">Bank Detail</p>
                <form id="editProfileForm" action="{{URL::to('/beneficiary/bank-detail')}}" method="POST" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('Account Holder Name') }}</label>
                                <input type="text" class="form-control @error('bank_user_name') is-invalid @enderror" name="bank_user_name" id="bank_user_name" value="{{$bankDetail->bank_user_name??''}}" * required maxlength="100" autocomplete="off">
                                    @error('bank_user_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror 

                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('Bank Name') }}</label>
                                <input type="text" class="form-control @error('bank_name') is-invalid @enderror" name="bank_name" id="bank_name" value="{{$bankDetail->bank_name??''}}" maxlength="350" autocomplete="off" required >
                                @error('bank_name')
                                    <div class="invalid-feedback">{{$message}} </div>
                                @enderror
                                
                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('Branch Address') }} </label>
                                <input type="text" class="form-control @error('branch_address') is-invalid @enderror" name="branch_address" id="branch_address" value="{{$bankDetail->branch_address??''}}" maxlength="350" autocomplete="off" required>
                                @error('branch_address')
                                <div class="invalid-feedback">{{$message}} </div>
                                @enderror
                            </div>
                        </div>
                        @php
                            $maskedAccountNo = '';
                            if (!empty($bankDetail->bank_account_no)) {
                                $maskedAccountNo = str_repeat('*', strlen($bankDetail->bank_account_no) - 4) . substr($bankDetail->bank_account_no, -4);
                            }
                        @endphp
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('Bank Account No. to be used for disbursal of Turnkey fee') }}</label>
                                <input type="text" class="form-control @error('bank_account_no') is-invalid  @enderror"
                                name="bank_account_no"
                                id="bank_account_no"
                                value="{{ $maskedAccountNo }}"
                                required maxlength="20"
                                autocomplete="off">
                                @error('bank_account_no')
                                    <div class="invalid-feedback">{{$message}}<div>
                                @enderror
                            </div>
                        </div> 
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('Whether the Account seeded to Aadhar') }}</label>
                                <input type="radio" name="account_seeded_to_aadhar" @if(isset($bankDetail->account_seeded_to_aadhar) && $bankDetail->account_seeded_to_aadhar=='Yes') checked @endif value="Yes"> Yes
                               <input type="radio" name="account_seeded_to_aadhar" @if(isset($bankDetail->account_seeded_to_aadhar) && $bankDetail->account_seeded_to_aadhar=='No') checked @endif value="No"> No
                               
                            </div>
                        </div> 
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('IFSC Code of Bank') }}</label>
                                <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror" name="ifsc_code" id="ifsc_code" value="{{$bankDetail->ifsc_code??''}}" maxlength="20" autocomplete="off" required>
                                @error('ifsc_code')
                                    <div class="invalid-feedback">{{$message}} </div>
                                @enderror
                            </div>
                        </div>
                        {{-- <div class="col-md-12 pt-3"> --}}
                            {{-- <div class="form-group">
                                <label for="user_code">{{ __('MICR code') }}</label>
                                <input type="text" class="form-control" name="micr_code" id="micr_code" value="{{$bankDetail->micr_code??''}}">
                                
                            </div> --}}
                        {{-- </div>  --}}
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="acceptCheckbox">
                            <label class="form-check-label fw-semibold" for="acceptCheckbox">
                               Please confirm aadhar linked user bank account is mandatory for CFA disbursal
                            </label>
                        </div>
                    </div>
                   
                    <div class="text-center pt-3">
                        <input type="submit" id="proceedBtn" class="mt-1 btn btn-primary" value="Update" disabled>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('backend-js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script src="{{asset('public/js/custom.js')}}"></script>
   
<script>
$(document).ready(function () {

    // Clear masked value on focus
    $('#bank_account_no').on('focus', function () {
        if ($(this).val().includes('*')) {
            $(this).val('');
        }
    });
        // console.log(Session::get('random_session_id2'));
    // jQuery validation with AES encryption
    if ($("#editProfileForm").length > 0) {
        $("#editProfileForm").validate({
            rules: {
                bank_user_name: { required: true, maxlength: 100 },
                bank_name: { required: true, maxlength: 200 },
                branch_address: { required: true, maxlength: 150 },
                bank_account_no: { required: true, maxlength: 20 },
                ifsc_code: { required: true, maxlength: 20 }
            },
            messages: {
                bank_user_name: { required: "Please enter account holder name" },
                bank_name: { required: "Please enter bank name" },
                branch_address: { required: "Please enter branch address" },
                bank_account_no: { required: "Please enter account number" },
                ifsc_code: { required: "Please enter IFSC code" }
            },
            submitHandler: function (form) {
                var accountField = $('#bank_account_no');
                var originalAccountNumber = accountField.val();

                // Prevent masked value from being submitted
                if (!/^[0-9]{9,20}$/.test(originalAccountNumber)) {
                    alert("Please enter a valid bank account number.");
                    return false;
                }
                
                // console.log(session);
                // alert(session);
                // Session-based salt (Blade syntax)
                var salted = {{ Session::get('random_session_id2') }} + originalAccountNumber + {{ Session::get('random_session_id1') }};

                // console.log(Session::get('random_session_id2'));
                // console.log(salted);
                // alert(salted);
                // AES encryption
                var key = CryptoJS.enc.Hex.parse("0123456789abcdef0123456789abcdef");
                var iv = CryptoJS.enc.Hex.parse("abcdef9876543210abcdef9876543210");
                // alert(key);
                var encrypted = CryptoJS.AES.encrypt(salted, key, {
                   iv,padding: CryptoJS.pad.ZeroPadding,
                });
                // console.log(salted);
                // alert(encrypted);
                accountField.val(encrypted.toString());

                form.submit();
            }
        });
    }
});
</script>
<!-- <script>
    $(function(){
        alert(1);
        $('#editProfileForm').validate();
    });
</script> -->

<script>
$(document).ready(function () {
    const maxLengths = {
        bank_user_name: 100,
        bank_name: 200,
        branch_address: 150,
        bank_account_no: 20,
        ifsc_code: 20
    };

    const patterns = {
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
    // Enable Proceed button only when checkbox is checked
    $('#acceptCheckbox').on('change', function () {
      $('#proceedBtn').prop('disabled', !this.checked);
    });

});
</script>

@endpush


