<?php $__env->startSection('content'); ?>
<?php $__env->startSection('button'); ?>
    <?php if(Auth::getDefaultDriver() === 'mnre'): ?>
        <a href="<?php echo e(URL::to('mnre/create-inspector')); ?>" class="btn btn-info pull-right">
            <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD INSPECTOR
        </a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('title', 'Inspectors'); ?>
 <div class="text-start pb-2"><h4>Inspector List</h4></div>
<div class="col-md-12 main_table_form">

<div class="box box-primary">
    <div class="box-body">
<!--        <form action="<?php echo e(url(Auth::getDefaultDriver().'/inspector-list')); ?>" method="post"><?php echo csrf_field(); ?>
            <div class="row pb-3">
                <?php if(Auth::getDefaultDriver() === 'mnre'): ?>
                <div class="col-md-3 filter_states">
                    <label>State</label>
                    <select class="form-control select2" name="filter[state]">
                        <option selected value="All">All</option>
                        <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($state['code']); ?>" <?php if($state['code'] == @$filters['state']): ?> selected <?php endif; ?>><?php echo e($state['name']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-3 filter_states">
                    <label>Status</label>
                    <select class="form-control select2" name="filter[status]">
                        <option selected value="All">All</option>
                        <option value="PEND" <?php if(@$filters['status'] === 'PEND'): ?> selected <?php endif; ?>>Pending</option>
                        <option value="ASSO" <?php if(@$filters['status'] === 'ASSO'): ?> selected <?php endif; ?>>Associated</option>
                    </select>
                </div>
                
                <div class="col-md-3 pt-4">
                    <button class="btn btn-info pull-right mt-25">Filter</button>
                </div>
            </div>
        </form>-->
          <?php if(Auth::getDefaultDriver() ==='state-implementing-agency'): ?>
        <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/create-inspector')); ?>" class="btn btn-info pull-right">
            <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD INSPECTOR
        </a>
    <?php endif; ?>
        <div class="row px-2 pt-3">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>Inspector ID</th>
                            <th>Inspector Name</th>
                            <th>State</th>
                            <th>Contact No.</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $inspectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inspector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                         <?php
                            $state=App\Models\Inspector::getInspectorStateName($inspector->id);
                        ?>
                        <tr id="row_<?php echo e($inspector->id); ?>">
                            <td><?php echo e($inspector->inspector_id); ?></td>
                            <td><?php echo e($inspector->name); ?></td>
                            <td><?php echo e($state); ?></td>
                            <td><?php echo e($inspector->phone); ?></td>
                            <td><?php echo e($inspector->email); ?></td>
                             <td>
                                     <a class="label label-primary" href="javascript:void(0)" data-text="remove this installer from blacklist" onclick="changeStatus(<?php echo e($inspector->id); ?>,<?php echo e($inspector->blacklist); ?>,5)">
                                        <?php if($inspector->blacklist === 1): ?> <span style="color:green">
                                       Active
                                        </span>
                                        <?php else: ?> <span style="color:red">
                                           Deacitve</a>
                                        </span> <?php endif; ?>
                                         </a>  
                                </td>
                             <td>
                                  <a class="" href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/inspector-detail/'.base64_encode($inspector->id))); ?>"><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                  <a class="" href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/inspector/'.base64_encode($inspector->id).'/edit')); ?>"><i class="fa-solid fa-pen" style="color:#085170"></i></a>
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

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/common/inspectorList.blade.php ENDPATH**/ ?>