<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Small Biogas Application'); ?>
<?php
 $months=Config::get('constants.months');
?>
<style type="text/css">
    .fa-solid, .fas {
    margin-right: 5px;
    margin-left: 5px;
}
</style>
<div class="text-start pb-2"><h4><?php echo e($status); ?> Consumer List</h4></div>
    <div class="col-md-12 main_table_form">
        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="box box-primary">
            <div class="box-body">
                <form action="<?php echo e(url(Auth::getDefaultDriver().'/small-biogas-list')); ?>" method="post"><?php echo csrf_field(); ?>
               
                     <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                 <?php if(Auth::getDefaultDriver() === 'mnre'): ?>
                <div class="col-md-2 filter_states">
                            <label>State</label>
                            <select class="form-control select2" name="filter[state]">
                                <option selected value="">All</option>
                                <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($state['code']); ?>" <?php if($state['code'] == @$filters['state']): ?> selected <?php endif; ?>><?php echo e($state['name']); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <?php endif; ?>
                       <div class="col-md-2 filter_states">
                            <label>Month</label>
                            <select class="form-control" name="filter[month]">
                                <option value="">Select</option>
                                <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php if(@$filters['month'] == "$key"): ?> selected <?php endif; ?>><?php echo e($month); ?></option>
                               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-2 filter_states">
                            <label>Year</label>
                            <select class="form-control" name="filter[year]">
                                <option value="">Select</option>
                                <option value="2023" <?php if(@$filters['year'] == "2023"): ?> selected <?php endif; ?>>2023</option>
                                <option value="2024" <?php if(@$filters['year'] == "2024"): ?> selected <?php endif; ?>>2024</option>
                                <option value="2025" <?php if(@$filters['year'] == "2025"): ?> selected <?php endif; ?>>2025</option>
                            </select>
                        </div>
                        <div class="col-md-2 filter_states">
                            <label>Application Status</label>
                            <select class="form-control" name="filter[status]">
                                <option value="">Select</option>
                               <option value="No Action" <?php if(@$filters['status'] == "No Action"): ?> selected <?php endif; ?>>No Action</option>
                                <option value="Installer Assigned" <?php if(@$filters['status'] == "Installer Assigned"): ?> selected <?php endif; ?>>Installer Assigned</option>
                                <option value="Cancelled by Installer" <?php if(@$filters['status'] == "Cancelled by Installer"): ?> selected <?php endif; ?>>Cancelled by Installer</option>
                                <option value="Installation" <?php if(@$filters['status'] == "Installation"): ?> selected <?php endif; ?>>Installation</option>
                                <option value="Assign Inspector" <?php if(@$filters['status'] == "Assign Inspector"): ?> selected <?php endif; ?>>Assign Inspector</option>
                                <option value="Inspector Assigned" <?php if(@$filters['status'] == "Inspector Assigned"): ?> selected <?php endif; ?>>Inspector Assigned</option>
                                <option value="Cancelled by Inspector" <?php if(@$filters['status'] == "Cancelled by Inspector"): ?> selected <?php endif; ?>>Cancelled by Inspector</option>
                                 <option value="Installed and Verified" <?php if(@$filters['status'] == "Installed and Verified"): ?> selected <?php endif; ?>>Installed and Verified</option>
                                  <option value="To be Verified" <?php if(@$filters['status'] == "To be Verified"): ?> selected <?php endif; ?>>To be Verified</option>
                                   <option value="Verified" <?php if(@$filters['status'] == "Verified"): ?> selected <?php endif; ?>>Verified</option>
                                    <option value="Rejected SNA" <?php if(@$filters['status'] == "Rejected SNA"): ?> selected <?php endif; ?>>Rejected By SNA</option>
                                    <option value="Subsidy Disbursed" <?php if(@$filters['status'] == "Subsidy Disbursed"): ?> selected <?php endif; ?>>Subsidy Disbursed</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Consumer Type</label>
                            <select class="form-control" name="filter[customer_type]">
                                <option value="">Select</option>
                                <option value="old" <?php if(@$filters['customer_type'] == "old"): ?> selected <?php endif; ?>>Old</option>
                                <option value="new" <?php if(@$filters['customer_type'] == "new"): ?> selected <?php endif; ?>>New</option>
                            </select>
                        </div>
                        <div class="col-md-2 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                        </div>
                    </div>
                </div>
                </form> 
             
                <div class="row px-2" >
                <div class="col-md-12 inner_table_form table-responsive">
                    <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr style="background: #ffffff;">
                                <th>Application ID</th>
                                <th>Consumer name</th>
                                <th>State</th>
                                <th>Submit Date</th>
                                <th>SNA Action</th>
                                <th>Application Status</th>
                                <th>Installer Assign</th>
                                <th>Inspector Assign</th>
                                <th>Verification</th>
                                <th>Subsidy</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $smallBiogasData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $biogasData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                            $date = strtotime($biogasData->installer_assigned_date);
                            if( $date>'0'){
                           $installer_assign_date =  ' ('.$date.')';
                           }
                            else{
                            $installer_assign_date ='';
                            }
                            $color="";
                            $status='';
                           if($biogasData->status==0)
                           {
                            $color="#000000";
                            $status='No Action';
                           }elseif($biogasData->status==1)
                           {
                            $color="green";
                            $status='Installer Assigned';
                           }
                           elseif($biogasData->status==2)
                           {
                             $color="#808080";
                            
                            $status='Cancelled';
                           }
                           elseif($biogasData->status==3)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($biogasData->status==4)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($biogasData->status==5)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($biogasData->status==6)
                           {
                            $color="red";
                            $status='Assign Inspector';
                           }
                           elseif($biogasData->status==7)
                           {
                            $color="orange";
                            $status='Returned to Installer';    // Newly status added Returned to Installer
                           }
                           if($biogasData->inspector_status==7)
                           {
                            $color="green";
                            $status='Inspector Assigned';
                           }
                           elseif($biogasData->inspector_status==8)
                           {
                            // $color="#808080";  // for cancelled
                            $color="orange";
                            $status='Returned to Installer';          // Newly status added Returned to Installer
                           }
                           elseif($biogasData->inspector_status==9)
                           {
                            $color="green";
                            $status='Inspector Assigned';
                           }
                           elseif($biogasData->inspector_status==10)
                           {
                            $color="green";
                            $status='Installed and Verified';
                           }
                           elseif($biogasData->inspector_status==11)
                           {
                            $color="orange";
                            $status='Returned to Inspector';
                           }
                           if($biogasData->is_verified==1)
                           {
                            $color="red";
                            $status='To be Verified';
                           }
                           elseif($biogasData->is_verified==2)
                           {
                            $color="green";
                            $status='SNA Verified';
                           }
                           if($biogasData->is_subsidy==1)
                           {
                            $color="green";
                            $status='Subsidy Disbursed';
                           }
                            ?>
                               <tr id="row_<?php echo e($biogasData->id); ?>">
                                <td><?php echo e($biogasData->consumer_id); ?></td>
                                <td><?php echo e($biogasData->name); ?></td>
                                <td><?php echo e($biogasData->state_name); ?></td>
                                 <td><?php echo e(date('d-m-Y',strtotime($biogasData->created_at))); ?></td>
                                <td> <?php echo e(App\Models\Consumer::getSNAName($biogasData->sna_id)); ?></td>
                                 <td style="color:<?php echo e($color); ?>"><strong><?php echo e($status); ?></strong></td>
                                <td><?php if(App\Traits\General::installerName($biogasData->installer_id)): ?><?php echo e(App\Traits\General::installerName($biogasData->installer_id). ' ( ' .App\Traits\General::installerId($biogasData->installer_id).' )'); ?><?php endif; ?></td>

                                <td><?php if(App\Traits\General::inspectorName($biogasData->inspector_id)): ?><?php echo e(App\Traits\General::installerName($biogasData->inspector_id). ' ( ' .App\Traits\General::inspectorId($biogasData->inspector_id).' )'); ?><?php endif; ?></td>
                                <td>
                                    <?php 
                                    if($biogasData->is_verified==1)
                                    {
                                        $verify='To be Verified';
                                    }
                                    elseif($biogasData->is_verified==2)
                                    {
                                        $verify='Verified';
                                    }
                                    elseif($biogasData->is_verified==3)
                                    {
                                        $verify='Rejected';
                                    }elseif($biogasData->is_verified==4)
                                    {
                                        $verify='Returned to Inspector';
                                    }
                                    else{
                                       $verify='';  
                                    }
                                    if(App\Traits\General::ConsumerLogDate(12,$biogasData->id))
                                    {
                                        $ver_date=App\Traits\General::ConsumerLogDate(12,$biogasData->id);
                                        $ver_date=' ('.date('d-m-Y',strtotime($ver_date)).')';
                                    }
                                    else{
                                      $ver_date='';  
                                    }
                                    ?>

                                 <?php echo e($verify); ?><br><?php echo e($ver_date); ?>

                               </td> 
                                <td>
                                    <?php 
                                    if($biogasData->is_subsidy==0)
                                    {
                                        $subsidy='';
                                    }
                                    elseif($biogasData->is_subsidy==1)
                                    {
                                        $subsidy='Done';
                                    }
                                    ?>
                                 <?php echo e($subsidy); ?>

                                </td>  
                                <td>
                                    <a class=""
                                        href="<?php echo e(URL::to(Auth::getDefaultDriver().'/small-biogas/'.base64_encode($biogasData->id))); ?>"><i class="fa-solid fa-eye" style="color:#085170"></i></a> 
                                       
<!--                                       <a href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal" onclick="smallbiogasdetail(<?php echo e($biogasData->id); ?>)" title="view"><i class="fa-solid fa-forward" style="color:#085170"></i></a>
                                        -->
                                        <a class="" href="<?php echo e(URL::to(Auth::getDefaultDriver().'/track-application-small/'.base64_encode($biogasData->id))); ?>"><i class="fa-solid fa-circle-check" style="color:#085170"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script>              
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/common/smallBiogasList.blade.php ENDPATH**/ ?>