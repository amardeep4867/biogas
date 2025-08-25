<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Manage Target'); ?>
<?php $editable = empty($editable) ? '' : $editable; ?>
<div class="">
    <div class="col-md-12 main_table_form">
        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="box box-primary">
            <form action="<?php echo e(url('mnre/update-manage-target/'.$target->id)); ?>" id="submit-form" name="submit-form" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="program_id"><?php echo e(__('State')); ?> <span class="error">*</span></label>
                                <select class="form-control <?php $__errorArgs = ['state_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="state_id" name="state_id" disabled onchange="changeState(this.value)">
                                    <option value="">Select State</option>
                                    <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($state->code); ?>"  <?php echo e(($state->code) == ($target->state_id) ? 'selected' : ''); ?>><?php echo e($state->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['state_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                              <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                            </span>
                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name"><?php echo e(__('State PIA')); ?> <span class="error">*</span></label>
                                <input type="text"  class="form-control <?php $__errorArgs = ['state_pia'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="state_pia" id="state_pia" value="<?php echo e($sna_name); ?>">
                                <?php $__errorArgs = ['state_pia'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name"><?php echo e(__('Year')); ?> <span class="error">*</span></label>
                                <input type="text" disabled  class="form-control <?php $__errorArgs = ['year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="year" id="year" value="<?php echo e($years); ?>">
                                <?php $__errorArgs = ['year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" role="alert">
                        <strong><?php echo e($message); ?></strong>
                    </span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        </div>
                        <div class="row">
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('General')); ?> <span class="error">*</span></label>
                                 <input type="text" class="form-control  <?php $__errorArgs = ['general'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> add_total"  name="general" id="general"  value="<?php if(old('general')): ?>  <?php echo e(old('general')); ?> <?php else: ?> <?php echo e($target->general); ?> <?php endif; ?>" >
                                  <?php $__errorArgs = ['general'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($message); ?></strong>
                                    </span>
                                 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('SC')); ?> <span class="error">*</span></label>
                                 <input type="text" class="form-control <?php $__errorArgs = ['sc'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> add_total" name="sc" id="sc"  value="<?php if(old('sc')): ?>  <?php echo e(old('sc')); ?> <?php else: ?> <?php echo e($target->sc); ?> <?php endif; ?>">
                                  <?php $__errorArgs = ['sc'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($message); ?></strong>
                                    </span>
                                 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('ST')); ?> <span class="error">*</span></label>
                                 <input type="text" class="form-control <?php $__errorArgs = ['st'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> add_total" name="st" id="st"  value="<?php if(old('st')): ?>  <?php echo e(old('st')); ?> <?php else: ?> <?php echo e($target->st); ?> <?php endif; ?>">
                                  <?php $__errorArgs = ['st'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($message); ?></strong>
                                    </span>
                                 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        <div class="col-md-3 pt-4 pb-3">
                            <div class="form-group" style="color:green; font-weight:600">
                                <label for="nodal"><?php echo e(__('Total')); ?> <span class="error">*</span></label>
                                 <span id="total"><?php echo e($target->total); ?></span>
                            </div>
                        </div>
                       <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('Target for sanitary Toilet`s linked BGP')); ?> <span class="error">*</span></label>
                                 <input type="text" class="form-control <?php $__errorArgs = ['bgp_sanitary_toilet'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="bgp_sanitary_toilet" id="bgp_sanitary_toilet"  value="<?php echo e(old('bgp_sanitary_toilet')??$target->bgp_sanitary_toilet); ?>">
                                  <?php $__errorArgs = ['bgp_sanitary_toilet'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="invalid-feedback" role="alert">
                                        <strong><?php echo e($message); ?></strong>
                                    </span>
                                 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <input type="submit" class="btn btn-primary  pull-right" value="Submit">
                </div>
              
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script>
$(document).ready(function(){
    var total=0;
    $(".add_total").keyup(function(){
    var general = $('#general').val()!=''?$('#general').val():0;
    var st = $('#sc').val()!=''?$('#sc').val():0;
    var sc = $('#st').val()!=''?$('#st').val():0;
    total = parseInt(general)+parseInt(st)+parseInt(sc);
       $('#total').text(total);
    });
});
function changeState(state_id){
 $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
      $.ajax({
         url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/getSNA")); ?>',
        type: "post",
        data: {state_id:state_id},
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
             var html_code = '';
              html_code += '<option value="">Select SIA</option>';
                $.each(response.data, function(key, value){
                 html_code += '<option value="'+value.id+'">'+value.name+'</option>';
                 });
            $('#state_pia').html(html_code);      
       }
        }
       });  
  }
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/editManageTarget.blade.php ENDPATH**/ ?>