<?php $__env->startSection('content'); ?>
<?php $__env->startSection('button'); ?>
    
<?php $__env->stopSection(); ?>
<div class="text-start pb-2"><h4>SIA List</h4></div>

<?php $__env->startSection('title', 'State Implementing Agencies'); ?>
<div class="col-md-12 main_table_form mt-3">
<div class="box box-primary">
    <div class="box-body">
        <form action="<?php echo e(url(Auth::getDefaultDriver().'/state-implementing-agency-list')); ?>" method="post"><?php echo csrf_field(); ?>
            <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                  <div class="col-md-3 filter_states">
                    <label>State</label>
                    <select class="form-control" name="filter[state]">
                        <option selected value="All">All</option>
                        <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($state['code']); ?>" <?php if($state['code'] == @$filters['state']): ?> selected <?php endif; ?>><?php echo e($state['name']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25" type="submit">Filter</button>
                </div>
            </div>
        </div>
        </form>
            <div class="row px-2">
                <div class="col-md-12 inner_table_form table-responsive">
                    <a href="<?php echo e(URL::to('/mnre/create-state-implementing-agency')); ?>" class="btn btn-info pull-right">
        <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD STATE IMPLEMENTING AGENCY
    </a>
                    <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                        <thead>
                            <tr style="background: #ffffff;">
                                <th>Agency ID</th>
                                <th>Agency Name</th>
                                <th>State</th>
                                <th>Contact Person</th>
                                <th>Contact No.</th>
                                 <th>Username</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $stateImplementingAgencyUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                            $state=App\Models\StateImplementingAgencyUser::getAllStatesSIA($user->id);
                           
                            ?>
                            <tr id="row_<?php echo e($user->id); ?>">
                                <td><?php echo e($user->state_implementing_agency_id); ?></td>
                                <td><?php echo e($user->name); ?></td>
                                <td><?php echo e($state[0]->state_name); ?></td>
                                <td><?php echo e($user->contact_person); ?></td>
                                <td><?php echo e($user->phone); ?></td>
                                <td><?php echo e($user->username); ?></td>
                                <td><?php echo e($user->email); ?></td>
                                <td><a class="label label-primary" href="javascript:void(0)" data-text="remove this installer from blacklist" onclick="changeStatus(<?php echo e($user->id); ?>, <?php echo e($user->status); ?>)">
                                        <?php if($user->status === '1'): ?> <span style="color:green">
                                       Active
                                        </span>
                                        <?php else: ?> <span style="color:red">
                                           Deacitve</a>
                                        </span> <?php endif; ?>
                                         </a>  </td>
                                <td>
                                    <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/state-implementing-agency-detail/'.base64_encode($user->id))); ?>" class="" ><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                    <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/state-implementing-agency/'.base64_encode($user->id).'/edit')); ?>" class="" ><i class="fa-solid fa-pen" style="color:#085170"></i></a>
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
</div>
<?php echo $__env->make('layouts.partials.backend._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
    <script type="text/javascript">
        function changeStatus(id,status) {
         if(status==0)
         {
            var mess="Are you sure, you want to active SNA?";
         }else{
             var mess="Are you sure, you want to de-active SNA?";
         }
    if (confirm(mess)) {
       $.ajax({
                        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/sna/change-status")); ?>',
                                type: "POST",
                                data: {id:id, status:status},
                                datatpe:'html',
                                success: function(response) {
                                $("#row_" + id).find("td:eq(7) ").html(response);
                                }
                        });
    }
    return false;
}
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/common/stateImplementingAgencyList.blade.php ENDPATH**/ ?>