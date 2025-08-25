<section class="bg-light">
    <div class="container-fluid px-5">
        <div class="row top_header pt-2 pb-2">
            <div class="col-md-9 leftSide">
                <table>
                    <tr>
                        <td class="gov-india"><span class="responsive_go_hindi" lang="hi"><a 
                                    href="#" role="link">भारत सरकार</a></span><br><span
                                class="li_eng responsive_go_eng"><a  href="#"
                                    role="link">Government of India</a></span></td>
                        <td class="ministry"><a href="https://mnre.gov.in/"
                                target="_blank" alt="Ministry of New And Renewable Energy"
                                title="Ministry of New And Renewable Energy"><span class="responsive_minis_hi"
                                    lang="hi">नवीन और नवीकरणीय ऊर्जा मंत्रालय</span></a>
                            <br><a href="https://mnre.gov.in/" target="_blank"
                                alt="Ministry of New And Renewable Energy"
                                title="Ministry of New And Renewable Energy"><span
                                    class="li_eng responsive_minis_eng">Ministry of New And Renewable Energy</span></a>
                        </td>

                        <td class="amrit_mohtsv"><img src="<?php echo e(URL::asset('public/assets/img/azdi_ka_mohtsv.png')); ?>"
                                style="height: 40px; padding-left: 20px;"></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-3 rightSide nav justify-content-end">
                <a class="hvr-hang" target="_blank" href="https://www.facebook.com/MNREMinistry/"><img src="<?php echo e(URL::asset('public/assets/img/meta_fb.png')); ?>"></a>
                <a class="hvr-hang" target="_blank" href="https://twitter.com/mnreindia"><img src="<?php echo e(URL::asset('public/assets/img/twitter.png')); ?>"></a>
                <a class="hvr-hang" target="_blank" href="https://www.linkedin.com/company/ministry-of-new-and-renewable-energy/?originalSubdomain=in"><img src="<?php echo e(URL::asset('public/assets/img/linkedin.png')); ?>"></a>
                <a class="hvr-hang" target="_blank" href="https://www.youtube.com/channel/UClk55sdIRCrxHtJe17bicCg"><img src="<?php echo e(URL::asset('public/assets/img/youtube.png')); ?>"></a>
            </div>
        </div>


    </div>
</section>
<section>
    <nav id="stick_nav" class="navbar navbar-expand-lg  navbar-light bg-light bgWhite rounded ">

        <div class="container-fluid px-5">

            <a class="navbar-brand" href="<?php echo e(url('/')); ?>"><img src="<?php echo e(URL::asset('public/assets/img/ALMM_logo.png')); ?>"
                    style="height: 60px;"> </a>
            <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar-collapse collapse  justify-content-md-end" id="navbarCollapse">
                <ul class="navbar-nav    mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo e(url('/')); ?>"><button type="button"
                                class="btn btn-link">HOME</button></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(url('about-the-programmes')); ?>"><button type="button"
                                class="btn btn-link"> ABOUT PROGRAMME</button></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(url('downloads')); ?>"><button type="button"
                                class="btn btn-link">FORMS/DOWNLOADS</button></a>
                    </li> 
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(url('help-desk')); ?>"><button type="button"
                                class="btn btn-link">HELP DESK</button></a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="javascript:;"><button type="button" class="btn btn-link"
                                data-bs-toggle="modal" data-bs-target="#myModal">HELP DESK</button></a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(url('faqs')); ?>"><button type="button"
                                class="btn btn-link">FAQs</button></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(url('feedback')); ?>"><button type="button"
                                class="btn btn-link">FEEDBACK</button></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(url('gallery')); ?>"><button type="button"
                                class="btn btn-link">GALLERY</button></a>
                    </li>
                    <li>
                        <a class="nav-link" href="<?php echo e(URL('user-registration')); ?>"> <button type="button"
                                class="btn btn-success">Register</button></a>
                    </li>
                    <li>
                        <div class="dropdown">
                            <button style="margin-top: 9px;" class="btn btn-outline-success dropdown-toggle login_outline_btm" type="button"
                                id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                Login
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <li><a class="dropdown-item" href="<?php echo e(URL::to('/log-in')); ?>">BENEFICIARY</a></li>
                                 
                                <li><a class="dropdown-item" href="<?php echo e(url('login')); ?>">MNRE</a></li>
                                 <li><a class="dropdown-item" href="<?php echo e(url('sna-login')); ?>">SNA</a></li>
                            
                            </ul>
                        </div>
                    </li>
                    <!-- <li>
                        <a class="nav-link" href="<?php echo e(url('login')); ?>"> <button type="button"
                                class="btn btn-outline-success"><?php if(Auth::check()): ?> DASHBOARD <?php else: ?> LOGIN
                                <?php endif; ?></button></a>

                    </li> -->
                </ul>

            </div>
        </div>
    </nav>

</section>
<?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/layouts/partials/frontend/_header.blade.php ENDPATH**/ ?>