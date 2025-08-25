<?php $__env->startSection('content'); ?>
<?php $__env->startSection('button'); ?>

<?php $__env->stopSection(); ?>

<a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/create-manage-target')); ?>" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD Target List
</a>
<a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/manage-target/downloadPDF?download=pdf')); ?>" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-download fa-w-20"></i></span>   Download PDF
</a>
<?php $__env->startSection('title', 'Manage Target List'); ?>
<div class="col-md-12 main_table_form mt-3">
<div class="box box-primary ">
    <div class="box-body">
        <form action="<?php echo e(url(Auth::getDefaultDriver().'/manage-target-list')); ?>" method="post"><?php echo csrf_field(); ?>
            <div class="row pb-3">
                <div class="col-md-3 filter_states">
                    <label>State</label>
                    <select class="form-control select2" name="filter[state]">
                        <option selected value="All">All</option>
                        <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($state['code']); ?>" <?php if($state['code'] == @$filters['state']): ?> selected <?php endif; ?>><?php echo e($state['name']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3 pt-4">
                    <button class="btn  btn-info pull-right mt-25">Filter</button>
                </div>

            </div>
        </form>
        <div class="row px-2">
            <div class="col-md-12 inner_table_form table-responsive">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>State</th>
                            <th>PIA</th>
                            <th>General</th>
                            <th>SC</th>
                            <th>ST</th>
                            <th>Total</th>
                            <th>BGP Sanitary Toilet</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $targets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr id="row_<?php echo e($user->id); ?>">
                            <td><?php echo e($user->state_name); ?></td>
                            <td><?php echo e($user->state_pia); ?></td>
                            <td><?php echo e($user->general); ?></td>
                            <td><?php echo e($user->sc); ?></td>
                            <td><?php echo e($user->st); ?></td>
                            <td><?php echo e($user->general+$user->sc+$user->st); ?></td>
                            <td><?php echo e($user->bgp_sanitary_toilet); ?></td>
                            <td>
                                <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/manage-target-list/'.base64_encode($user->id).'/edit')); ?>" class=""><i class="fa-solid fa-pen" style="color:#085170"></i></a>
                                <a  onclick="deleteTarget(<?php echo e($user->id); ?>)" class="btn btn-primary-hallow btn-xs"><i class="fa-solid fa-trash-can" style="color:red"></i></a>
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
<?php echo $__env->make('layouts.partials.backend._modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('layouts.partials.backend._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script>
 function deleteTarget(id){
    if (confirm("Do you want to delete")) {
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
      $.ajax({
         url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/deleteTarget")); ?>',
        type: "post",
        data: {id:id},
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
            $('#row_'+id).remove();
            }
        }
       });
} 

}

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/manageTargetList.blade.php ENDPATH**/ ?>