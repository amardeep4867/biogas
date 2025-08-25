<?php $__env->startSection('content'); ?>

<div class="mt-5">
    <h3>Year-wise detail of small biogas plants ( to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class=" px-2 mt-3">
    <div class="col-md-12 inner_table_form">
        <table id="stakeHoldersTable"  class="table table-bordered" style="width:100%">
            
            <tbody>
               <form  method="post" action="<?php echo e(url(Auth::getDefaultDriver().'/yearly-report-small-biogas-plant')); ?>">
                <?php echo csrf_field(); ?>
               <tr>
                <td>State Implementing Agencies <span class="error">*</span>
                <select class="form-control" name="filter[sna]" required id="sna">
                    <option value="" >Select</option>
                     <?php $__currentLoopData = $snas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sna): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($sna->id); ?>" <?php if($sna->id == @$filters['sna']): ?> selected <?php endif; ?>><?php echo e($sna->name.' ('.$sna->username.')'); ?></option>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </select></td>
                <td>State<span class="error">*</span><select class="form-control" required name="filter[state]" id="state_id" onchange="getDistrictByState(this.value,'')">
                    <option value="">Select State</option>
                      <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($state->code); ?>" <?php if($state->code == @$filters['state']): ?> selected <?php endif; ?>><?php echo e($state->name); ?></option>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </select></td>
              
               <td>District<span class="error">*</span><select class="form-control" required name="filter[district_id]" id="district_id" name="district_id">
                    <option value="">Select District</option>
                     <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($district->code); ?>" <?php if($district->code == @$filters['district_id']): ?> selected <?php endif; ?>><?php echo e($district->name); ?></option>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    
               </select></td>
               <td>Year <span class="error">*</span><select class="form-control" required name="filter[year]" id="year">
                    <option value="">Select Year</option>
                     <?php $__currentLoopData = Config::get('constants.years'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($year); ?>" <?php if(@$filters['year']==$year): ?> selected <?php endif; ?>><?php echo e($year); ?></option>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
               </select></td>
              <!--  <td>Localbodies <span class="error">*</span><select class="form-control" name="filter[year]" id="year">
                    <option value="">Select Local bodies</option>
                    
               </select></td> -->

               <td><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
           </tr> 
       </form>
            </tbody>
        </table>

    </div>

   <div style="height:20px;"></div>
   <div id=""></div>
   <a href="javascript:void(0)" id="dbtDownload" class="btn btn-info pull-right mt-25">Excel Download</a>
  
   <div style="height:20px;"></div>

    <div class="col-md-12 inner_table_form" id="thirdDiv">
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
              
               <tr>
               <th>Application No</th>
               <th>Name</th>
               <th>state</th>
               <th>District</th>
               <th>Category</th>
               <th>Number of Catles</th>
           </tr> 
           <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
           <?php
            $consumer['number_of_cattles'] = json_decode($application->number_of_cattle, true);
           ?>
           <tr>
               <td><?php echo e($application->consumer_id); ?></th>
               <td><?php echo e($application->name); ?></td>
               <td><?php echo e($application->state_name); ?></td>
               <td><?php echo e($application->district_name); ?></td>
               <td><?php echo e($application->category); ?></td>
               <td><?php echo e($consumer['number_of_cattles']['BuffaloesBig']+$consumer['number_of_cattles']['BuffaloesSmall']+$consumer['number_of_cattles']['CowsBig']+$consumer['number_of_cattles']['CowsSmall']); ?></td>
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
<span id="exceldata" style="display:none;"></span>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
<script> 
    $(document).ready(function(){
  $("#dbtDownload").click(function(){ 
    var sna=$('#sna').val();
    var year=$('#year').val();
    var state_id=$('#state_id').val();
    var district_id=$('#district_id').val();
    if(sna=='' || year=='' || state_id=='' || district_id=='')
    {
    alert('Please select sna,state,district and year both');
    return false;
    }
//var url = '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajax-year-wise-small-biogas-plant")); ?>'+'?sna='+sna+'&year='+year+'&state_id='+state_id+'&district_id='+district_id;
  //  $("#dbtDownload").attr("href", url);

    $.ajax({
        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajax-year-wise-small-biogas-plant")); ?>',
        type: "post",
        data: {sna:sna,state_id:state_id,district_id:district_id,year:year},
        datatype:'html',
          success: function(data) {
            alert(data);
            if (data.status == 'error') {
                $('#exceldata').html('Error');
            } else {
                $('#exceldata').html(data.result);
                ExportToExcel('xlsx');
            }
        }
 });
  });
});

function ExportToExcel(type, fn, dl) {

    var elt = document.getElementById('exceldata');
    var wb = XLSX.utils.table_to_book(elt,{
        sheet: "sheet1"
    });
    var wscols = [{
        wpx: 100
    }];
    wb['cols'] = wscols;
    return dl ?
        XLSX.write(wb, {
            bookType: type,
            bookSST: true,
            type: 'base64'
        }) :
        XLSX.writeFile(wb, fn || ('yearlyreport.' + (type || 'xlsx')));
}
 $(document).ready(function(){
  $("#sna").change(function(){ 
    var sna=$(this).val();
    $.ajax({
        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajax-get-states-by-sna")); ?>',
        type: "post",
        data: {sna:sna},
        datatype:'html',
          success: function(data) {
            var html_code = '';
              html_code += '<option value="">Select state</option>';
                $.each(data.result, function(key, value){
                 html_code += '<option value="'+value.code+'">'+value.name+'</option>';
                 });
            $('#state_id').html(html_code);  
            
        }
 });
  });
});
</script>
<?php $__env->stopPush(); ?>




<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/yearlyReportSmallBiogas.blade.php ENDPATH**/ ?>