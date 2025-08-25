    
<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', ' Proposal for Small Biogas Plants (1 M^3 to 25 M^3)'); ?>
<?php
                            
                            $color="";
                            $status="";
                            $status_data1="";
                            $status_data2="";
                            $status_data21="";
                            $status_data3="";
                            $status_data31="";
                            $status_data4="";
                            $status_data5="";
                            $status_data6="";
                            $status_data7="";
                            $status_data8="";
                            $status_data9="";

                            $biogas_plant_type=Config::get('constants.biogas_plant_type');

                            if($consumer['biogas_plant_type']==1)
                            {
                                $plant_type=$biogas_plant_type[$consumer['biogas_plant_type']];
                                $text1='Upload GST Bill with Beneficiary details';
                                $text2='Post Installation with BG Plant and User';
                            }
                            elseif($consumer['biogas_plant_type']==2)
                            {
                                $plant_type=$biogas_plant_type[$consumer['biogas_plant_type']];
                               $text1='Construction Phase (Mid - Installation)';
                               $text2='Post Installation with BG Plant and User'; 
                            }
                            elseif($consumer['biogas_plant_type']==3)
                            {
                                 $plant_type=$biogas_plant_type[$consumer['biogas_plant_type']];
                               $text1='Construction Phase (Mid - Installation)';
                               $text2='Post Installation with BG Plant and User';   
                            }
                            else
                            {
                                $plant_type='';
                                $text1='Construction Phase (Mid - Installation)';
                                $text2='Post Installation with BG Plant and User';    
                            }



                           if($consumer['status']==0)
                           {
                            $color="#000000";
                            $status='No Action';
                           }elseif($consumer['status']==1)
                           {
                            $color="green";
                            $status='Installer Assigned';
                           }
                           elseif($consumer['status']==2)
                           {

                             $small_biogas_application_cancel_reason_list=Config::get('constants.small_biogas_application_cancel_reason_list');

                             $installer_cancel_reason_arr=explode(',',$consumer['installer_cancel_reason']);
                            //  dd([$installer_cancel_reason_arr]);
                             $arr_value=[];
                             foreach($installer_cancel_reason_arr as $arr)
                             {
                                   $arr_value[]=$small_biogas_application_cancel_reason_list[$arr]; 
                             }
                             $arr_value=implode(', ',$arr_value);
                             $color="#808080";
                            $status='Cancelled';
                            $status_data1='Cancel Reason: ' .$arr_value;
                             $status_data2='Cancel Remarks:'.$consumer['installer_cancel_remarks'];                       
                              }
                           elseif($consumer['status']==3)
                           {
                            $color="green";
                            $status='Installation';
                           }
                           elseif($consumer['status']==4)
                           {
                            $color="green";
                            $status='Installation';
                            $status_data1='Biogas Plant Type:' .$plant_type;

                            $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/before/').'/'.$consumer['installer_upload_photo_before'];
                            $status_data2=$text1;                           
                           }
                           elseif($consumer['status']==5)
                           {
                            $color="green";
                            $status='Installation';
                            $status_data1='Biogas Plant Type: ' .$plant_type;
                            $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/before/').'/'.$consumer['installer_upload_photo_before'];
                            $status_data2=$text1;  
                             $status_data31 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/after/').'/'.$consumer['installer_upload_photo_after'];
                            $status_data3=$text2;  
                           }
                           elseif($consumer['status']==6)
                           {
                            $color="red";
                            $status='Assign Inspector';
                            if($consumer['biogas_plant_type'])
                            {
                            $status_data1='Biogas Plant Type: '.$plant_type;
                            }else
                            {
                                $status_data1='';
                            }
                            if(isset($consumer['reverify_installer_upload_photo_before']) && $consumer['reverify_installer_upload_photo_before'] != ''){
                                //  return 12346556464;
                                 $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/reverifyBefore/').'/'.$consumer['reverify_installer_upload_photo_before'];                              
                            
                              
                            $status_data31 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/reverifyAfter/').'/'.$consumer['reverify_installer_upload_photo_after'];
                            }else{
                                // return 7878888;
                                 $status_data21 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/before/').'/'.$consumer['installer_upload_photo_before'];                              
                            
                              
                            $status_data31 =  url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/installer/after/').'/'.$consumer['installer_upload_photo_after'];
                            }

                            $status_data2=$text1;  
                            $status_data3=$text2; 
                            if($SmallBiogasPlantInformation)
                            { 
                            $status_data4='Suitable Plant: ' .$SmallBiogasPlantInformation->suitable_plant;
                            $status_data5='Suitable Plant Size:' .$SmallBiogasPlantInformation->suitable_plant_size;  
                            $status_data6='User Service Cards:' .$SmallBiogasPlantInformation->user_service_cards;   
                            $status_data7='Contact Details:' .$SmallBiogasPlantInformation->contact_details;
                            if(isset($consumer['reverify_plant_lat']) && $consumer['reverify_plant_lat'] != ''){
                                $status_data8='Latitude:' .$consumer['reverify_plant_lat'];  
                                $status_data9='Longitude:' .$consumer['reverify_plant_long'];  
                            }else{
                                $status_data8='Latitude:' .$consumer['plant_lat'];  
                                $status_data9='Longitude:' .$consumer['plant_long'];    
                            }  
                            }
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==7)
                           {
                            $color="green";
                            $status='Inspector Assigned';
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==8)
                           {
                            $color="green";
                            $status='Application Cancelled by inspector';
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==9 || $consumer['inspector_status']==10)
                           {
                            $color="green";
                            $status='Installed and Verified';
                           }
                           if($consumer['status']==6 && $consumer['inspector_status']==11)
                           {
                            $color="orange";
                            $status='Returned to Inspector';
                           }
                           if($consumer['status']==7 && $consumer['inspector_status']==8)
                           {
                            $color="orange";
                            $status='Returned to Installer';
                           }
                            ?>
                            <style type="text/css">
                                .inspctr_asigns .select2-container{}
                                
                            </style>
<div class="col-md-12 ">
    <?php echo $__env->make('layouts.partials.backend._flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="frontPagesBox">
        <div class="box box-primary">

            <div class="box-body">

                <div class="card-header border-0">
                    <h3 class="card-title text-center"> Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25
                        M<sup>3</sup>) <br>
                        Application No. : <?php echo e($consumer['consumer_id'] ?? ''); ?>

                    </h3>
                    <br>

                </div>
               <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/download-small-biogas/'.$consumer['id'].'/downloadPDF?download=pdf')); ?>" class="btn btn-info pull-right mb-4">
    <span class="btn-icon-wrapper pr-2 opacity-7"><i class="fa fa-download fa-w-20"></i></span>Download PDF</a>
                    <div class="table-responsive" style="padding: 15px;
                         background: #ffffff;
                         border: 1px solid #dedede;
                         border-radius: 8px;
                         box-shadow: 0 0 15px #00000033;">
                    <form action="<?php echo e(url('state-implementing-agency/assignInstallerSmallBiogas')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="small_plant_id" value="<?php echo e($consumer->id); ?>">
                        <table class="table ">
                            <tr>
                                <td width="20%">Name </td>
                                <th width="30%"><?php echo e($consumer['name'] ?? ''); ?></th>
                                <td width="20%">Contact Number</td>
                                <th width="30%"><?php echo e($consumer['phone'] ?? ''); ?> </th>
                            </tr>
                            <tr>
                                <td>Email</td>
                                <th><?php echo e($consumer['email']); ?></th>
                                <td>Category</td>
                                <th style="padding-bottom: 20px!important;">
                                    <?php if($consumer->category == 'gen'): ?>
                                    <span>General</span>
                                    <?php elseif(($consumer->category == 'sc')): ?>
                                    <span>SC</span>
                                    <?php elseif(($consumer->category == 'st')): ?>
                                    <span>ST</span>
                                    <?php else: ?>
                                    <span>Not Defined</span>
                                    <?php endif; ?>
                                         </th>
                            </tr>
                            <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Address Details
                                    
                                </th>
                            </tr>
                            <tr>
                                <td>State</td>
                                <th><span class="approved_reject1"></span><span class="papproved"> <?php echo e($consumer['state_name'] ?? ''); ?> </span>
                                </th>
                                <td>District</td>
                                <th><?php echo e($consumer['district_name'] ?? ''); ?></th>                                       
                            </tr>

                            <tr>
                                <td>Sub District</td>
                                <th><?php echo e($consumer['sub_districts_name'] ?? ''); ?></th>
                                <td>Block</td>
                                <th><?php echo e($consumer['blocks_name'] ?? ''); ?> </th>
                                </th>
                            </tr>
                            <tr>
                                <td>Village</td>
                                <th><?php echo e($consumer['village_name'] ?? ''); ?> </th>
                                <td>Localbody Type</td>
                                <th>
                                    <?php if($consumer->localbody_type == '2'): ?>
                                    <span>Urban</span>
                                    <?php else: ?>
                                    <span>Rural</span>
                                    <?php endif; ?>
                                </th>
                            </tr>
                            <tr>
                                <td>Panchayat</td>
                                <th><?php echo e($consumer['localbody_name'] ?? ''); ?> 
                                    </th>
                                <td>Ward No.</td>
                                <th><?php echo e($consumer['ward_name'] ?? ''); ?></th>
                            </tr>
                            <tr>
                                <td>Post office</td>
                                <th><?php echo e($consumer['post'] ?? ''); ?> 
                                  </th>
                                <td>House No.</td>
                                <th style="padding-bottom: 20px!important;"><?php echo e($consumer['house_no'] ?? ''); ?> </th>
                            </tr>
                            <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Other Details
                                    
                                </th>
                            </tr>
                            
                            <tr>
                                <td>Do you require toilet linked biogas plants?</td>
                                <th>
                                    <?php if($consumer->toilet_linked == '1'): ?>
                                    <span>yes</span>
                                    <?php else: ?>
                                    <span>No</span>
                                    <?php endif; ?>
                               
                                </th>
                                <td>Do you already have a biogas plant installed?</td>
                                <th>
                                    <?php if($consumer->existing_biogas_plant == '1'): ?>
                                    <span>yes</span>
                                    <?php else: ?>
                                    <span>No</span>
                                    <?php endif; ?>
                                  </th>
                            </tr>
                            <tr>
                                <td>Do you require biogas slurry filter unit?</td>
                                <th>
                                    <?php if($consumer->slurry_filter_unit == '1'): ?>
                                    <span>yes</span>
                                    <?php else: ?>
                                    <span>No</span>
                                    <?php endif; ?>
                                </th>
                                <td>Number of cattle available</td>
                                <th ><?php if($consumer->cattle_available ==1): ?> <span>Yes</span><?php endif; ?> 
                                    <?php if($consumer->cattle_available == '1'): ?>
                                    <span>Big Buffaloe: <?php echo e($consumer['number_of_cattles']['BuffaloesBig'] ?? ''); ?> <br>
                                        Small Buffaloe: <?php echo e($consumer['number_of_cattles']['BuffaloesSmall'] ?? ''); ?><br>
                                        Big Cow: <?php echo e($consumer['number_of_cattles']['CowsBig'] ?? ''); ?><br>
                                        Small Cow: <?php echo e($consumer['number_of_cattles']['CowsSmall'] ?? ''); ?></span>
                                    <?php endif; ?>
                                </th>
                            </tr>
                            <tr>
                                <td colspan="4" style="padding-bottom: 20px!important;">Status: <strong style="color:<?php echo e($color); ?>"><?php echo e($status); ?></strong></td>
                            </tr>
                             <?php if(Auth::getDefaultDriver()=='state-implementing-agency'): ?>
                             <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Bank Details
                                    
                                </th>
                            </tr>
                             
                            <tr>
                                <td>Bank Account Name</td>
                                <th><?php echo e($bankDetail->bank_user_name??''); ?></th>
                                <td>Bank Name</td>
                                <th><?php echo e($bankDetail->bank_name??''); ?></th>
                            </tr>
                            <tr>
                                <td>Bank Address</td>
                                <th><?php echo e($bankDetail->branch_address??''); ?></th>
                                <td>Account No</td>
                                <th><?php echo e($bankDetail->bank_account_no??''); ?></th>
                            </tr>
                            <tr>
                                <td>Account Seeded to Aadhar</td>
                                <th><?php echo e($bankDetail->account_seeded_to_aadhar??''); ?></th>
                                <td>IFSC Code</td>
                                <th style="padding-bottom: 20px!important;"><?php echo e($bankDetail->ifsc_code??''); ?></th>
                            </tr>
                            <?php endif; ?>
                           <tr>
                             <?php if($consumer->installer_id): ?>
                             <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Installation Detail:
                                    
                                </th>
                            </tr>
                        
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Installer Name:</strong> <?php echo e($installerdetail->name); ?></p>
                                <p><strong>Installer Email:</strong> <?php echo e($installerdetail->email); ?></p>
                                <p><strong>Installer Contact No.:</strong> <?php echo e($installerdetail->phone); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="4" style="padding-bottom: 20px!important;">
                                <p><?php echo e($status_data1); ?></p>
                                <p><?php echo e($status_data2); ?>

                                <?php if($status_data21): ?> 
                                    <a class="btn btn-primary" href="<?php echo e($status_data21); ?>" target="_blank">View</a>
                                    <?php endif; ?>
                                </p>
                                <p><?php echo e($status_data3); ?>

                                     <?php if($status_data31): ?> 
                                    <a class="btn btn-primary" href="<?php echo e($status_data31); ?>" target="_blank">View</a>
                                    <?php endif; ?>
                                </p>
                                <p><?php echo e($status_data4); ?></p>
                                <p><?php echo e($status_data5); ?></p>
                                <p><?php echo e($status_data6); ?></p>
                                <p><?php echo e($status_data7); ?></p>
                                <p><?php echo e($status_data8); ?></p>
                                <p><?php echo e($status_data9); ?></p>
                            </td>
                        </tr>
                         <?php if($consumer->inspector_id): ?>
                         <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Inspection Detail:
                                    
                                </th>
                            </tr>
                        
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Inspector Name:</strong> <?php echo e($inspectordetail->name); ?></p>
                                <p><strong>Inspector Email:</strong> <?php echo e($inspectordetail->email); ?></p>
                                <p><strong>Inspector Contact No.:</strong> <?php echo e($inspectordetail->phone); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="4">
                                
                                <?php if($consumer['inspector_status']=='9' || $consumer['inspector_status']=='10'): ?>
                                <p><b>Inspector Inspections</b></p>
                                <p>Confirm the size: <?php echo e($inspection->confirm_size??''); ?></p>
                                <p>Confirm the application no.: <?php echo e($inspection->confirm_application_no??''); ?></p>
                                <p>Name of the Installer: <?php echo e($inspection->confirm_installer_name??''); ?></p>
                                <p>Confirm Bank Account: <?php echo e($inspection->confirm_account_details??''); ?></p>
                                <p>Quality of biogas construction/Installation/Biogas plant: <?php echo e($inspection->quality_of_biogas_plant??''); ?></p>
                                <p>Installed Biogas plant linked with sanitary toiled: <?php echo e($inspection->linked_sanitary_toilet??''); ?></p>
                                <p>The installed biogas linked with slurry filter unit: <?php echo e($inspection->linked_slurry_filter_unit??''); ?></p>
                                <p>Is the flame quality at biogas stove good: <?php echo e($inspection->flame_quality_biogas_stove??''); ?></p>
                                <p>Whether use has started biogas plant for cooking: <?php echo e($inspection->biogas_plant_cooking??''); ?></p>
                                <p>Quality of digested slurry at outlet/slurry tank: <?php echo e($inspection->quality_slurry_tank??''); ?></p>
                                <p>Did the installer provide the double burner stove: <?php echo e($inspection->service_cards??''); ?></p>
                                <p>Whether user service cards given by the installer: <?php echo e($inspection->service_cards??''); ?></p>
                                <?php
                                if(isset($inspection->reinspected_installed_plant_image) && $inspection->reinspected_installed_plant_image !=''){
                                    $installed_plant_image= $inspection->reinspected_installed_plant_image??'';
                                    $inspectorVarification=url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/inspector/Reverification/').'/'.$installed_plant_image;
                                }else{
                                    $installed_plant_image= $inspection->installed_plant_image??'';
                                    $inspectorVarification=url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/inspector/varification/').'/'.$installed_plant_image;
                                }
                                $completion_certificate=$inspection->completion_certificate??'';
                                $completionCertificate=url('storage/documents/systems/smallBiogas/'.$consumer['id'].'/inspector/completion_certificate/').'/'.$completion_certificate;
                               
                                ?>
                                <p>Geo tagged with inspector and biogas user in front of biogas plant
                                    <a href="<?php echo e($inspectorVarification); ?>" target="_blank" class="btn btn-primary">View</a>
                                </p>
                                <?php endif; ?>
                                 <?php if($consumer['inspector_status']=='10'): ?>
                                 <p>Completion Certificate <a href="<?php echo e($completionCertificate); ?>" target="_blank" class="btn btn-primary">View</a></p>
                                 <?php endif; ?>
                            </td>
                        </tr>
                       
                        <?php if($consumer->is_verified): ?>
                         <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">SNA Verification:
                                </th>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Verification Status:</strong>
                                    <?php 
                                    if($consumer->is_verified==1)
                                    {
                                        $verify='To be Verified';
                                    }
                                    elseif($consumer->is_verified==2)
                                    {
                                        $verify='Verified';
                                    }
                                    elseif($consumer->is_verified==3)
                                    {
                                        $verify='Rejected';
                                    }elseif($consumer->is_verified==4)
                                    {
                                        $verify='Returned to Inspector';
                                    }
                                    else{
                                       $verify='Pending';  
                                    }
                                    ?>
                                 <?php echo e($verify); ?></p> <?php if($consumer->is_verified==2): ?> 
                                    
                                    <?php endif; ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php if($consumer->is_subsidy): ?>
                         <tr colspan="4" >
                                <th class="" colspan="4" style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;">Subsidy Status:
                                </th>
                            </tr>
                           <tr>
                            <td colspan="4"> 
                                <p><strong>Subsidy Status:</strong>
                                    <?php 
                                    if($consumer->is_subsidy==0)
                                    {
                                        $subsidy='Subsidy to be disbursed';
                                    }
                                    elseif($consumer->is_subsidy==1)
                                    {
                                        $subsidy='Subsidy Disbursed';
                                    }
                                    ?>
                                 <?php echo e($subsidy); ?></p>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                              <?php if(Auth::getDefaultDriver()=='state-implementing-agency' && ($consumer->sna_id==Auth::user()->id || $consumer->sna_id=='')): ?>
                              <?php if($consumer->status<6 && $consumer->status!='2' && $consumer->beneficiary_id!=0): ?>
                              
                            <tr>
                                <td><strong>Installer Assign</strong> <span class="error">*</span></td>
                                <th colspan="2">
                                   <select class='form-control custom-select' name="installer_id" required id="installer_id">
                                       <option value="">Assign Installer</option>
                                       <?php $__currentLoopData = $installers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $installer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($installer->id); ?>"><?php echo e($installer->name . ' (' . $installer->email .' - '.$installer->installer_id. ')'); ?></option>
                                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                   </select>
                                </th>
                            </tr>  
                            <tr>
                                <td></td>
                                <th colspan="3">
                                    <input type="submit"  class="btn btn-success" name="submit" id="submit" value="Assign Installer">
                                </th>
                            </tr>
                              <?php endif; ?>
                            <?php endif; ?>

                        </table>
                              </form>
                        <!-- Inspector Part  -->
                         <?php if($consumer->status==6 && $consumer->inspector_status!='10' && $consumer->inspector_status!='11'): ?>
                         <form action="<?php echo e(url('state-implementing-agency/assignInspectorSmallBiogas')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="small_plant_id" value="<?php echo e($consumer->id); ?>">
                    <table class="table">
                            <tr class="inspctr_asigns">
                                <td colspan="4"><label class="pb-2" ><strong>Inspector Assign</strong> <span class="error">*</span></label>
<select class='form-control' name="inspector_id" required id="inspector_id">
                                       <option value="">Assign Inspector</option>
                                       <?php $__currentLoopData = $inspectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inspector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($inspector->id); ?>"><?php echo e($inspector->name . ' (' . $inspector->email . ' - '.$inspector->inspector_id. ')'); ?></option>
                                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                   </select>
                                   <input type="submit" class="btn btn-success mt-3 mb-4" name="submit" id="submit" value="Assign Inspector">
                                </td>
                                
                            </tr>
                            <tr>
                                <td></td>
                                <th colspan="4" class="">
                                    
                                </th>
                            </tr>
                           
                        </table>
                    </form>
                    <?php endif; ?>
                     <!-- Verified Part  -->
                         <?php if($consumer->status==6 && $consumer->inspector_status=='10' && $consumer->is_verified!='2'&& $consumer->is_verified!='3'&& $consumer->is_verified!='4'): ?>
                         <form action="<?php echo e(url('state-implementing-agency/verifyBySna')); ?>" method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="small_plant_id" value="<?php echo e($consumer->id); ?>">
                    <table class="table">
                            <tr class="inspctr_asigns">
                                <td colspan="4"><label class="pb-2" ><strong>Verification Outcome</strong> <span class="error">*</span></label>
<select class='form-control' name="is_verified" required id="is_verified">
                                        
                                        
                                        <option value="2"  <?php if($consumer->is_verified=='2'): ?> selected <?php endif; ?>>Verified</option>
                                        <?php if($consumer->sna_return_count == 0): ?>
                                        <option value="4"  <?php if($consumer->is_verified=='4'): ?> selected <?php endif; ?>>Return to inspector</option>
                                        <?php endif; ?>
                                        <option value="3"  <?php if($consumer->is_verified=='3'): ?> selected <?php endif; ?>>Rejected</option>
                                   </select>
                                   <div id="vYDoc"></div>
                                   <div id="vDropdown"></div>
                                   <input type="submit" class="btn btn-success mt-3 mb-4" name="submit" id="submit" value="Submit">
                                </td>
                                
                            </tr>
                            <tr>
                                <td></td>
                                <th colspan="4" class="">
                                    
                                </th>
                            </tr>
                           
                        </table>
                    </form>
                      <?php endif; ?>
<!-- Subsidy Part  -->
                         <?php if($consumer->status==6 && $consumer->inspector_status=='10' && $consumer->is_verified=='2' && $consumer->is_subsidy!='1'): ?>
                         <form action="<?php echo e(url('state-implementing-agency/subsidyBySna')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="small_plant_id" value="<?php echo e($consumer->id); ?>">
                    <table class="table">
                            <tr class="inspctr_asigns">
                                <td colspan="4"><label class="pb-2" ><strong>Subsidy Status</strong> <span class="error">*</span></label>
<select class='form-control' name="is_subsidy" required id="is_subsidy">
                                        <option value="0" <?php if($consumer->is_subsidy=='0'): ?> selected <?php endif; ?>>Subsidy to be disbursed</option>
                                        <option value="1" <?php if($consumer->is_subsidy=='1'): ?> selected <?php endif; ?>>Subsidy Disbursed</option>
                                   </select>
                                   <input type="submit" class="btn btn-success mt-3 mb-4" name="submit" id="submit" value="Subsidy">
                                </td>
                                
                            </tr>
                            <tr>
                                <td></td>
                                <th colspan="4" class="">
                                    
                                </th>
                            </tr>
                           
                        </table>
                    </form>
                      <?php endif; ?>




                    </table>
                    <?php if(count($complains)>0): ?>
                    <p style="padding: 4px 10px!important;
    color: #ffffff;
    font-size: 16px;
    background: #3994bb;
    font-weight: 500;"><strong>Complain List</strong></p>
                    
                    <div class="table-responsive">
                     <table class="table table-bordered table-striped">
                            <thead>
                        <tr style="background: #f1feff;">
                            <th>Application No.</th>
                            <th>Complaint Raised On</th>
                            <th>Working Status</th>
                            <th>Complain Reason</th>
                            <th>Complain Type</th>
                            <th>Visit Time</th>
                            <th>Contact Number</th>
                            <th>Complain Status</th>
                            <th>Complaint Resolved Date</th>
                           <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php $__currentLoopData = $complains; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complain): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        if($complain->complain_status=='1')
                        {
                         $complain_resolved_date=date('d M Y h:i A',strtotime($complain->complain_resolved_date));
                        }else{
                          $complain_resolved_date='';  
                        }
                        ?>
                        <tr>
                            <td><?php echo e($complain->application_no); ?></td>
                            <td><?php echo e(date('d M Y',strtotime($complain->complain_date))); ?></td>
                            <td><?php echo e($workingStatus[$complain->working_status]); ?></td>
                            <td><?php echo e($complainReasons[$complain->complain_reasons]); ?></td>
                            <td><?php echo e($complainType[$complain->complain_type]); ?></td>
                            <td><?php echo e(date('d M Y h:i A',strtotime($complain->site_visit_date_time))); ?></td>
                             <td><?php echo e($complain->contact_number); ?></td>
                             <td><?php if($complain->complain_status=='1'): ?> Closed <?php else: ?> Open <?php endif; ?></td>
                             <td><?php echo e($complain_resolved_date); ?></td>
                              <td><a class="" data-bs-toggle="modal" data-bs-target="#myModal" onclick="popup(<?php echo e($complain->id); ?>)"><i class="fa-solid fa-eye" style="color:#085170"></i></a></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                        </table>
                    </div>
                       <?php endif; ?>
                        <table>
                             <tr>
                                <td></td>
                                <th colspan="3">
                                    <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/small-biogas-list/')); ?>"<button type="button" class="btn btn-primary">Back</button></a>
                                </th>
                            </tr>
                        </table>
                    </div>
              
            </div>

        </div>
    </div>
</div>
<!-- ///popup /// -->
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Details</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <!-- Modal body -->
      <div class="modal-body">
        
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
 <script type="text/javascript">
    function popup(id)
    { 
      $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
  
      $.ajax({
        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajax-complain-detail")); ?>',
        type: "POST",
        data: {complain_id:id},
        datatype:'html',
        success: function( response ) {
            if(response)
            {
           $('.modal-body').html(response);
       }

        }
       });
    }
</script>

<script type="text/javascript">
function installerDistrict(district_id){
$.ajax({
        url: '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/ajaxInstallerListDistrictWise")); ?>',
        type: "post",
        data: {district_id:district_id},
        datatype:'json',
        success: function( response ) {
            if(response)
            {
               let dataArray=response.data;
               let html = "<option value=''>Select</option>";
    $.each(dataArray, (index, node) => {
        html += '<option value="' + node.id + '">' + node.name +' (' + node.email + ')'+ "</option>";
    });
    $("#installer_id").html(html);
              
          
         }
     }
 })
}
$(document).ready(function(){   
  $("#is_verified").change(function(){
    var is_verified = $(this).val();

    if (is_verified == '3' || is_verified == '4') { 
        var actionText = (is_verified == '3') ? "reject" : "return to inspector";
        var docReason = (is_verified == '3') ? "document" : "reason";

        if (confirm("Are you sure you want to " + actionText + "? Once confirmed, a " + docReason + " will be required.")) {
            showRejectionOptions(is_verified);
        } else {
            $("#is_verified").val(""); // Reset selection if canceled
            $("#vDropdown").empty();
            $("#vYDoc").empty();
        }
    } else {
        $("#vDropdown").empty();  
        $("#vYDoc").empty();  
    }
  });

  function showRejectionOptions(is_verified) {
    var htmlContent = "";
    // if (is_verified == '3') { 
    // Common document upload input for both cases
    htmlContent += '<br><input type="file" id="VDoc" required class="form-control" name="verification_doc">';
    // }
    if (is_verified == '4') { 
        // If Rejected, show checkboxes with reasons
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" name="rejection_reason" value="Not valid"> Not valid</label>';
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" name="rejection_reason" value="Picture not clear"> Picture not clear</label>';
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" name="rejection_reason" value="Incorrect details"> Incorrect details</label>';
        htmlContent += '<br><label><input type="checkbox" class="reason-checkbox" id="otherReason" value="Other"> Other</label>';
        htmlContent += '<br><input type="text" id="otherText" name="other_reason_text" class="form-control mt-2" placeholder="Enter reason" style="display:none;">';
    }  

    $("#vDropdown").html(htmlContent);
  }

  // Ensure only one checkbox is selected at a time
  $(document).on("change", ".reason-checkbox", function() {
    $(".reason-checkbox").not(this).prop("checked", false);

    if ($("#otherReason").is(":checked")) {
        $("#otherText").show().attr("required", true);
    } else {
        $("#otherText").hide().removeAttr("required");
    }
  });

});

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/common/smallBiogasPlantDisplay.blade.php ENDPATH**/ ?>