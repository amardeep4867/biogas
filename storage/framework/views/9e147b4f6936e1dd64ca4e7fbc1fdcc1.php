<!DOCTYPE html>
<html>
<?php echo $__env->make('layouts.partials.backend._head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<body class="hold-transition skin-black-light sidebar-mini" onload="startTime()">
    <div class="wrapper">
        <div id="loader" class="overlay">
            <div class="overlay__inner">
                <div class="overlay__content">
                    <span class="spinner"></span>
                    <div class="clearfix mb-15"></div>
                    <span class="colorWhite">Processing, Please wait</span>
                </div>
            </div>
        </div>
        <?php echo $__env->make('layouts.partials.backend._header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('layouts.partials.backend._sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    
                    <?php echo $__env->yieldContent('button'); ?>
                </h1>
            </section>
            <section class="content">
                <main id="main" class="main">

                    
                    <a href="<?php echo e(url()->previous()); ?>" class="btn btn-info">
                        <span class="btn-icon-wrapper pr-2 opacity-7">
                            <i class="fa fa-arrow-left"></i>
                        </span> 
                    </a>
                    

                    <?php echo $__env->yieldContent('content'); ?>
                    <nav class="navbar navbar-expand-sm bg-dark navbar-dark fixed-bottom footer_nav">
                        <div class="container-fluid d-flex justify-content-center">
                            <div class="copyright-content d-flex align-items-center justify-content-center">
                                <img class="footer_nic_logo" src="<?php echo e(asset('public/assets/img/iconic_logo_v2.png')); ?>">
                                <div> Portal Content Managed by <strong> <a
                                            title="GoI, External Link that opens in a new window"
                                            href="https://mnre.gov.in"><strong>Ministry of New and Renewable
                                                Energy</strong></a></strong>
                                    <br><span>Designed, Developed and Hosted by <a
                                            title="NIC, External Link that opens in a new window"
                                            href="https://www.nic.in"><strong class="highlight_text_blue">National
                                                Informatics Centre (NIC)</strong></a></span>
                                </div>



                            </div>
                        </div>
                    </nav>
                </main>
            </section>
        </div>
        <?php echo $__env->make('layouts.partials.backend._modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('layouts.partials.modals.association', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('layouts.partials.modals.systemApprove', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('layouts.partials.backend._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
           <script src=" <?php echo e(asset('public/assets/js/main.js')); ?>"></script>
    </div>
</body>

</html><?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/layouts/masters/backend.blade.php ENDPATH**/ ?>