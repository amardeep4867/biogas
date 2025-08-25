<?php $__env->startSection('content'); ?>
<?php $__env->startSection('button'); ?>

<?php $__env->stopSection(); ?>
<?php  
$editable = empty($editable) ? '' : $editable;
$months=Config::get('constants.financial_months');
 ?> 
   <div class="text-start pb-2"><h4>DBT Monthly Data</h4></div>
   <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/create-dbt')); ?>" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD Monthly Data
</a>

<a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/dbt-insert-data')); ?>" class="btn btn-info pull-right">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-plus-circle fa-w-20"></i></span>   ADD Nil Monthly Data
</a>

<?php $__env->startSection('title', 'DBT'); ?>
<div class="col-md-12 main_table_form mt-3">
      <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="box box-primary ">
    <div class="box-body">
        <form action="<?php echo e(url(Auth::getDefaultDriver().'/dbt')); ?>" method="post"><?php echo csrf_field(); ?>
                     <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                      
                        <div class="col-md-3">
                            <label>Financial Year</label>
                             <select name="filter[financial_year]" id="financial_year" class="form-control">
                        <option value="">Select financial year</option>
                        
                        <option <?php if('2023-2024' == @$filters['financial_year']): ?> selected <?php endif; ?> value="2023-2024" >2023-2024</option>
                        <option <?php if('2024-2025' == @$filters['financial_year']): ?> selected <?php endif; ?> value="2024-2025" >2024-2025</option>
                        </select>
                            
                        </div>
                        <div class="col-md-3">
                            <label>Month</label>
                            <select name="filter[month]" id="month" class="form-control">
                            <option value="">Select Month</option>
                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option <?php if($key == @$filters['month']): ?> selected <?php endif; ?>  value="<?php echo e($key); ?>"><?php echo e($month); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                          
                        </div>
                        <div class="col-md-3">
                            <label>State</label>
                            <select name="filter[state_code]" id="state_id" class="form-control" onchange="fetchCities(this, 'district_id')">
                            <option value="" >Select State</option>
                                    <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($state->code); ?>" <?php if($state->code == @$filters['state_code']): ?> selected <?php endif; ?>><?php echo e($state->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                          
                        </div>
                        <div class="col-md-3">
                            <label>District</label>
                            <select class="form-control" id="district_id" name="filter[district_code]">
                          <option value="">Select</option>
<?php if(isset($districts)): ?>
 <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<option value="<?php echo e($district->code); ?>" <?php if($district->code==@$filters['district_code']): ?> selected <?php endif; ?> ><?php echo e($district->name); ?></option>
 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 <?php endif; ?>
                        </select>
                        </div>
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                              <div class="col-md-3 pull-right pt-4">
                            <a href="javascript:void(0)" id="dbtDownload" class="btn btn-info pull-right mt-25">Excel Download</a>
                        </div>
                    </div>
                </div>
                </form>
        <div class="row px-2">
            <div class="col-md-12 inner_table_form table-responsive">
                <table id="stakeHoldersTable" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr style="background: #ffffff;">
                            <th>State</th>
                            <th>District</th>
                            <th>Financial Year</th>
                           <!--  <th>Year</th> -->
                            <th>Month</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $dbts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dbt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr id="row_<?php echo e($dbt->id); ?>">
                             <td><?php echo e($dbt->state_name); ?></td>
                             <td><?php echo e($dbt->district_name); ?></td>
                            <td><?php echo e($dbt->financial_year); ?></td>
                            <!--  <td><?php echo e($dbt->year); ?></td> -->
                            <td><?php echo e($months[$dbt->month]); ?></td>
                            <td>
                                <?php if($dbt->is_submitted): ?>
                                <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/dbt/'.base64_encode($dbt->id).'/view')); ?>" class=""><i class="fa-solid fa-eye" style="color:#085170"></i></a>
                                <?php else: ?>
                                <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/dbt/'.base64_encode($dbt->id).'/edit')); ?>" class=""><i class="fa-solid fa-pen" style="color:#085170"></i></a>
                                <?php endif; ?>
                                <!-- <a  onclick="deleteTarget(<?php echo e($dbt->id); ?>)" class="btn btn-primary-hallow btn-xs"><i class="fa-solid fa-trash-can" style="color:red"></i></a> -->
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
<span id="exceldata" style="display:none;"></span>
</div>
<?php echo $__env->make('layouts.partials.backend._modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('layouts.partials.backend._scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script>
$(document).ready(function(){
  $("#dbtDownload").click(function(){
    var financial_year=$("#financial_year").val();
    var month=$("#month").val();
    var state_id=$("#state_id").val();
    var district_id=$("#district_id").val();
  //  $("#dbtDownload").attr("href", "https://coenvink.com/")
    $.ajax({
        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/dbtDownload")); ?>',
        type: "post",
        data: {financial_year:financial_year,month:month,state_id:state_id,district_id:district_id},
        datatype:'html',
          success: function(data) {
           // $('#loading-bg-ajax').addClass('hide');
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
        XLSX.writeFile(wb, fn || ('dbt.' + (type || 'xlsx')));
}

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

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/mnre/dbt.blade.php ENDPATH**/ ?>