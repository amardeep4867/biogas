<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>




<section class="dashbord_tab mnre_login">
    <div class="row">
      <div class="col-xl-12">
        <div style="    border: 1px solid #dedede; background: #ffffff; box-shadow: 0 0 15px #00000021;">
          <ul class="nav nav-pills nav-justified" role="tablist">
            <li class="nav-item ">
              <a class="nav-link active d-flex justify-content-center" data-bs-toggle="pill" href="#new_schemes"><img class="mt-2 mb-2 black" src="<?php echo e(asset('public/images/biogas-plant.png')); ?>" alt="biogas icon"> <img class="mt-2 mb-2 color" src="<?php echo e(asset('public/images/biogas-plant2.png')); ?>" alt="biogas icon"><h5 class="pt-3">New Scheme From 02-11-2022</h5></a>
            </li>
            <!-- <li class="nav-item ">
              <a class="nav-link d-flex justify-content-center" data-bs-toggle="pill" href="#old_schemes"> <img class="mt-2 mb-2 black" src="biogas.png" alt="biogas icon"> <img class="mt-2 mb-2 color" src="biogas2.png" alt="biogas icon"> <h5 class="pt-3">Old Scheme Before 02-11-2022</h5></a>
            </li> -->
            
          </ul>
        
          <!-- Tab panes -->
          <div class="tab-content dshbrd_tab_data">
            <div id="new_schemes" class="container-fluid tab-pane active">
              <section class="section dashboard pt-3 pb-3 px-3">
       
                <div class="row">
                  <div class=" col-xxl-12 plantlist">
                 
                    <div class="row">
                   
                      <div class="col-xl-12" style="padding: 0 25px;">
                        <div class="row instltn_info">
                          <h3 class="text-center pt-2 pb-3">Biogas Plant Actions</h3>
                          <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                            <div class="card info-card sales-card">
                              <div class="card-body ">
                              
                                <div class="" style="position:relative">
                                  <div class="card-icon  card1 ">
                                    <div class="number_stng counter "><?php echo e($data['SBP_interests_received']); ?></div>
                                  </div>
                                  <div class="">
                                    <h6>Small Biogas Plant (1 M<sup>3</sup> to 25 M<sup>3</sup>)<br>
                                      Interests Received</h6>
                                      <?php if($data['small_biogas_status'] == '1'): ?>
                                    <span style="color:green">Status: Approved</span>
                                   
                                    <?php endif; ?>
                                   
                                   <?php if($data['small_installer']): ?>
                                   <a href="javascript:void(0);"> <span class="more_info small pt-2 ps-1" data-bs-toggle="modal" data-bs-target="#myModal" onclick="installerDetail(<?php echo e($data['small_installer']); ?>)" >Installer: <span class="text-success">Assigned</span> <i class="fa-solid fa-angle-right"></i></span> </a>
                                   
                                   <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')); ?>" ><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                   <?php elseif($data['small_application_exist']): ?>
                                   <a href=""> <span class="more_info small pt-2 ps-1"  >Installer: <span class="text-error">Not Assigned</span> <i class="fa-solid fa-angle-right"></i></span> </a>
                                   
                                   <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/smallBiogasPlants')); ?>" ><span class="more_info small pt-2 ps-1">view details <i class="fa-solid fa-angle-right"></i></span></a> 
                                   <?php else: ?>
                                   <a href="#" id="new_App" ><span class="more_info small pt-2 ps-1">Submit New Application <i class="fa-solid fa-angle-right"></i></span></a>
                                   <?php endif; ?>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                            <div class="card info-card sales-card">
                              <div class="card-body ">
                              
                                <div class="" style="position:relative">
                                  <div class="card-icon  card1 ">
                                    <div class="number_stng counter "><?php echo e($data['MBP_upto10kw_intrests_received']); ?></div>
                                  </div>
                                  <div class="">
                                    <h6>Medium Biogas (Upto10KW) <br>
                                      Interests Received</h6>
                                      <?php if($data['below_biogas_status'] == '1'): ?>
                                    <span style="color:green"> Status: Approved</span>
                                    <?php endif; ?>
                                    <?php if($data['below_installer']): ?>|
                                    <a href=""> <span class="more_info small pt-2 ps-1" data-bs-toggle="modal" data-bs-target="#myModal" onclick="installerDetail(<?php echo e($data['below_installer']); ?>)" >Installer: <span class="text-success">Assigned</span> <i class="fa-solid fa-angle-right"></i></span> </a>
                                    <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlants')); ?>"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                    <?php else: ?>
                                    <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlants')); ?>"><span class="more_info small pt-2 ps-1">Submit New Application <i class="fa-solid fa-angle-right"></i></span></a> 
                                    <?php endif; ?>
                                
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-xxl-4 col-md-6 col-12 dashbord_blocks">
                            <div class="card info-card sales-card">
                              <div class="card-body ">
                              
                                <div class="" style="position:relative">
                                  <div class="card-icon  card1 ">
                                    <div class="number_stng counter "><?php echo e($data['MBP_above10kw_intrests_received']); ?></div>
                                  </div>
                                  <div class="">
                                    <h6>Medium Biogas (Above10KW) <br>
                                      Interests Received</h6>
                                      <?php if($data['above_biogas_status'] == '1'): ?>
                                    <span style="color:green">Status: Approved</span>
                                   
                                    <?php endif; ?>
                                    <?php if($data['above_installer']): ?>|
                                    <a href=""> <span class="more_info small pt-2 ps-1" data-bs-toggle="modal" data-bs-target="#myModal" onclick="installerDetail(<?php echo e($data['above_installer']); ?>)" >Installer: <span class="text-success">Assigned</span> <i class="fa-solid fa-angle-right"></i></span> </a>
                                    <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlantsAbove10KW')); ?>"><span class="more_info small pt-2 ps-1">more info <i class="fa-solid fa-angle-right"></i></span></a> 
                                    <?php else: ?>
                                    <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/mediumBiogasPlantsAbove10KW')); ?>"><span class="more_info small pt-2 ps-1">Submit New Application <i class="fa-solid fa-angle-right"></i></span></a> 
                                    <?php endif; ?>

                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                       
                          
                          
                        </div>
                      </div>
                    </div>
                  </div>
  
                  
                </div>
  
               
              </section>
            </div>
            <div id="old_schemes" class="container-fluid tab-pane fade">
              <section class="section dashboard pt-3 px-3">
                <div class="row">
                  
                </div>
                 
                  
                
  
                
              </section>
            </div>
            
          </div>
        </div>
      </div>
    </div>
  </section>
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Installer Detail</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
       
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<!----Instruction modal----------->

<div class="modal fade" id="instructionModal" tabindex="-1" aria-labelledby="instructionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content shadow rounded-4">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="instructionModalLabel">Please Read Before Proceeding</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
        <ol class="ps-3">
          <li class="mb-2">Ensure all required documents are ready in digital format (PDF/JPG).</li>
          <li class="mb-2">Applicant details must match Aadhaar card exactly.</li>
          <li class="mb-2">Mobile number must be linked with Aadhaar for OTP verification.</li>
          <li class="mb-2">Bank account details (passbook copy or canceled cheque) are required for subsidy disbursal.</li>
          <li class="mb-2">Application once submitted cannot be edited.</li>
          <li class="mb-2">Follow guidelines issued by the Ministry of New and Renewable Energy (MNRE).</li>
        </ol>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="acceptCheckbox">
          <label class="form-check-label fw-semibold" for="acceptCheckbox">
            I have read and understood all the above instructions.
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button id="proceedBtn" type="button" class="btn btn-success w-100" disabled>
          Accept and Proceed
        </button>
      </div>

    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
   
<script>
function installerDetail(installer_id){  
  event.preventDefault();
$.ajax({
        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/installerDetail")); ?>',
        type: "post",
        data: {installer_id:installer_id},
        datatype:'html',
        success: function( response ) {
            if(response)
            {
            $('.modal-body').html(response);
         }
     }
 })
}

$(document).ready(function () {
    const redirectURL = "<?php echo e(URL::to('/' . Auth::getDefaultDriver() . '/smallBiogasPlants')); ?>";

    // Show modal when link is clicked
    $('#new_App').on('click', function (e) {
      e.preventDefault();
      $('#instructionModal').modal('show');
    });

    // Enable Proceed button only when checkbox is checked
    $('#acceptCheckbox').on('change', function () {
      $('#proceedBtn').prop('disabled', !this.checked);
    });

    // Redirect on clicking Proceed
    $('#proceedBtn').on('click', function () {
      window.location.href = redirectURL;
    });
  });
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/beneficiary/dashboard.blade.php ENDPATH**/ ?>