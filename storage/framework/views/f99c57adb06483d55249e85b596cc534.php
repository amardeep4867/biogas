
<div class="container ">
    <H2 style="text-align:Center;">Small Biogas Plant Application(s)</H2>
       
        <table class="table " style="border:1px solid #dedede"><tbody>
       <tr style="text-align:center; background-color: #085170; color:#ffffff;">
        <th colspan="5" style="padding:10px;text-align:center;">Name of PIA - Rural Development Department</th>
       </tr>
       <tr>
            <th style="padding:10px;text-align:left;">Annual Target Allocated</th>
            <td style="padding:10px; #dedede;text-align:left;"><?php echo e($data['annualTarget']); ?></td>
            </tr>
            <tr style="text-align:left;background-color:#dedede">
           <th style="padding:10px; #dedede;text-align:left;">No of beneficiary for which CFA disbursed via DBT route</th>
            <th style="padding:10px; #dedede;text-align:left;"><?php echo e($data['no_of_beneficiary_cfa_disbursed']); ?></th>
            
        </tr>
         <tr style="text-align:left;">
           <th style="padding:10px;text-align:left;">Amount disbursed to biogas users via DBT route</th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['amount_disbursed_to_users']); ?></th>
           
        </tr>
         <tr style="text-align:left;background-color:#dedede">
           <th style="padding:10px;text-align:left;">No of Training & Type of Training Course</th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['trainings_biogas_plant_installed']); ?></th>
           
        </tr>
         <tr style="text-align:left;">
           <th style="padding:10px;text-align:left;">Cumulative total Nos. of villages covered under the Scheme so far</th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['cumulative_total_villages']); ?></th>
            
        </tr>
        <tr>
            <th style="padding:10px;text-align:left;">List</th>
            <th style="padding:10px;text-align:left;">General</th>
            <th style="padding:10px;text-align:left;">SC</th>
            <th style="padding:10px;text-align:left;">ST</th>
            <th style="padding:10px;text-align:left;">Total</th>
        </tr>
        <tr style="text-align:left; background-color:#dedede">
           <th style="padding:10px;text-align:left;">No of Biogas plants installed ( 1 to 25 M3)</th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['general_biogas_plant_installed']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['sc_biogas_plant_installed']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['st_biogas_plant_installed']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['total_1']); ?></th>
        </tr>
        <tr style="text-align:left;">
           <th style="padding:10px;text-align:left;">Cumulative biogas plant installed upto this reported month</th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['general_upto_biogas_plant_installed']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['sc_upto_biogas_plant_installed']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['st_upto_biogas_plant_installed']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['total_2']); ?></th>
        </tr>
        <tr style="text-align:left;background-color:#dedede"">
           <th style="padding:10px;text-align:left;">Nos. of Biogas plants connected with sanitary toilets</th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['general_biogas_sanitary_toilet']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['sc_biogas_sanitary_toilet']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['st_biogas_sanitary_toilet']); ?></th>
            <th style="padding:10px;text-align:center;"><?php echo e($data['total_3']); ?></th>
        </tr>
        <tr style="text-align:left;">
           <th style="padding:10px; #dedede;text-align:left;">No of plant connected with biogas slurry filter unit</th>
            <th style="padding:10px; #dedede;text-align:center;"><?php echo e($data['general_biogas_slurry_filter_unit']); ?></th>
            <th style="padding:10px; #dedede;text-align:center;"><?php echo e($data['sc_biogas_slurry_filter_unit']); ?></th>
            <th style="padding:10px; #dedede;text-align:center;"><?php echo e($data['st_biogas_slurry_filter_unit']); ?></th>
            <th style="padding:10px; #dedede;text-align:center;"><?php echo e($data['total_4']); ?></th>
        </tr>
         
        
        </tbody>
    </table> 

   
    
<?php /**PATH /home/biogas/resources/views/backend/state-implementing-agency/pdf/monthlyReportSmallBiogasPlantPDF.blade.php ENDPATH**/ ?>