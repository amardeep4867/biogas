<html>
 <head>
    <meta http-equiv="content-type" content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
  </head>


<div class="container">
    
        <table>
             <tr><th colspan="2" style="color:green;font-size:20px;">Year-wise detail of small biogas plants (1 to 25M3)</th></tr>
            <tr><th><b>Name of State/UT</b></th><th><?php echo e($state_name); ?></th></tr>
            <tr><th><b>Name of the SND/ KVIC of the State</b></th><th><?php echo e($sna_name); ?></th></tr>
            <tr><th><b>District</b></th><th><?php echo e($district_name); ?></th></tr>
            <tr><th><b>Block/Taluka</b></th><th></th></tr>
            <tr><th><b>Report on website for the year</b></th><th><?php echo e($year); ?></th></tr>
            <tr><th><b>Total nos. Biogas Plants reported as complete in all respect</b></th><th><?php echo e($total_application); ?></th></tr>
            <tr><th><b>Date of putting the list on web-site</b></th><th></th></tr>
            <tr><th><b>Particulars of the beneficiaries viz</b></th><th></th></tr>
            <tr><th><b></b></th><th></th></tr>
            <tr><th><b></b></th><th></th></tr>
        </table>
        <table>
            <thead>
            <tr style="color:blue;">
            <th style="color:blue;"><b>Sl. No</b></th>
            <th style="color:blue;"><b>Name/ Father’s name/ Husband’s name of beneficiary</b></th>
            <th style="color:blue;"><b>Address</b></th>
            <th style="color:blue;"><b>Category</b></th>
            <th style="color:blue;"><b>Nos. of family members</b></th>
             <th style="color:blue;"><b>Nos. of cattles owned</b></th>
            <th style="color:blue;"><b>Size and Model of biogas plant and unique<br> identification mark/ code number of the biogas plant</b></th>
            <th style="color:blue;"><b>Date of commissioning of biogas plant</b></th>
            <th style="color:blue;"><b>MNRE subsidy</b></th>
            <th style="color:blue;"><b>State Subsidy(if any)</b></th>
            <th style="color:blue;"><b>Date and amount of subsidy disbursed through DBT</b></th> 
            <th style="color:blue;"><b>Name and address of registered Turn Key Agency/ Worker/ RET and mobile number</b></th>
            <th style="color:blue;"><b>Name of the Plant work supervising Officials<br> of the SND/ SNA/ KVIC   <br>who also verified the completion of biogas plant<br> for signing the Completion Certificate</b></th>
            <th style="color:blue;"><b>GPS coordinates ( lat./ Log.)</b></th>
            <th style="color:blue;"><b>Photograph of the real beneficiary<br> with the commissioned biogas<br> plant (three photos of three different<br> stages of construction and commissioning<br> to be kept in the record <br>along with Geo-tagging of Biogas Plant</b></th>
        </tr>

    </thead>
            <tbody>
             <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $consumer['number_of_cattles'] = json_decode($app->number_of_cattle, true);
           ?>
      <tr>
            <th><?php echo e($key+1); ?></th>
            <th><?php echo e($app->name); ?></th>
            <th><?php echo e($app->house_no.', '.$app->village_name.', '.$app->localbody_name.', '.$app->district_name.', '.$app->state_name); ?></th>
            <th><?php echo e($app->category); ?></th>
             <th></th>
             <th><?php echo e($consumer['number_of_cattles']['BuffaloesBig']+$consumer['number_of_cattles']['BuffaloesSmall']+$consumer['number_of_cattles']['CowsBig']+$consumer['number_of_cattles']['CowsSmall']); ?></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th><?php echo e($app->installer_name); ?></th>
            <th><?php echo e($sna_name); ?></th>
            <th></th>
            <th><?php echo e($app->lat_long); ?></th>     
            <th>  </th>
        </tr>    
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table> 

   
    
<?php /**PATH /home/biogas/resources/views/backend/mnre/pdf/yearlyReportPdf.blade.php ENDPATH**/ ?>