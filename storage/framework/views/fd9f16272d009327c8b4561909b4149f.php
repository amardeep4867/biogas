<?php if(session('status')): ?>
    <div id="successmsg" class="alert alert-success" role="alert">
        <?php echo e(session('status')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div id="failmsg" class="alert alert-danger" role="alert">
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>
<?php if(session('message')): ?>
    <div id="successmsg" class="alert alert-success" role="alert">
        <?php echo e(session('message')); ?>

    </div>
<?php endif; ?>
<?php if(session('fail')): ?>
    <div id="failmsg" class="alert alert-danger" role="alert">
        <?php echo e(session('fail')); ?>

    </div>
<?php endif; ?>

<script>
	window.setTimeout(function() {
	    $("#successmsg, #failmsg").fadeTo(500, 0).slideUp(500, function(){
	        $(this).remove(); 
	    });
	}, 2000);
</script><?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/layouts/partials/backend/_flash.blade.php ENDPATH**/ ?>