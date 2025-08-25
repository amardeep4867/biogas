<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Small Biogas Plant'); ?>
<?php $docBaseUrl =Auth::getDefaultDriver().'/download-file/reportfile_by_mnre/small/';

?>
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/')); ?>">Home</a></li>
            <li class="breadcrumb-item active">Application for Small Biogas Plants (1 M<sup>3</sup> to 25 M<sup>3</sup>)</li>
        </ol>
    </nav>
</div>
<section class="section dashboard">
    <div class="row">
        <?php if(session()->has('message')): ?>
        <div class="alert alert-success">
            <?php echo e(session()->get('message')); ?>

        </div>
        <?php endif; ?>
        <div class="col-md-12">
            <div class="frontPagesBox">
                <div class="box box-primary">
                    <div class="box-body">
                        <div class="row">
                            <div class="card-header border-0">
                                <h3 class="card-title text-center"> Application for Small Biogas Plants (1 M<sup>3</sup> to 25
                                    M<sup>3</sup>) <br>
                                    Application Number. : <?php echo e($consumer['consumer_id'] ?? 'NA'); ?>

                                    <br>
                                       <!--  Status: <?php if($consumer['status_by_mnre'] == '1'): ?>
                                        <span style="color:green">Approved</span>
                                        <br>
                                        <span>Principal Approval: <a href="<?php echo e(URL::to($docBaseUrl.$consumer['upload_file_by_mnre_report'])); ?>">Download</a></span>
                                        <?php else: ?>
                                        <span style="color:red">Pending</span>
                                        <?php endif; ?> -->
                                        <br>
                                    <?php echo e($sna_name); ?>  Review: <?php if($consumer['status'] == '1'): ?>
                                    <span style="color:green; font-weight:bold;">Approved</span>
                                     <?php elseif( $consumer['status'] == '2'): ?>
                                     <span style="color:orange; font-weight:bold;">Partial Approved</span> 
                                     <?php if( $consumer['beneficiary_update']==0): ?><a  href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/updateSmallBiogasPlants/'.$consumer['id'])); ?>">Re Update</a>
                                     <?php elseif( $consumer['beneficiary_update']==1): ?>
                                    <a>Updated</a> 
                                     <?php endif; ?>
                                      <?php elseif( $consumer['status'] == '3'): ?>
                                     <span style="color:red; font-weight:bold;">Rejected</span>
                                      <?php elseif( $consumer['status'] == '4'): ?>
                                     <span style="color:blue; font-weight:bold;">Forwarded To MNRE</span>
                                    <?php else: ?>
                                    <span style="color:red">Pending</span>
                                    <?php endif; ?> 

                                </h3>
                                <br>
                            </div>
                            <div class="table-responsive main_table_form">
                            <table class="table table-bordered table-striped">

<tr>
    <th>Name</th>
    <td><?php echo e($consumer['name'] ?? ''); ?></td>
    <th>Contact Number</th>
    <td><?php echo e($consumer['phone'] ?? ''); ?></td>
</tr>
<tr>
    <th>Email</th>
    <td><?php echo e($consumer['email'] ?? 'Not Mention'); ?></td>
    <th>Category</th>
    <td> <?php if($consumer->category == 'gen'): ?>
        <span>General</span>
        <?php elseif(($consumer->category == 'sc')): ?>
        <span>SC</span>
        <?php elseif(($consumer->category == 'st')): ?>
        <span>ST</span>
        <?php else: ?>
        <span>Not Defined</span>
        <?php endif; ?>
    </td>
</tr>

<tr>
    <th>State</th>
    <td><?php echo e($consumer['state_name'] ?? ''); ?></td>
    <th>District</th>
    <td><?php echo e($consumer['district_name'] ?? ''); ?></td>
</tr>
<tr>
    <th>Sub District</th>
    <td><?php echo e($consumer['sub_districts_name'] ?? ''); ?></td>
    <th>Block</th>
    <td><?php echo e($consumer['blocks_name'] ?? 'Not Mention'); ?></td>
</tr>
<tr>
    <th>Village</th>
    <td><?php echo e($consumer['village_name'] ?? 'Not Mention'); ?></td>
    <th>Localbody Type</th>
    <td> <?php if($consumer->localbody_type == '2'): ?>
        <span>Urban</span>
        <?php else: ?>
        <span>Rural</span>
        <?php endif; ?>
    </td>
</tr>
<tr>
    <th>Panchayat</th>
    <td><?php echo e($consumer['localbody_name'] ?? ''); ?></td>
    <th>Ward No.</th>
    <td><?php echo e($consumer['ward_name'] ?? 'Not Mention'); ?></td>
</tr>
<tr>
    <th>Post Office</th>
    <td><?php echo e($consumer['post'] ?? ''); ?></td>
    <th>House No.</th>
    <td><?php echo e($consumer['house_no'] ?? 'Not Mention'); ?></td>
</tr>
<tr>
    <th>Do you require toilet linked biogas plants?</th>
    <td>
        <?php if($consumer->toilet_linked == '1'): ?>
        <span>yes</span>
        <?php else: ?>
        <span>No</span>
        <?php endif; ?>
    </td>
    <th> Do you already have a biogas plant installed?</th>
    <td>
        <?php if($consumer->existing_biogas_plant == '1'): ?>
        <span>yes</span>
        <?php else: ?>
        <span>No</span>
        <?php endif; ?>
    </td>
</tr>
<tr>
    <th>Do you require biogas slurry filter unit?</th>
    <td>
        <?php if($consumer->slurry_filter_unit == '1'): ?>
        <span>yes</span>
        <?php else: ?>
        <span>No</span>
        <?php endif; ?>
    </td>
    <th>Number of cattle available</th>
    <td><?php if($consumer->cattle_available ==1): ?> <span></span><?php else: ?> No <?php endif; ?><br>
        <?php if($consumer->cattle_available == '1'): ?>
        <span>Big Buffalo: <?php echo e($consumer['number_of_cattles']['BuffaloesBig'] ?? ''); ?>

            <br>
            Small Buffalo:
            <?php echo e($consumer['number_of_cattles']['BuffaloesSmall'] ?? ''); ?><br>
            Big Cow: <?php echo e($consumer['number_of_cattles']['CowsBig'] ?? ''); ?><br>
            Small Cow: <?php echo e($consumer['number_of_cattles']['CowsSmall'] ?? ''); ?></span>
        <?php endif; ?>
    </td>
</tr>
<tr>
    <th>Comment</th>
    <td><?php echo e($consumer['comment'] ?? ''); ?> </td>
</tr>
</table>
                            </div>
                        </div>


                        <!-- Modal -->

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <style>
    .col-md-4 {
        display: inline-block;
    }
    </style>
    <?php echo $__env->make('modals.consumerInstallerAssociation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php $__env->stopSection(); ?>
    <?php $__env->startPush('backend-js'); ?>

    <script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
    <?php if($consumer->feedback_code ==NULL): ?>
    <script>
    $(document).ready(function() {
        $('#feedback').click();
    });
    </script>
    <?php endif; ?>
    <script>
    $('input[name=cattle_available]').change(function() {
        var value = $('input[name=cattle_available]:checked').val();
        if (value == 0) {
            $('#cattle_id').hide();
        } else {
            $('#cattle_id').show();
        }
    });





    function setOrEditPriority(element) {
        let value = $(element).val();
        let systemId = $(element).data('system');
        ajaxcall('GET', {}, baseUrl + '/ajax/setOrEditPriority/' + systemId + '/' + value).then((resp) => {
            if (resp === 'SUCCESS') {
                window.location = '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/consumer-list")); ?>'
            }
        })
    }
    </script>

    <?php if(($consumer['final_submission'] ?? '') == '0'): ?>
    <script>
    $(document).ready(function() {
        getDistrictByState('<?php echo e($consumer["state_id"]); ?>', '<?php echo e($consumer["district_id"]); ?>');
        getSubDistrictByDistrict('<?php echo e($consumer["district_id"]); ?>', '<?php echo e($consumer["sub_district_id"]); ?>');
        getBlockByDistricts('<?php echo e($consumer["district_id"]); ?>', '<?php echo e($consumer["block"]); ?>');
        // block table k  column ka name
        getVillageBySubDistrict('<?php echo e($consumer["sub_district_id"]); ?>', '<?php echo e($consumer["village"]); ?>');
        getPanchayatByLocalbodies('<?php echo e($consumer["localbody_type"]); ?>', '<?php echo e($consumer["panchayat"]); ?>');
        getWardByPanchayat('<?php echo e($consumer["panchayat"]); ?>', '<?php echo e($consumer["ward_no"]); ?>');
    });
    </script>
    <?php endif; ?>
    <?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/beneficiary/SBPPreview.blade.php ENDPATH**/ ?>