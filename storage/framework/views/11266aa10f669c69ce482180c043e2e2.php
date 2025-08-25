<?php $__env->startSection('content'); ?>
<!-- <div id="home-container" class="container-fluid">
    <div id="home-msg" class="col-sm-8 col-sm-offset-2">
        <h2 class="fs38 title">Welcome to Biogas Application Portal</h2>
        <div class="mt-70"><a href="<?php echo e(url('consumer-interest-form')); ?>" class="btn btn-default btn-interest">REGISTER
                YOUR INTEREST</a></div>
    </div>
</div> -->
<section class="login_bg_image almm_home_section1">
    <div class="container">
        <div class="row animatedParent">
            <div class="col-md-12 animated fadeInDownShort go">
                <h1>
                    Welcome <br> to <span style="font-weight:700; color: #759d01;">Biogas <br>Application
                        <br>Portal</span></h1>
                <!-- <a href="<?php echo e(url('consumer-interest-form')); ?>" class="btn btn-success btn-lg">REGISTER YOUR INTREST</a> -->
                <!-- <button type="button" class="btn btn-success btn-lg">REGISTER YOUR INTREST</button> -->
            </div>
        </div>
    </div>

</section>


<section class="almm_home_section6 pt-5 counter_section">
    <div class="container">
        <div class="text-center">
            <div class="row ">
               

                <div class="col-md-6 " style="border-right: 1px solid #dedede;">
                    <div class="  ">
                        <p class="display-3 fw-bold text-success mb-0">
                            
                            <span id="beneficiary-counter" class="counter_no"  data-target="<?php echo e($beneficiaryCount); ?>"><?php echo e($beneficiaryCount); ?></span>
                        </p>
                        <h3 class="card-title fw-bold text-white">Registered Beneficiaries</h3>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="  ">
                        <p class="display-3 fw-bold text-primary mb-0">
                            <span style="text-bold" class="counter_no"  id="subsidy-counter" data-target="<?php echo e($subsidyDisbursed); ?>"><?php echo e($subsidyDisbursed); ?></span>
                        </p>
                        <h3 class="card-title fw-bold text-white">Subsidy Disbursed</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="almm_home_section6 ">
    <div class="container-fluid pb-5">
        <div class="row animatedParent">
            <div class="col-md-12 text-center animated bounceIn go">
                <div class="comn_heading ">
                    <i class="fa-solid fa-minus"></i> How It All Started 

                </div>
                <h2 class="pt-3 pb-5">IT`S ALL ABOUT BIO ENERGY</h2>
            </div>
        </div>

        <div class="row pt-3">

            <div class="col-md-12 img-fluid right_blk">
                <div class="row">
                    <section class="customer-logos slider">
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant1.jpg')); ?>"></div>
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant2.jpg')); ?>"></div>
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant3.jpg')); ?>"></div>
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant4.jpg')); ?>"></div>
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant5.jpg')); ?>"></div>
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant6.jpg')); ?>"></div>
                        <div class="slide"><img src="<?php echo e(URL::asset('public/assets/img/plant7.jpg')); ?>"></div>

                    </section>


                </div>


            </div>

        </div>

    </div>

</section>
<section class="almm_home_section7">

    <!-- <marquee>This is basic example of marquee</marquee> -->

</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    
    function animateCounter(id, target) {
        var $counter = $(id);
        var duration = 1000;
        var stepTime = Math.max(Math.floor(duration / target), 1);
        var current = 0;

        var timer = setInterval(function () {
            current++;
            $counter.text(current.toLocaleString());
            if (current >= target) {
                clearInterval(timer);
                $counter.text(target.toLocaleString());
            }
        }, stepTime);
    }

    $(document).ready(function () {
        animateCounter('#beneficiary-counter', parseInt($('#beneficiary-counter').data('target')));
        animateCounter('#subsidy-counter', parseInt($('#subsidy-counter').data('target')));
    });
</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.masters.home', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/frontend/home.blade.php ENDPATH**/ ?>