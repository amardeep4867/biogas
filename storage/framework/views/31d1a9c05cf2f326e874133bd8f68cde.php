<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'MNRE Users'); ?>
<div >
<div class="box box-primary">
    <div class="box-body">
        <div class="row">
            <div class="col-md-12">
                <a href="<?php echo e(URL::to('mnre/create-mnre-user')); ?>" class="btn btn-info">
                    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span> Create MNRE User</a>
            </div>
            <div class="px-2 mt-3">
            <div class="col-md-12 main_table_form table-responsive">
                <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th width="10%">SNo.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>                      
                        <tr>
                            <td><?php echo e($key + 1); ?></td>
                            <td><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td><a href="<?php echo e(url('mnre/edit-mnre-user/'.base64_encode($user->id))); ?>"
                                    class="" title="Edit MNRE User"><i class="fa-solid fa-pen" style="color:#085170"></i></a>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/mnreUserList.blade.php ENDPATH**/ ?>