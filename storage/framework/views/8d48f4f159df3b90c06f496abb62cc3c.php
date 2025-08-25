<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Create Manage Target'); ?>
<?php $editable = empty($editable) ? '' : $editable;
$snas=[];
if(old('state_pia'))
{
   $state_pia=old('state_pia');
   $state_id=old('state_id');
    $snas = DB::table('sia_state_mapping')->select('state_implementing_agency_users.id','state_implementing_agency_users.name')->join('state_implementing_agency_users','state_implementing_agency_users.id','sia_state_mapping.sia_id')->where('sia_state_mapping.state_id', '=', $state_id)->get()->toArray();    
}
 ?> 

<div class="row">
    
<div class="pagetitle">
                    <h1>Dashboard</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="http://localhost/biogas_live/beneficiary">Home</a></li>
                            <li class="breadcrumb-item active">Create Manage Target</li>
                        </ol>
                    </nav>
                </div>
    <div class="section dashboard">
        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="row ">
            <form action="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/save-manage-target')); ?>" id="submit-form" name="submit-form" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
               <div class="col-xxl-12 padding_left_right15">
                <div class="row form_cmn_stng">
                <div class="col-xxl-12">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="program_id"><?php echo e(__('State')); ?> <span class="error">*</span></label>
                                <select class="form-control <?php $__errorArgs = ['state_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="state_id" name="state_id" onchange="changeState(this.value)">
                                    <option value="">Select State</option>
                                    <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($state->code); ?>"  <?php echo e(($state->code) == (old('state_id')) ? 'selected' : ''); ?>><?php echo e($state->name); ?></option>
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
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="name"><?php echo e(__('State PIA')); ?> <span class="error">*</span></label>
                                <select class="form-control <?php $__errorArgs = ['state_pia'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="state_pia" id="state_pia">
                                    <option value="">Select</option>
                                     <?php $__currentLoopData = $snas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sna): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sna->id); ?>"  <?php echo e(($sna->id) == (old('state_pia')) ? 'selected' : ''); ?>><?php echo e($sna->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
                                </select>
                               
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
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="name"><?php echo e(__('Year')); ?> <span class="error">*</span></label>
                                <select class="form-control <?php $__errorArgs = ['year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="year" id="year">
                                    <option value="">Select</option>
                                     <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($year->id); ?>"  <?php echo e(($year->id) == (old('year')) ? 'selected' : ''); ?>><?php echo e($year->financial_year); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
                                </select>
                               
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
                    <div class=" col-xxl-12 inner_table_form mb-3">
                    <div class="row ">
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('General')); ?> <span class="error">*</span></label>
                                 <input type="number" class="form-control  <?php $__errorArgs = ['general'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> add_total" min='0'  name="general" id="general"  value="<?php echo e(old('general')); ?>" maxlength="10" autocomplete="off">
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
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('SC')); ?> <span class="error">*</span></label>
                                 <input type="number" class="form-control <?php $__errorArgs = ['sc'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> add_total" name="sc" id="sc" min='0' value="<?php echo e(old('sc')); ?>" maxlength="10" autocomplete="off">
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
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('ST')); ?> <span class="error">*</span></label>
                                 <input type="number" class="form-control <?php $__errorArgs = ['st'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> add_total" name="st" id="st" min='0'  value="<?php echo e(old('st')); ?>" maxlength="10" autocomplete="off">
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
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group pt-4" style=" font-weight:600; color:green">
                                <label  for="nodal"><?php echo e(__('Total')); ?> <span class="error"></span></label>
                                 <span id="total">0</span>
                            </div>
                        </div>
                        </div>
</div>
                        <div class="row">
                       <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal"><?php echo e(__('Target for sanitary Toilet`s linked BGP')); ?> <span class="error">*</span></label>
                                 <input type="number" class="form-control <?php $__errorArgs = ['bgp_sanitary_toilet'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="bgp_sanitary_toilet" id="bgp_sanitary_toilet" min='0'  value="<?php echo e(old('bgp_sanitary_toilet')??0); ?>" maxlength="10" autocomplete="off">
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
                    <div class="box-footer pt-3">
                    <input type="submit" class="btn btn-info pull-right" value="Submit">
                    </div>
                </div>
                </div>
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
        datatpe:'json',
        success: function( response ) {
             var html_code = '';
              html_code += '<option value="">Select SIA</option>';
                $.each(response.data, function(key, value){
                 html_code += '<option value="'+value.id+'">'+value.name+'</option>';
                 });
            $('#state_pia').html(html_code);      
              }
       });  
  }
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/createManageTarget.blade.php ENDPATH**/ ?>