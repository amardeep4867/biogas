<?php $__env->startSection('content'); ?>
<section class="bio_login_section">
    <div class="container">
        
        <div class="row pt-5 pb-5"> 
            <div class="col-lg-1 col-md-1"></div>

            <div class=" col-lg-10 col-md-10 biogas_login_form mt-5 mb-5">
                <div class="row">

                    <div class="col-lg-7 col-md-6 left_blk">
                         <div class="user_pswrd_icn sandesh_app"><a href="<?php echo e(url('sandeshapp')); ?>" target="_blank"><img src="<?php echo e(URL::asset('public/images/sandes_app_img.png')); ?>" class="img-fluid"></a></div>
                    </div>
                    <div class="col-lg-5 col-md-6 right_blk pt-4 pb-5">
                        <h2 style="text-align: center;
            font-weight: 600;" class="login_rightsidespace">SNA Login</h2>
                        <form id="formLogin" action="<?php echo e(route('login')); ?>" method="POST" autocomplete="off">
                            <?php echo e(csrf_field()); ?>

                            <div class="mb-4 mt-3">
                                <div class="input-group mb-3 input-group-lg">
                                    <input placeholder="Login Email OR Username" name="email" id="email" type="text" class="form-control" maxlength="100" autocomplete="off" required>
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                </div>
                                <div id="email_error" style="color: red"></div>
                            </div>
                            <div class="mb-4">

                                <div class="input-group mb-3 input-group-lg">

                                    <input placeholder="Password" name="password" id="password" type="password" class="form-control" autocomplete="off" required>
                                    
                                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                                </div>
                            </div>
                            <div class="mb-4">

                                <input type="hidden" name="user_type"  value="STATEIMPLEMENTINGAGENCY">
                            </div>
                            <div class="clearfix"></div>
            <div>
                <?php if(count($errors)): ?>
                <div class="alert alert-danger alert-validations text-center">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="fs12"><?php echo e($error); ?></span><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
                  <?php if(Session::has('fail')): ?>
                <div class="alert alert-danger alert-validations text-center">
              
                <span class="fs12"><?php echo e(Session::get('fail')); ?></span><br>
               
                 </div>
                  <?php endif; ?>
            </div>
                             <?php if(!env('DEV_ENVIRONMENT')): ?>  
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12"> 
                                <?php echo captcha_img('flat'); ?> 
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh" aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control required" name="captcha"
                                        placeholder="Captcha">
                                </div>
                            </div>
                            <?php else: ?>
                            <span class="req fs12">Application is in DEV MODE, captcha disabled</span>
                            <?php endif; ?>
                            <div class="d-grid">
                                <button type=""  id="login"  class="btn btn-success btn-lg">Login</button>
                            </div>
                            <div class="pt-3" style="text-align:center;"> <a href="<?php echo e(route('reset.password')); ?>">Forgot
                                    your password?</a></div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-3"></div> -->
        </div>
    </div>
</section>
<?php
Session::put('random_session_id1',time().rand('10000', '99999'));
Session::put('random_session_id2',rand());
?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
  <script src="<?php echo e(asset('public/assets/js/main.js')); ?>"></script>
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
  $('#password').bind("cut copy paste",function(e) {
      e.preventDefault();
  });

  const maxLength = 100; // Safe limit for email

    // Block disallowed characters while typing
    $('#email').on('keypress', function (e) {
        const allowedChars = /^[a-zA-Z0-9@._-]$/;
        const char = String.fromCharCode(e.which);
        if (!allowedChars.test(char)) {
            e.preventDefault(); // Disallow invalid characters
        }
    });

    // Also block pasting malicious input (like long strings or code)
    $('#email').on('paste', function (e) {
        const pasteData = e.originalEvent.clipboardData.getData('text');
        const allowedChars = /^[a-zA-Z0-9@._-]+$/;

        // If pasted data contains invalid characters or is too long
        if (!allowedChars.test(pasteData) || pasteData.length > maxLength) {
            e.preventDefault();
            $('#email_error').text('Pasted content contains invalid characters or is too long.');
        }
    });

    // Validate on blur/change
    function validateEmailInput($input) {
        const email = $input.val().trim();
        const $errorEl = $('#email_error');
        $errorEl.text('');

        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if (email.length > maxLength) {
            $errorEl.text('Email address is too long.');
        } 
        // else if (!emailPattern.test(email)) {
        //     $errorEl.text('Please enter a valid email address.');
        // } 
        // else if (email.includes('..') || email.split('@').length !== 2) {
        //     $errorEl.text('Invalid format: avoid ".." or multiple "@".');
        // }
    }

    $('#email').on('blur change', function () {
        validateEmailInput($(this));
    });

});
</script>
<script src="<?php echo e(asset('public/js/crypto-js.min.js')); ?>"></script>
<script src="<?php echo e(asset('public/js/aes.min.js')); ?>"></script>
<script type="text/javascript">
       

        document.querySelector('#formLogin').addEventListener('submit', (e) => {
        e.preventDefault();
        var id = document.getElementById("email");      
        var pwd = document.getElementById("password");
        var id1 = <?php echo e(Session::get('random_session_id2')); ?>+id.value+<?php echo e(Session::get('random_session_id1')); ?>;
        var pwd1 = <?php echo e(Session::get('random_session_id2')); ?>+pwd.value+<?php echo e(Session::get('random_session_id1')); ?>;

        var key = CryptoJS.enc.Hex.parse("0123456789abcdef0123456789abcdef");
        var iv =  CryptoJS.enc.Hex.parse("abcdef9876543210abcdef9876543210");


        var encId = CryptoJS.AES.encrypt(id1, key, {iv,padding: CryptoJS.pad.ZeroPadding,});
        var encPwd = CryptoJS.AES.encrypt(pwd1, key, {iv,padding: CryptoJS.pad.ZeroPadding,});
        id.value = encId.toString();
        pwd.value = encPwd.toString();
        var loginForm = document.getElementById("formLogin");
        loginForm.submit();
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

<?php echo $__env->make('layouts.masters.home', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/sna-login.blade.php ENDPATH**/ ?>