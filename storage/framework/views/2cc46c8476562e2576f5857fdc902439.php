<?php $__env->startSection('content'); ?>

<?php $__env->startSection('title', 'Beneficiaries'); ?>
<div class="text-start pb-2"><h4>Beneficiary List</h4></div>
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
          <?php if(Auth::getDefaultDriver() === 'mnre'): ?>
        <form action="<?php echo e(url(Auth::getDefaultDriver().'/beneficiary-list')); ?>" method="post"><?php echo csrf_field(); ?>
            <div class="row pb-3">
                <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                <div class="col-md-2 filter_states">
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
              
            </div>
        </form>
   <?php endif; ?>
        <div class="row px-2">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>ID</th>
                            <th>Beneficiary Name</th>
                            <th>State</th>
                            <th>District</th>
                            <th>Contact No.</th>
                            <th>Email</th>
                            <th>Registered Date</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $beneficiaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficiary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($beneficiary->id); ?></td>
                            <td><?php echo e($beneficiary->name); ?></td>
                            <td><?php echo e($beneficiary->state); ?></td>
                            <td><?php echo e($beneficiary->district); ?></td>
                            <td><?php echo e($beneficiary->contact_number); ?></td>
                            <td><?php echo e($beneficiary->email); ?></td>
                            <td><?php echo e(date('d M Y',strtotime($beneficiary->created_date))); ?></td>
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
    $(document).ready(function () {
        $('.select2').select2({
            placeholder: 'Associate inspectors'
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/common/beneficiaryList.blade.php ENDPATH**/ ?>