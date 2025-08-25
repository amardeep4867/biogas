
<?php $__env->startSection('content'); ?>
<?php      
 ?>
<div class="mt-5">
    <h3>Monthly Progress Report of Setting up small Biogas Plants ( for 1 to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class=" px-2 mt-3">
    
   

    <div class="col-md-12 inner_table_form" id="thirdDiv">
        <p style="text-align: center;">Name of PIA - <?php echo e(Auth::user()->name); ?></p>
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
               <form method="post">
                <?php echo csrf_field(); ?>
               <tr>
               <th>Annual Target Allocated</th>
               
               <td><?php echo e($annualTarget); ?>

           </td>
           </tr> 
           
           
           <!-- <tr>
               <th>Outcomes of the conducted biogas training courses & response /issues of BDTC regarding assistance</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr> -->
       </form>
            </tbody>
        </table>
        
    </div>
    
    <table>
    <form action="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/create-monthly-report-small-biogas-plant')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <div class="col-md-12 inner_table_form">
        <!-- First Field -->

        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <label for="name" class="form-label">Month Year <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col">
                    <label for="month"><?php echo e(__('Month')); ?> <span class="error">*</span></label>
                    <select class="form-control <?php $__errorArgs = ['month'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="month" id="month">
                        <option value="">Select Month</option>
                        <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php echo e(old('month') == $key ? 'selected' : ''); ?>><?php echo e($val); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <?php $__errorArgs = ['month'];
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
                    <div class="col">
                    <label for="year"><?php echo e(__('Year')); ?> <span class="error">*</span></label>
                    <select class="form-control <?php $__errorArgs = ['year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="year" id="year">
                        <option value="">Select Year</option>
                        <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($year->id); ?>" <?php echo e(old('year') == $year->id ? 'selected' : ''); ?>><?php echo e($year->financial_year); ?></option>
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
        </div>
        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <label for="name" class="form-label">Amount disbursed to biogas users via DBT route <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control required" name="amount_disbursed"  placeholder="Total" autocomplete="off">
                <span class="text-danger"><?php echo e($errors->first('amount_disbursed')); ?></span>
            </div>
        </div>

        <!-- Second Field -->
        <div class="row mb-3 align-items-center">
            <div class="col-md-6">
                <label for="phone" class="form-label">No of Training & Type of Training Course <span class="text-danger">*</span></label>
            </div>
            <div class="col-md-6">
                <input type="number" class="form-control required" name="training_no" value="" placeholder="Total" autocomplete="off">
                <span class="text-danger"><?php echo e($errors->first('training_no')); ?></span>
            </div>
        </div>

        <!-- Third Field -->
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">No of beneficiary for which CFA disbursed via DBT route</label>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control" name="beneficiary_no_disbursed" placeholder="Total">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Cumulative total Nos. of villages covered under the Scheme so far</label>
            </div>
            <div class="col-md-6">
                <input type="text" class="form-control" name="villages_covered_total" placeholder="Total">
            </div>
        </div>
        <button type="submit" class="mt-1 btn btn-success" >Submit</button>
    </div>
</form>
    </table>


</div>
</div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
    
    function monthlyReportDownload(){
        var url = '<?php echo e(URL::to("/".Auth::getDefaultDriver())); ?>';
         var month=$('#month').val();
         var year=$('#year').val();
          if(year=='' || month=='')
        {
            alert('Please select month and year both');
            return false;
        }

         window.location = url+'/ajax-monthly-report-small-biogas-plant-download?month='+month+'&year='+year;
         
    }

    $(document).ready(function(){
        var month=$('#month').val();
        var year=$('#year').val();
        $.ajaxSetup({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
  
  $.ajax({
   url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajax-monthly-report-small-biogas-plant")); ?>',
   type: "POST",
   data: {month:month,year:year},
   
   datatype:JSON,
   success: function(result)
      {
         $('#addMonth').val(result.month);
         $('#addYear').val(result.year);
         $('#first_1').text(result.data.general_biogas_plant_installed);
         $('#first_2').text(result.data.sc_biogas_plant_installed);
         $('#first_3').text(result.data.st_biogas_plant_installed);
         $('#first_4').text(result.data.total_1);
         $('#second_1').text(result.data.general_upto_biogas_plant_installed);
         $('#second_2').text(result.data.sc_upto_biogas_plant_installed);
         $('#second_3').text(result.data.st_upto_biogas_plant_installed);
         $('#second_4').text(result.data.total_2);
         $('#third_1').text(result.data.general_biogas_sanitary_toilet);
         $('#third_2').text(result.data.sc_biogas_sanitary_toilet);
         $('#third_3').text(result.data.st_biogas_sanitary_toilet);
         $('#third_4').text(result.data.total_3);
         $('#fourth_1').text(result.data.general_biogas_slurry_filter_unit);
         $('#fourth_2').text(result.data.sc_biogas_slurry_filter_unit);
         $('#fourth_3').text(result.data.st_biogas_slurry_filter_unit);
         $('#fourth_4').text(result.data.total_4);
      },
     error: function() 
      {
    $("#err").html().fadeIn();
      }          
    });

    var total=0;
    $(".add_total").keyup(function(){
       var general = $('#general').val()!=''?$('#general').val():0;
    var st = $('#sc').val()!=''?$('#sc').val():0;
    var sc = $('#st').val()!=''?$('#st').val():0;
         total = parseInt(general)+parseInt(st)+parseInt(sc);
        
       $('#total').text(total);
    });
  
});


     $("#firstForm").submit(function (e) {

        var month=$('#month').val();
        var year=$('#year').val();
        if(year=='' || month=='')
        {
            alert('Please select month and year both');
            return false;
        }


       
    $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  
  $.ajax({
   url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajax-monthly-report-small-biogas-plant")); ?>',
   type: "POST",
   data: new FormData(this),
   contentType: false,
        cache: false,
   processData:false,
   datatype:JSON,
   success: function(result)
      {
         $('#addMonth').val(result.month);
         $('#addYear').val(result.year);
         $('#first_1').text(result.data.general_biogas_plant_installed);
         $('#first_2').text(result.data.sc_biogas_plant_installed);
         $('#first_3').text(result.data.st_biogas_plant_installed);
         $('#first_4').text(result.data.total_1);
         $('#second_1').text(result.data.general_upto_biogas_plant_installed);
         $('#second_2').text(result.data.sc_upto_biogas_plant_installed);
         $('#second_3').text(result.data.st_upto_biogas_plant_installed);
         $('#second_4').text(result.data.total_2);
         $('#third_1').text(result.data.general_biogas_sanitary_toilet);
         $('#third_2').text(result.data.sc_biogas_sanitary_toilet);
         $('#third_3').text(result.data.st_biogas_sanitary_toilet);
         $('#third_4').text(result.data.total_3);
         $('#fourth_1').text(result.data.general_biogas_slurry_filter_unit);
         $('#fourth_2').text(result.data.sc_biogas_slurry_filter_unit);
         $('#fourth_3').text(result.data.st_biogas_slurry_filter_unit);
         $('#fourth_4').text(result.data.total_4);
      },
     error: function(e) 
      {
    $("#err").html(e).fadeIn();
      }          
    });
  e.preventDefault();
 });
</script>

<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/state-implementing-agency/addMonthlyReportSmallBiogas.blade.php ENDPATH**/ ?>