@extends('layouts.masters.home')
@section('content')
@section('title', 'Feedback Form')
<section class="bio_login_section">
    <div class="container">
        <div class="row pt-5 pb-5">

            <div class="col-lg-3 col-md-2"></div>
            <div class=" col-lg-6 col-md-8 biogas_login_form custmr_feedback_form mt-5 mb-5" >
                <div class="row">

                    <div class="col-lg-12 col-md-12 left_blk right_blk pt-4 pb-5" style="border-radius:25px">

                        <h2 style="text-align: center;
                                font-weight: 600;">Feedback</h2>
                        @include('layouts.partials.backend._flash')
                        <span id="msg" class="text-success"></span>
                        <form id="feedbackForm" name="feedbackForm" action="{{URL::to('feedback')}}" method="post">
                            @csrf
                            <div class="mb-4 mt-3">
                                <div class="input-group  input-group-lg">
                                    <div class="col-xl-12 col-12">
                                        <input placeholder="Name *" name="name" id="name" type="text" class="form-control"
                                        value="{{old('name')}}" maxlength="100" autocomplete="off" required></div> 
                                    <div class="col-xl-12 col-12"><span class="text-danger">{{ $errors->first('name') }}</span></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group  input-group-lg">
                                    <div class="col-xl-12 col-12">
                                        <input placeholder="Contact Number *" name="contact_no" id="contact_no" type="number"
                                        oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                        maxlength="10" class="form-control" id="contact_no"
                                        value="{{old('contact_no')}}" maxlength="10" autocomplete="off" required>
                                    </div>
                                    <div class="col-xl-12 col-12"><span class="text-danger">{{ $errors->first('contact_no') }}</span></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group  input-group-lg">
                                    <div class="col-xl-12 col-12">
                                        <input placeholder="Email ID" name="email" id="email" type="email" class="form-control"
                                        value="{{old('email')}}" maxlength="100" autocomplete="off" required>
                                    </div>
                                    <div class="col-xl-12 col-12"><span class="text-danger">{{ $errors->first('email') }}</span></div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group  input-group-lg">
                                    <div class="col-xl-12 col-12">
                                        <select class="input-group  input-group-lg" id="type" name="type">
                                        <option value="">Select Type</option>
                                        <option value="1" {{old ('type') == 1 ? 'selected' : ''}}>Small Biogas</option>
                                        <option value="2" {{old ('type') == 2 ? 'selected' : ''}}>Medium Biogas Upto 10KW</option>
                                        <option value="3" {{old ('type') == 3 ? 'selected' : ''}}>Medium Biogas Above 10KW</option>
                                    </select></div>
                                    <div class="col-xl-12 col-12">
                                        <span class="text-danger" style="display: block">{{ $errors->first('type') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group  input-group-lg">
                                    <div class="col-xl-12 col-12">
                                        <input class="form-control" id="message" name="message" id="message" value="{{old('message')}}"
                                        placeholder="Write your message" maxlength="500" autocomplete="off" required>
                                    </div>
                                    <div class="col-xl-12 col-12"><span class="text-danger">{{ $errors->first('message') }}</span></div>
                                </div>
                            </div>
                            @if(!env('DEV_ENVIRONMENT'))  
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12"> 
                                <?php echo captcha_img('flat'); ?> 
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh" aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control required" name="captcha"
                                        placeholder="Captcha">
                                    
                                </div>
                                  <div class="col-xl-12 col-12"><span class="text-danger">{{ $errors->first('captcha') }}</span></div>
                            </div>
                            @else
                            <span class="req fs12">Application is in DEV MODE, captcha disabled</span>
                            @endif
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg" id='submit'>Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('styles')
<style>
label.error {
    bottom: initial;
    right: 0px;
    top: 35px;
}
</style>
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script src="{{ URL::asset('public/js/feedback.js') }}"></script>
<script type="text/javascript">
$(function() {
    $('#refresh-captcha').click(function() {
        let captcha_array = $('.captcha > img').attr('src').split('?');
        let new_captcha = captcha_array[0] + '?' + makeid(8);
        $('.captcha > img').attr('src', new_captcha);
    });
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>

<script>
    $(document).ready(function(){
//-- unnecessary input string , special characters validation

    const maxLengths = {
        contact_no: 10,
        message: 800,
        name: 10,
        email: 800,
    };

   const patterns = {
        contact_no: /^[0-9+]*$/,     
        message: /^[a-zA-Z0-9 .,;:()'"!?-]*$/, 
        email: /^[a-zA-Z0-9._@-]+$/,
        name: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens 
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

@endsection
