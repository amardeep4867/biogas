<?php $__env->startSection('content'); ?>

<div class="mt-5">
    <h3>Monthly Progress Report of Setting up small Biogas Plants ( for 1 to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class=" px-2 mt-3">
    <div class="col-md-6 inner_table_form">
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
               <form id="firstForm" method="post">
                <?php echo csrf_field(); ?>
               <tr>
                <td>
                <select class="form-control" name="state" id="state">
                    <option value="all" selected>All</option>
                     <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($state->code); ?>"><?php echo e($state->name); ?></option>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </select></td>
                <td>
                <select class="form-control" name="month" id="month">
                    <option value="">Select Month</option>
                     <?php $__currentLoopData = Config::get('constants.months'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($key); ?>" <?php if(date("m")==$key): ?> selected <?php endif; ?>><?php echo e($month); ?></option>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </select></td>
               <td><select class="form-control" name="year" id="year">
                    <option value="">Select Year</option>

                     <?php $__currentLoopData = Config::get('constants.years'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($year); ?>" <?php if(date("Y")==$year): ?> selected <?php endif; ?>><?php echo e($year); ?></option>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </select></td>
               <td><input type="submit" name="submit" class="btn btn-success" value="Proceed"></td>
           </tr> 
       </form>
            </tbody>
        </table>

    </div>

   <div style="height:20px;"></div>
   <div id=""></div>
   <button class="btn btn-primary" onclick="monthlyReportDownload()">Download</button>
   <div style="height:20px;"></div>

    <div class="col-md-12 inner_table_form" id="thirdDiv">
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
               <form method="post">
                <?php echo csrf_field(); ?>
               <tr>
               <th>Annual Target Allocated</th>
               <td id="ninth"></td>
           </tr> 
           <tr>
               <th>Amount disbursed to biogas users via DBT route </th>
                <td id="sixth"></td>
               
           </tr>
           <tr>
               <th>No of Training & Type of Training Course</th>
               <td id="seventh"></td>
               
           </tr>
           <tr>
                <th>No of beneficiary for which CFA disbursed via DBT route</th>
                <td id="fiveth"></td>

                
            </tr>
            <tr>
                <th>Cumulative total Nos. of villages covered under the Scheme so far</th>
                <td id="eighth"></td>
            </tr>
           <tr>
            <th style="color: grey"> List</th>
                 <th style="color: grey">General</th>
               <th style="color: grey">SC</th>
               <th style="color: grey">ST</th>
               <th style="color: grey">Total</th>
           </tr>
           <tr>
               <th>No of Biogas plants installed ( 1 to 25 M<sup>3</sup>)</th>
               <td id="first_1"></td>
               <td id="first_2"></td>
               <td id="first_3"></td>
               <td id="first_4"></td>
               
           </tr>
           <tr>
               <th>Cumulative biogas plant installed upto this reported month </th>
               <td id="second_1"></td>
               <td id="second_2"></td>
               <td id="second_3"></td>
               <td id="second_4"></td>              
           </tr>
           <tr>
               <th>Nos. of Biogas plants connected with sanitary toilets</th>
               <td id="third_1"></td>
               <td id="third_2"></td>
               <td id="third_3"></td>
               <td id="third_4"></td>               
           </tr>
           <tr>
               <th>No of plant connected with biogas slurry filter unit</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr>
          

           <tr>
               
               
           </tr>
           
          <!--  <tr>
               <th>Details of Biogas Training conducted with consultation of BDTC</th>
               <td id="fourth_1"></td>
               <td id="fourth_2"></td>
               <td id="fourth_3"></td>
               <td id="fourth_4"></td>              
           </tr> -->
            
           <tr>
               
               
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
</div>
</div>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script> 

$(document).ready(function(){
        var state=$('#state').val();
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
   data: {state:state,month:month,year:year},
   // contentType: false,
   //      cache: false,
   // processData:true,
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
          $('#fiveth').text(result.data.no_of_beneficiary_cfa_disbursed);
         $('#sixth').text(result.data.amount_disbursed_to_users);
         $('#seventh').text(result.data.trainings_biogas_plant_installed);
         $('#eighth').text(result.data.cumulative_total_villages);
         $('#ninth').text(result.data.annualTarget);
      },
     error: function() 
      {
    $("#err").html().fadeIn();
      }          
    });
  
});



    function monthlyReportDownload(){
        var url = '<?php echo e(URL::to("/".Auth::getDefaultDriver())); ?>';
         var state=$('#state').val();
         var month=$('#month').val();
         var year=$('#year').val();
          if(year=='' || month=='')
        {
            alert('Please select month and year both');
            return false;
        }
         window.location = url+'/ajax-monthly-report-small-biogas-plant-download?state='+state+'&month='+month+'&year='+year;
         
    }
     $("#firstForm").submit(function (e) {
        var state=$('#state').val();
        var month=$('#month').val();
        var year=$('#year').val();
        if(state=='' || year=='' || month=='')
        {
            alert('Please select state, month and year both');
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
          $('#fiveth').text(result.data.no_of_beneficiary_cfa_disbursed);
         $('#sixth').text(result.data.amount_disbursed_to_users);
         $('#seventh').text(result.data.trainings_biogas_plant_installed);
         $('#eighth').text(result.data.cumulative_total_villages);
         $('#ninth').text(result.data.annualTarget);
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




<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/monthlyReportSmallBiogas.blade.php ENDPATH**/ ?>