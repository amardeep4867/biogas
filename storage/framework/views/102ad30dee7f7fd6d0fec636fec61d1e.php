<?php $__env->startSection('content'); ?>
<section class="bio_login_section">
    <div class="container">
        <div class="row pt-5 pb-5">
           <!--   <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> -->
            <div class="col-lg-1 col-md-1"></div>
            <div class="col-lg-10 col-md-10 biogas_login_form mt-5 mb-5">                
                <div class="row">
                    <div class="col-lg-7 col-md-6 left_blk">
                        <div class="user_pswrd_icn sandesh_app"><a href="<?php echo e(url('sandeshapp')); ?>" target="_blank"><img src="<?php echo e(URL::asset('public/images/sandes_app_img.png')); ?>" class="img-fluid"></a></div>
                    </div>
                    <div class="col-lg-5 col-md-6 right_blk pt-4 pb-5">
                        
                        <?php if(session()->has('message')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session()->get('message')); ?>

                        </div>
                        <?php endif; ?>
                        <h2 style="text-align: center;font-weight: 600;"class="login_rightsidespace">Beneficiary Login</h2>
                        <span id="msg" style="color:green"></span>
                        <form id="formLogin" action="<?php echo e(route('login')); ?>" method="POST" autocomplete="off">
                            <?php echo e(csrf_field()); ?>

                            <div class="mb-4 mt-3">
                                <div class="input-group mb-3 input-group-lg">
                                    <input placeholder="Mobile number" type="number" id="number" name="contact_number"
                                        class="form-control" readonly="readonly" required value="<?php echo e(session()->get('mobile_number')??old('contact_number')); ?>" autocomplete="off" min="0" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10"  pattern="[1-9]{1}[0-9]{9}">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="input-group mb-3 input-group-lg" id="otpText">
                                    <input placeholder="Use capslock to enter OTP" name="otp" id="enterOTP" required type="text"
                                        class="form-control" maxlength="10" autocomplete="off">
                                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                </div>
                                 <!--<span class="resend" style="color:blue;cursor:pointer; display:none;"  onclick="resendOtp(<?php echo e(session()->get('mobile_number')); ?>)">Resend OTP</span>
                            <p id="otpfirst"> OTP expire in <span id="countdowntimer">60 </span> Seconds</p>-->
                            </div>
                            <div>
                <?php if(count($errors)): ?>
                <div class="alert alert-danger alert-validations text-center">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="fs12"><?php echo e($error); ?></span><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>                     
                            <?php if(!env('DEV_ENVIRONMENT')): ?>
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12">
                                    <?php echo captcha_img('flat'); ?>
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh"
                                        aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control " name="captcha"
                                        placeholder="Captcha" required>
                                </div>
                            </div>
                            <?php else: ?>
                            <span class="req fs12 d-flex justify-content-center">Application is in DEV MODE, captcha disabled</span>
                            <?php endif; ?>
                            <div class="d-grid">
                                <button type="submit" id="submitted"
                                    class="btn btn-success btn-lg">Login</button>
                            </div>
                            <input type="hidden" name="user_type" value="BENEFICIARY">
                        </form>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-3"></div> -->
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
 <script src="<?php echo e(URL::asset('public/assets/js/jquery.min.js')); ?>"></script>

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


$(document).ready(function(){
$("#login").click(function(e){
    e.preventDefault();
    var password=$('#password').val();   
        $.ajax({
            type: 'get',
            url: baseUrl + '/ajax/clear-text-password/',
            data:{'password':password},
            success: function(data) { 
                $('#password').val(data); 
               
              $("#formLogin").submit(); 
            }
        });
  });
  });
</script>
<script type="text/javascript">
    function resendOtp(mobile_no){
if (mobile_no) {
	$('.resend').css('display','none');
       $.ajax({
            type : 'GET',
           url: baseUrl + '/send-otp/',
            headers: {
                'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content'),
            },
             data:{'mobile_no':mobile_no},
            // contentType: false,
            // processData: false,
            dataType: 'json',
            success: function(data) { 
                if (data.status == 'success') {
                    alert(data.massage);
					timeleft=60;
                  var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;
	if(timeleft==0)
	{
		$('.resend').css('display','block');
	}
    if(timeleft <= 0)
        clearInterval(downloadTimer);
    },1000);    
                } 
            }
        });
    }
}
 var timeleft = 60;
    var downloadTimer = setInterval(function(){
    timeleft--;
    document.getElementById("countdowntimer").textContent = timeleft;
	if(timeleft==0)
	{
		$('.resend').css('display','block');
	}
	
    if(timeleft <= 0)
        clearInterval(downloadTimer);
    },1000);   
</script>

<script>
  $(document).ready(function () {
    const maxLengths = {
        enterOTP: 10,
    };

    const patterns = {
        enterOTP: /^[A-Z0-9]+$/,
       
    };

    const fields = ['enterOTP'];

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

        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('styles'); ?>
<style>
label.error {
    bottom: initial;
    right: 0px;
    top: 35px;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.masters.home', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/userLogInOtp.blade.php ENDPATH**/ ?>