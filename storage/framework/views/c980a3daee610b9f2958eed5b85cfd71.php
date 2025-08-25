<?php $__env->startSection('content'); ?>
<section class="bio_login_section">
    <div class="container">
        <div class="row pt-5 pb-5">
            <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="col-lg-1 col-md-1"></div>
            <div class="col-lg-10 col-md-10 biogas_login_form mt-5 mb-5">                
                <div class="row">
                    <div class="col-lg-7 col-md-6 left_blk">
                        <div class="user_pswrd_icn sandesh_app"><a href="<?php echo e(url('sandeshapp')); ?>" target="_blank"><img src="<?php echo e(URL::asset('public/images/sandes_app_img.png')); ?>" class="img-fluid"></a></div>
                    </div>
                    <div class="col-lg-5 col-md-6 right_blk pt-4 pb-5">
                        
                        <?php if(session()->has('message')): ?>
                        <div class="alert alert-danger">
                            <?php echo e(session()->get('message')); ?>

                        </div>
                        <?php endif; ?>
                        <h2 style="text-align: center;font-weight: 600;" class="login_rightsidespace">Beneficiary Login</h2>
                        <span id="msg" style="color:green"></span>
                      
                        <form id="formLogin" action="<?php echo e(URL::to('/log-in')); ?>" method="POST" autocomplete="off">
                           
                            <?php echo e(csrf_field()); ?>

                            <div class="mb-4 mt-3">
                                <div class="input-group mb-3 input-group-lg">
                                    <input placeholder="Mobile number" type="number" id="number" name="contact_number"
                                        class="form-control" required autocomplete="off" min="0" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" value="<?php echo e(old('contact_number')); ?>"  pattern="[1-9]{1}[0-9]{9}">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                </div>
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
                                    <input type="text" id="captcha-input" class="form-control" name="captcha"
                                        placeholder="Captcha" required>
                                </div>
                            </div>
                            <?php else: ?>
                            <span class="req fs12 d-flex justify-content-center">Application is in DEV MODE, captcha disabled</span>
                            <?php endif; ?>          
                            <div class="d-grid">
                                <button type="submit" id="submitted"
                                    class="btn btn-success btn-lg">Send OTP</button>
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
<?php echo $__env->make('layouts.masters.home', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/userLogIn.blade.php ENDPATH**/ ?>