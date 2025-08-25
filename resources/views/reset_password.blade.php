@extends('layouts.masters.home')
@section('content')
<section class="bio_login_section">
  <div class="container">
    <div class="row pt-5 pb-5">
      <div class="col-lg-3 col-md-2"></div>
      <div class=" col-lg-6 col-md-8 biogas_login_form mt-5 mb-5">
          <div class="row">
            <div class="col-lg-5 col-md-5 left_blk"><div class="user_pswrd_icn"><span> <i class="fa-solid fa-key"></i></span></div></div>
          <div class="col-lg-7 col-md-7 right_blk pt-4 pb-5">
            <h2 style="text-align: center;
            font-weight: 600; padding-bottom:15px">Reset Password</h2>
            <div class="text-center">
    
    <div id="loginform" class="">
        @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message') }}
        </div>
        @endif
        @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session()->get('error') }}
        </div>
        @endif
        <form method="POST" action="{{URL::to('reset-user-password')}}">
            @csrf
            <div class="form-group has-feedback col-sm-12 pr-0 pl-0">
                <select name="user_type" class="form-control required form-select  form-select-lg" id="user_type" required>
                    <option value="" >Select User Type</option>
                    <option value="MNRE" @if(old('user_type')=='MNRE') selected @endif>MNRE</option>
                    <option value="STATEIMPLEMENTINGAGENCY" @if(old('user_type')=='STATEIMPLEMENTINGAGENCY') selected @endif>STATE IMPLEMENTING AGENCY</option>
                </select>
            </div>
            <div class="">
                <div class="input-group mb-3 mt-3 input-group-lg">
                  
                  <input placeholder="Login Email" type="email" id="email" class="form-control required" name="email" autocomplete="off" autofocus="" value="{{old('email')}}" maxlength="100" required>
                  <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                </div>
              </div>
              @if(count($errors))
                <div class="alert alert-danger alert-validations text-center">
                    @foreach ($errors->all() as $error)
                    <span class="fs12">{{ $error }}</span><br>
                    @endforeach
                </div>
                @endif
                   @if(Session::has('fail'))
                <div class="alert alert-danger alert-validations text-center">
              
                <span class="fs12">{{ Session::get('fail') }}</span><br>
               
                 </div>
                  @endif
               @if(!env('DEV_ENVIRONMENT'))  
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12"> 
                                <?php echo captcha_img('flat'); ?> 
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh" aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control required" name="captcha"
                                        placeholder="Captcha">
                                </div>
                            </div>
                            @else
                            <span class="req fs12">Application is in DEV MODE, captcha disabled</span>
                            @endif
            
            <div class="d-grid mt-3">
                <button type="submit" class="btn btn-success btn-lg" name="submit" value="submit">Submit</button>
              </div>
            <div class="col-md-12 pt-3">
            <a href="{{URL::to('sandes')}}">Download Sandes App to Receive OTP</a>
            </div>


        </form>
    </div>
</div>
            
          </div>
          </div>
      </div>
      <div class="col-md-3"></div>
    </div>
  </div>
</section>
@endsection
@section('scripts')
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
  $(document).ready(function () {
    const maxLengths = {
        email: 100,
 
        
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
       
    };

    const fields = ['email'];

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
@endsection