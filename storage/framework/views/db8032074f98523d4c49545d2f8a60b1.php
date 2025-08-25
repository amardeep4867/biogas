<!DOCTYPE html>
<html>
<head>
    <title>Ministry of New and Renewable Energy,Biogas,Goverment of India for Biogas</title>
    <?php echo $__env->make('layouts.partials.frontend._head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link rel="stylesheet" href="<?php echo e(URL::asset('public/css/style.css')); ?>">
    <?php echo $__env->yieldContent('styles'); ?>
</head>

<body id="home-body" onload="">
    <div>
        <!--Application Header-->
        <?php echo $__env->make('layouts.partials.frontend._header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!--Page Content Main-->
        <section id="content">
            <div id="loader" class="overlay" style="display:none">
                <div class="overlay__inner">
                    <div class="overlay__content">
                        <span class="spinner"></span>
                        <div class="clearfix mb-15"></div>
                        <span class="colorWhite">Processing, Please wait</span>
                    </div>
                </div>
            </div>
            <?php echo $__env->yieldContent('content'); ?>
        </section>
        <?php if(Session::has('msg')): ?>
        <div class="clearfix"></div>
        <?php echo $__env->make('layouts.partials.modals.msgModal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
        <div class="clearfix"></div>
        <!--Footer of Application-->
        <?php echo $__env->make('layouts.partials.frontend._footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <!--Has all the scripts already attached-->
    <?php echo $__env->make('layouts.partials.frontend._base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <!--Custom scripts for particular pages-->
    <?php echo $__env->yieldContent('scripts'); ?>
</body>

</html><?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/layouts/masters/home.blade.php ENDPATH**/ ?>