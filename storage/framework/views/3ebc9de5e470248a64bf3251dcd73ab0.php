<?php $__env->startSection('content'); ?>
<?php $__env->startSection('button'); ?>
   
<?php $__env->stopSection(); ?>
<?php $__env->startSection('title', 'Installers'); ?>
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
        <form action="<?php echo e(url(Auth::getDefaultDriver().'/installer-list')); ?>" method="post"><?php echo csrf_field(); ?>
            <div class="row pb-3">
                 <div class="col-md-2 filter_states">
                    <label>Name</label>
                    <input type="text" name="filter[name]" <?php if(@$filters['name'] && @$filters['name']!=''): ?>  value="<?php echo e($filters['name']); ?>" <?php endif; ?>  placeholder="name" class="form-control">
                </div>
                <div class="col-md-2 filter_states">
                    <label>Installer Id</label>
                    <input type="text" name="filter[installer_id]" placeholder="Installer Id" <?php if(@$filters['installer_id'] && @$filters['installer_id']!=''): ?>  value="<?php echo e($filters['installer_id']); ?>" <?php endif; ?>  class="form-control">
                </div>
                 <div class="col-md-2 filter_states">
                    <label>Mobile No</label>
                    <input type="text" name="filter[phone]" placeholder="Mobile No" <?php if(@$filters['phone'] && @$filters['phone']!=''): ?>  value="<?php echo e($filters['phone']); ?>" <?php endif; ?> class="form-control">
                </div>
              
                <div class="col-md-2 filter_states">
                    <label>Status</label>
                    <select class="form-control select2" name="filter[status]">
                        <option selected value="ALL">All</option>
                        <option value="1" <?php if(@$filters['status'] === '1'): ?> selected <?php endif; ?>>Acitve</option>
                        <option value="0" <?php if(@$filters['status'] === 'o'): ?> selected <?php endif; ?>>Deactive</option>
                    </select>
                </div>
                
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25" type="submit">Filter</button>
                </div>
            </div>
        </form>
        <?php if(Auth::getDefaultDriver() === 'mnre' || Auth::getDefaultDriver() ==='state-implementing-agency'): ?>
        <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/create-installer')); ?>" class="btn btn-info pull-right">
            <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD INSTALLER
        </a>
    <?php endif; ?>
        <div class="row px-2 pt-3">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>Installer ID</th>
                            <th>Installer Name</th>
                            <th>State</th>
                            <th>Contact No.</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $installers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $installer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $state=App\Models\Installer::getInstallerStateName($installer->id);
                        ?>
                            <tr id="row_<?php echo e($installer->id); ?>">
                                <td><?php echo e($installer->installer_id); ?></td>
                                <td><?php echo e($installer->name); ?></td>
                                <td><?php echo e($state); ?></td>
                                <td><?php echo e($installer->phone); ?></td>
                                <td><?php echo e($installer->email); ?></td>
                                <td>
                                     <a class="label label-primary" href="javascript:void(0)" data-text="remove this installer from blacklist" onclick="changeStatus(<?php echo e($installer->id); ?>, <?php echo e($installer->blacklist); ?>,4)">
                                        <?php if($installer->blacklist === 1): ?> <span style="color:green">
                                       Active
                                        </span>
                                        <?php else: ?> <span style="color:red">
                                           Deacitve</a>
                                        </span> <?php endif; ?>
                                         </a>  
                                </td>
                               
                                <td>
                                    <a class="" href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/installer-detail/'.base64_encode($installer->id))); ?>"><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                    <?php if(Auth::getDefaultDriver() === 'mnre' || Auth::getDefaultDriver() === 'state-implementing-agency'): ?>
                                        <a class="" href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/installer/'.base64_encode($installer->id).'/edit')); ?>"><i class="fa-solid fa-pen" style="color:#085170"></i></a>
                                    <?php endif; ?>
                                   
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
    <script type="text/javascript">
       
        function changeStatus(id,status,type) {
         if(status==0)
         {
            var mess="Are you sure, you want to active?";
         }else{
             var mess="Are you sure, you want to de-active?";
         }

    if (confirm(mess)) {
       $.ajax({
                        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/change-status")); ?>',
                                type: "POST",
                                data: {id:id, status:status,type:type},
                                datatpe:'html',
                                success: function(response) {
                                $("#row_" + id).find("td:eq(5) ").html(response);
                                }
                        });
    }
    return false;
}
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/common/installerList.blade.php ENDPATH**/ ?>