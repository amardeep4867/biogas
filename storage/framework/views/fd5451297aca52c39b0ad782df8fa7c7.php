<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Edit Profile'); ?>
<style>
    .error{color:red}
</style>
<div class="row">
    <div class="col-md-4"></div>
    <div class="col-md-4 main_table_form mt-5">
        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="box box-primary">
            <div class="box-body">
                <p style="text-align: center; color:#000000; font-size:30px;">Bank Detail</p>
                <form id="editProfileForm" action="<?php echo e(URL::to('/beneficiary/bank-detail')); ?>" method="POST" autocomplete="off">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><?php echo e(__('Account Holder Name')); ?></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['bank_user_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="bank_user_name" id="bank_user_name" value="<?php echo e($bankDetail->bank_user_name??''); ?>" * required maxlength="100" autocomplete="off">
                                    <?php $__errorArgs = ['bank_user_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> 

                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><?php echo e(__('Bank Name')); ?></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['bank_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="bank_name" id="bank_name" value="<?php echo e($bankDetail->bank_name??''); ?>" maxlength="350" autocomplete="off" required >
                                <?php $__errorArgs = ['bank_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?> </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                
                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><?php echo e(__('Branch Address')); ?> </label>
                                <input type="text" class="form-control <?php $__errorArgs = ['branch_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="branch_address" id="branch_address" value="<?php echo e($bankDetail->branch_address??''); ?>" maxlength="350" autocomplete="off" required>
                                <?php $__errorArgs = ['branch_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?> </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <?php
                            $maskedAccountNo = '';
                            if (!empty($bankDetail->bank_account_no)) {
                                $maskedAccountNo = str_repeat('*', strlen($bankDetail->bank_account_no) - 4) . substr($bankDetail->bank_account_no, -4);
                            }
                        ?>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><?php echo e(__('Bank Account No. to be used for disbursal of Turnkey fee')); ?></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['bank_account_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid  <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                name="bank_account_no"
                                id="bank_account_no"
                                value="<?php echo e($maskedAccountNo); ?>"
                                required maxlength="20"
                                autocomplete="off">
                                <?php $__errorArgs = ['bank_account_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?><div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div> 
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><?php echo e(__('Whether the Account seeded to Aadhar')); ?></label>
                                <input type="radio" name="account_seeded_to_aadhar" <?php if(isset($bankDetail->account_seeded_to_aadhar) && $bankDetail->account_seeded_to_aadhar=='Yes'): ?> checked <?php endif; ?> value="Yes"> Yes
                               <input type="radio" name="account_seeded_to_aadhar" <?php if(isset($bankDetail->account_seeded_to_aadhar) && $bankDetail->account_seeded_to_aadhar=='No'): ?> checked <?php endif; ?> value="No"> No
                               
                            </div>
                        </div> 
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code"><?php echo e(__('IFSC Code of Bank')); ?></label>
                                <input type="text" class="form-control <?php $__errorArgs = ['ifsc_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="ifsc_code" id="ifsc_code" value="<?php echo e($bankDetail->ifsc_code??''); ?>" maxlength="20" autocomplete="off" required>
                                <?php $__errorArgs = ['ifsc_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?> </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        
                            
                        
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
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
   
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
                var salted = <?php echo e(Session::get('random_session_id2')); ?> + originalAccountNumber + <?php echo e(Session::get('random_session_id1')); ?>;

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

<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/beneficiary/bank-detail.blade.php ENDPATH**/ ?>