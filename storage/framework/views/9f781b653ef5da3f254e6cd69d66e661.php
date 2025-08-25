<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', ' Proposal for Small Biogas Plants (1 M^3 to 25 M^3)'); ?>
<?php
                            
                            $color="";
                            $status="";
                            $status_data1="";
                            $status_data2="";
                            $status_data3="";
                            $status_data4="";
                            $status_data5="";
                            $status_data6="";
                            $status_data7="";
                           if($consumer['status']==0)
                           {
                            $color="#000000";
                            $status='No Action';
                           }elseif($consumer['status']==1)
                           {
                            $color="green";
                            $status='Installer Assign';
                           }
                           elseif($consumer['status']==2)
                           {
                             $color="#808080";
                            
                            $status='Cancelled';
                            $status_data1='Cancel Reason:' .$consumer['installer_cancel_reason'];
                             $status_data2='Cancel Remarks:'.$consumer['installer_cancel_remarks'];                       
                              }
                           elseif($consumer['status']==3)
                           {
                            $color="green";
                            $status='Verification Completed';
                           }
                           elseif($consumer['status']==4)
                           {
                            $color="green";
                            $status='Installation Before Site`s Picture Uploaded';
                            $status_data1='Biogas Plant Type:' .$consumer['biogas_plant_type'];
                            $status_data2='Installer Upload Photo Before:' .$consumer['installer_upload_photo_before'];                           
                           }
                           elseif($consumer['status']==5)
                           {
                            $color="green";
                            $status='Installation After Site`s Picture Uploaded';
                            $status_data1='Biogas Plant Type:' .$consumer['biogas_plant_type'];
                            $status_data2='Installer Upload Photo Before:' .$consumer['installer_upload_photo_before'];  
                            $status_data3='Installer Upload Photo After:' .$consumer['installer_upload_photo_after'];  
                           }
                           elseif($consumer['status']==6)
                           {
                            $color="green";
                            $status='Installation Completed';
                            $status_data1='Biogas Plant Type:' .$consumer['biogas_plant_type'];
                            $status_data2='Installer Upload Photo Before:' .$consumer['installer_upload_photo_before'];  
                            $status_data3='Installer Upload Photo After:' .$consumer['installer_upload_photo_after']; 
                            if($SmallBiogasPlantInformation)
                            { 
                            $status_data4='Suitable Plant:' .$SmallBiogasPlantInformation->suitable_plant;
                            $status_data5='Suitable Plant Size:' .$SmallBiogasPlantInformation->suitable_plant_size;  
                            $status_data6='User Service Cards:' .$SmallBiogasPlantInformation->user_service_cards;   
                            $status_data7='Contact Details:' .$SmallBiogasPlantInformation->contact_details;  
                                }
                           }
                            ?>
<div class="col-md-12 ">
    <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="frontPagesBox">
        <div class="box box-primary">

            <div class="box-body">
                <div class="card-header border-0">
                    <h3 class="card-title text-center"> Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25
                        M<sup>3</sup>) <br>
                        Application No. : <?php echo e($consumer['consumer_id'] ?? ''); ?>


                    </h3>
                    <br>
                </div>
               
                    <div class="table-responsive" style="padding: 15px;
                         background: #ffffff;
                         border: 1px solid #dedede;
                         border-radius: 8px;
                         box-shadow: 0 0 15px #00000033;">
                        <table class="table table-bordered">
                            <tr>
                                <td width="20%">Name </td>
                                <th width="30%"><?php echo e($consumer['name'] ?? ''); ?></th>
                                <td width="20%">Contact Number</td>
                                <th width="30%"><?php echo e($consumer['phone'] ?? ''); ?> </th>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <th><?php echo e($consumer['email']); ?></th>
                                <td>Category</td>
                                <th>
                                    <?php if($consumer->category == 'gen'): ?>
                                    <span>General</span>
                                    <?php elseif(($consumer->category == 'sc')): ?>
                                    <span>SC</span>
                                    <?php elseif(($consumer->category == 'st')): ?>
                                    <span>ST</span>
                                    <?php else: ?>
                                    <span>Not Defined</span>
                                    <?php endif; ?>
                                         </th>
                            </tr>
                            <tr colspan="4">
                                <th colspan="4">Address Details
                                    <hr>
                                </th>
                            </tr>
                            <tr>
                                <td>State</td>
                                <th><span class="approved_reject1"></span><span class="papproved"> <?php echo e($consumer['state_name'] ?? ''); ?> </span>
                                </th>
                                <td>District</td>
                                <th><?php echo e($consumer['district_name'] ?? ''); ?></th>                                       
                            </tr>

                            <tr>
                                <td>Sub District</td>
                                <th><?php echo e($consumer['sub_districts_name'] ?? ''); ?></th>
                                <td>Block</td>
                                <th><?php echo e($consumer['blocks_name'] ?? ''); ?> </th>
                                </th>
                            </tr>
                            <tr>
                                <td>Village</td>
                                <th><?php echo e($consumer['village_name'] ?? ''); ?> </th>
                                <td>Localbody Type</td>
                                <th>
                                    <?php if($consumer->localbody_type == '2'): ?>
                                    <span>Urban</span>
                                    <?php else: ?>
                                    <span>Rural</span>
                                    <?php endif; ?>
                                </th>
                            </tr>
                            <tr>
                                <td>Panchayat</td>
                                <th><?php echo e($consumer['localbody_name'] ?? ''); ?> 
                                    </th>
                                <td>Ward No.</td>
                                <th><?php echo e($consumer['ward_name'] ?? ''); ?></th>
                            </tr>
                            <tr>
                                <td>Post office</td>
                                <th><?php echo e($consumer['post'] ?? ''); ?> 
                                  </th>
                                <td>House No.</td>
                                <th><?php echo e($consumer['house_no'] ?? ''); ?> </th>
                            </tr>
                            <tr>
                                <th colspan="4">Other Details
                                    <hr>
                                </th>
                            </tr>
                            <tr>
                                <td>Do you require toilet linked biogas plants?</td>
                                <th>
                                    <?php if($consumer->toilet_linked == '1'): ?>
                                    <span>yes</span>
                                    <?php else: ?>
                                    <span>No</span>
                                    <?php endif; ?>
                               
                                </th>
                                <td>Do you already have a biogas plant installed?</td>
                                <th>
                                    <?php if($consumer->existing_biogas_plant == '1'): ?>
                                    <span>yes</span>
                                    <?php else: ?>
                                    <span>No</span>
                                    <?php endif; ?>
                                  </th>
                            </tr>
                            <tr>
                                <td>Do you require biogas slurry filter unit?</td>
                                <th>
                                    <?php if($consumer->slurry_filter_unit == '1'): ?>
                                    <span>yes</span>
                                    <?php else: ?>
                                    <span>No</span>
                                    <?php endif; ?>
                                </th>
                                <td>Number of cattle available</td>
                                <th><?php if($consumer->cattle_available ==1): ?> <span>Yes</span><?php endif; ?> <br>
                                    <?php if($consumer->cattle_available == '1'): ?>
                                    <span>Big Buffaloe: <?php echo e($consumer['number_of_cattles']['BuffaloesBig'] ?? ''); ?> <br>
                                        Small Buffaloe: <?php echo e($consumer['number_of_cattles']['BuffaloesSmall'] ?? ''); ?><br>
                                        Big Cow: <?php echo e($consumer['number_of_cattles']['CowsBig'] ?? ''); ?><br>
                                        Small Cow: <?php echo e($consumer['number_of_cattles']['CowsSmall'] ?? ''); ?></span>
                                    <?php endif; ?>
                                </th>
                            </tr>
                            <tr>
                                <td colspan="4">Status: <strong style="color:<?php echo e($color); ?>"><?php echo e($status); ?></strong></td>
                            </tr>
                           <tr>
                            <td colspan="4">
                                <p><?php echo e($status_data1); ?></p>
                                <p><?php echo e($status_data2); ?></p>
                                <p><?php echo e($status_data3); ?></p>
                                <p><?php echo e($status_data4); ?></p>
                                <p><?php echo e($status_data5); ?></p>
                                <p><?php echo e($status_data6); ?></p>
                                <p><?php echo e($status_data7); ?></p>
                            </td>
                        </tr>
                        <?php if($consumer->installer_id): ?>
                        <tr>
                                <td colspan="4">Installer Detail:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Installer Name:</strong> <?php echo e($installerdetail->name); ?></p>
                                <p><strong>Installer Email:</strong> <?php echo e($installerdetail->email); ?></p>
                                <p><strong>Installer Contact No.:</strong> <?php echo e($installerdetail->phone); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                         <?php if($consumer->inspector_id): ?>
                        <tr>
                                <td colspan="4">Inspector Detail:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Inspector Name:</strong> <?php echo e($inspectordetail->name); ?></p>
                                <p><strong>Inspector Email:</strong> <?php echo e($inspectordetail->email); ?></p>
                                <p><strong>Inspector Contact No.:</strong> <?php echo e($inspectordetail->phone); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                           <?php if($consumer->is_verified): ?>
                        <tr>
                                <td colspan="4">SNA Verification:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Verification Mode:</strong>
                                    <?php 
                                    if($consumer->is_verified==1)
                                    {
                                        $verify='To be Verified';
                                    }
                                    elseif($consumer->is_verified==2)
                                    {
                                        $verify='Verified';
                                    }
                                    elseif($consumer->is_verified==3)
                                    {
                                        $verify='Rejected';
                                    }else{
                                       $verify='Pending';  
                                    }
                                    ?>
                                 <?php echo e($verify); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                         <?php if($consumer->is_subsidy): ?>
                        <tr>
                                <td colspan="4">Subsidy Mode:</td>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                 <p><strong>Subsidy Mode:</strong>
                                    <?php 
                                    if($consumer->is_subsidy==0)
                                    {
                                        $subsidy='Subsidy Pending';
                                    }
                                    elseif($consumer->is_subsidy==1)
                                    {
                                        $subsidy='Subsidy Disbursed';
                                    }
                                    ?>
                                 <?php echo e($subsidy); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>    

                        </table>
                        
                        <!-- Inspector Part  -->
                         
                    <table>
                        <table>
                             <tr>
                                <td></td>
                                <th colspan="3">
                                    <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/small-biogas-list/')); ?>"<button type="button" class="btn btn-primary">Back</button></a>
                                </th>
                            </tr>
                        </table>
                    </div>
              
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/smallBiogasPlantDisplay.blade.php ENDPATH**/ ?>