<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Consumer Interest Form'); ?>
<?php $docBaseUrl =Auth::getDefaultDriver().'/preview-docs/BioDocument/';
?>
<style>
    .error{color: red};
     
     .pading_top15_btm_5{padding-top: 15px; padding-bottom: 5px;}
    </style>
<div class="container-fluid">
    <div class="row">
        <div class="pagetitle">
            <h1>Medium Biogas Plants</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/')); ?>">Home</a></li>
                    <li class="breadcrumb-item active">Proposal for Medium Biogas Plant (Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>) -
                        upto 10kw</li>
                </ol>
            </nav>
        </div>
        <?php if(session()->has('message')): ?>
        <div class="alert alert-success">
            <?php echo e(session()->get('message')); ?>

        </div>
        <?php endif; ?>
        <section class="section dashboard manage_form_height">
            <div class="row">
                <form id="consumerInterestForm" action="<?php echo e(URL::to(Auth::getDefaultDriver().'/mediumBiogasPlants')); ?>"
                    method="POST" enctype="multipart/form-data" onSubmit="return validate();">
                    <?php echo csrf_field(); ?>
                    <h4 class="pb-3">Proposal for Medium Biogas Plant (Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>) Project - upto 10kw
                        </h2>
                        <div class="col-lg-12 form_main_stng">
                            <div class="row form_cmn_stng">
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;"  class="pading_top15_btm_5" for="name"  >Name of state Govt. Nodal Deptt. / Nodal
                                            Agency / BDFTC/KVIC Or other Approved Organization
                                            <span class="error">*</span> 
                                        </label>

                                        <input type="text" class="form-control" name="organization_name"
                                           <?php if(old('organization_name')): ?> value="<?php echo e(old('organization_name')); ?>" <?php else: ?> value="<?php echo e($consumer['organization_name'] ?? ''); ?>" <?php endif; ?> placeholder="Name of state Govt. Nodal Deptt. / Nodal
                                            Agency.."  required title="Please enter organization name">
                                        <span class="text-danger"><?php echo e($errors->first('organization_name')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;"  class="pading_top15_btm_5" for="name"  >Address of state Govt. Nodal Deptt. / Nodal
                                            Agency / BDFTC/KVIC Or other Approved Organization
                                            <span class="error">*</span> 
                                        </label>
                                        <textarea class="form-control" name="organization_address" cols="30" rows="1"
                                            placeholder="Address Write here..." title="Please enter address" required><?php echo e($consumer['organization_address'] ?? ''); ?></textarea>
                                        <span class="text-danger"><?php echo e($errors->first('organization_address')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" for="name"  >State
                                            <span class="error">*</span> 
                                        </label>
                                       <select class="form-control" id="state_id" name="state_id"
                                                onchange="getDistrictByState(this.value,'')" required title="Please enter state">

                                                <option value="">Select State</option>
                                                <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($state->code); ?>"
                                                    <?php if(isset($consumer->
                                                    state_id) && $state->code==$consumer->state_id): ?>selected
                                                    <?php endif; ?>>
                                                    <?php echo e($state->name); ?>

                                                </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <span class="text-danger"><?php echo e($errors->first('state_id')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" ><?php echo e(__('District')); ?>

                                            <span class="error">*</span> 
                                      
                                        </label>
                                       <select class="form-control" id="district_id" name="district_id"
                                                onchange="getSubDistrictByDistrict(this.value,'')" required title="Please enter district">
                                                <option value="">Select District</option>
                                                
                                                 <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($district->code); ?>"
                                                    <?php if(isset($consumer->
                                                    district_id) && $district->code==$consumer->district_id): ?>selected
                                                    <?php endif; ?>>
                                                    <?php echo e($district->name); ?></option>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <span class="text-danger"><?php echo e($errors->first('district_id')); ?></span>
                                           
                                    </div>
                                </div> 
                                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" ><?php echo e(__('Sub District')); ?>

                                            <span class="error">*</span> 
                                        </label>
                                        <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['sub_district'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="sub_district_id"
                                                name="sub_district_id"
                                                required title="Please enter sub district">
                                            <option value="" selected disabled>Select Sub-District</option>
                                            <?php $__currentLoopData = $subDistrict; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($district->code); ?>" <?php if(isset($consumer->district_id) && $district->code==$consumer->sub_district_id): ?>selected
                                                    <?php endif; ?>>
                                                    <?php echo e($district->name); ?></option>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                            <span class="text-danger"><?php echo e($errors->first('sub_district_id')); ?></span>
                                            <?php endif; ?>
                                    </div>
                                </div>
                                  <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" id="categorycode">
                            <div class="form-group">
                                <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="category">Category<span class="error">*</span></label>
                                <?php if(($editable ?? '') == 'disabled'): ?>
                                <?php if(($consumer['category'] ?? '') == 'gen'): ?>
                                <p>General</p>
                                <?php elseif(($consumer['category'] ?? '') == 'sc'): ?>
                                <p>SC</p>
                                <?php elseif(($consumer['category'] ?? '') == 'st'): ?>
                                <p>ST</p>
                                <?php else: ?>
                                <p>Not defined</p>
                                <?php endif; ?>
                                <?php else: ?>
                                <select class="form-control" id="category" name="category" <?php echo e($editable ?? ''); ?> required>
                                    <option value="">Select Category</option>
                                    <?php $__currentLoopData = Config::get('constants.categories'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category['code']); ?>" <?php if(($consumer['category'] ?? ''
                                        )==$category['code']): ?> selected <?php endif; ?>><?php echo e($category['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <span class="text-danger"><?php echo e($errors->first('category')); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                         <?php if(($consumer['category'] ?? '') == 'sc' || ($consumer['category'] ?? '') == 'st'): ?>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" id="insertcaste"><div class="form-group"><label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" for="name" >Caste Certificate <span class="error">*</span>  </label><input type="file" <?php if(!$consumer['caste_certificate']): ?> required <?php endif; ?> class="form-control" id="caste_certificate" name="caste_certificate"> 

                            <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  <?php if(isset($consumer['caste_certificate']) && $consumer['caste_certificate']!=''): ?>
                                        <a href="<?php echo e(URL::to($docBaseUrl.$consumer['caste_certificate'])); ?>" class="text-primary"
                                            style='float: right;'>View File</a>
                                        <?php endif; ?>
                        </div></div>
                         <?php endif; ?>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" >Name of Project executing organisation/agency (If other than SNA/SND/BDTC/KVIC)x`
                                            <span class="error">*</span> 
                                        </label>
                                        <input type="text" class="form-control" name="project_name"
                                            value="<?php echo e($consumer['project_name'] ?? ''); ?>" placeholder="Project Name" required title="Please enter project name">
                                        <span class="text-danger"><?php echo e($errors->first('project_name')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" >Address of Project executing organisation/agency (If other than SNA/SND/BDTC/KVIC)
                                            <span class="error">*</span> 
                                        </label>
                                        <textarea class="form-control" name="project_address" cols="30" rows="1"
                                            placeholder="Address Write here..."
                                            value="<?php echo e($consumer['project_address'] ?? ''); ?>"  required title="Please enter address"><?php echo e($consumer['project_address'] ?? ''); ?></textarea>
                                        <span class="text-danger"><?php echo e($errors->first('project_address')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-12">
                                    <div class="form-group pb-4">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" style="    min-height: 40px;" for="name">Details of site indicating location and address with expected
                                            load
                                            and use of electricity or biogas for thermal applications
                                            <span class="">*</span></label>

                                        <textarea class="form-control" name="applications_details" cols="25" rows="2"
                                            placeholder="Details Write here..."
                                            value="<?php echo e($consumer['applications_details'] ?? ''); ?>" required title="Please enter details"><?php echo e($consumer['applications_details'] ?? ''); ?></textarea>
                                        <span class="text-danger"><?php echo e($errors->first('applications_details')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" style="    min-height: 30px;" for="name" >Capacity of biogas plant (cubic meter per
                                            day/per
                                            hour)
                                            <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="capacity"
                                            value="<?php echo e($consumer['capacity'] ?? ''); ?>"  placeholder="Capacity of biogas plant" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required title="Please only enter numeric digit" min="0" required>
                                        <span class="text-danger"><?php echo e($errors->first('capacity')); ?></span>
                                    </div>
                                </div>
                               
                                <div class="col-xxl-12">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  style="    min-height: 30px;" for="name">Mention Details of cattles
                                                <span class="error">*</span></label>
                                        </div>
                                        <div class="col-md-12 inner_table_form mb-3 mt-2">
                                            <div class="row">
                                                <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12 pt-2 pb-2">

                                                    <input type="text" class="form-control"
                                                        name="cattles_details[no_adult]" placeholder="Number Of Adult"
                                                        value="<?php echo e($consumer['cattles_details']['no_adult'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required  min="0" title="Please only enter numeric digit">
                                                    <span class="text-danger"></span>
                                                </div>
                                                <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12 pt-2 pb-2">
                                                    <input type="text" class="form-control"
                                                        name="cattles_details[age]" placeholder=" Number Of Age"
                                                        value="<?php echo e($consumer['cattles_details']['age'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required  min="0" title="Please only enter numeric digit">
                                                    <span class="text-danger"></span>
                                                </div>
                                                <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12 pt-2 pb-2">
                                                    <input type="text" class="form-control required"
                                                        name="cattles_details[weight]" placeholder="Number Of Weight"
                                                        value="<?php echo e($consumer['cattles_details']['weight'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required  min="0" title="Please only enter numeric digit">
                                                </div>
                                                <div class="col-md-12">
                                                    <?php $__errorArgs = ['cattles_details.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                    <span class="text-danger"><?php echo e($message); ?></span>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <span class="text-danger"></span> -->
                                    </div>
                                </div>
                                
                                    <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 pb-3" >
                                        <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" style="    min-height: 40px;" for="name">Any other source of waste like goats, pigs, poultry dairy
                                            effluent
                                            , food &amp; kitchen , Agro/ Food processing waste etc.
                                            <span class="error">*</span></label>
                                             <input type="text" class="form-control" name="other_sources"
                                            placeholder="Write details here"
                                            value="<?php echo e($consumer['other_sources'] ?? ''); ?>" required title="Write details here">
                                    </div>
                                   
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Name of manufacturer/supplier and cost of 100% biogas engines, Dg-Genset and associated control panel etc   <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="manufacturer_name"
                                            placeholder=" Name of manufacturer/supplier"
                                            value="<?php echo e($consumer['manufacturer_name'] ?? ''); ?>" required title="Please enter Name of manufacturer/supplier">
                                        <span class="text-danger"><?php echo e($errors->first('manufacturer_name')); ?></span>
                                    </div>
                                </div>
                                
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Required amount of biogas generation daily (in cubic metre) including cooking/heating /cooling etc (Kcal requirement per day for thermal energy applications) <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="biogas_generation"
                                            placeholder="Biogas Generation in cubic meter"
                                            value="<?php echo e($consumer['biogas_generation'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger"><?php echo e($errors->first('biogas_generation')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Estimated actual cost worked out by concerned user agency / manufacturer and verified by concerened SND / SNA / KVIC / BDTC etc  <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="actual_cost"
                                            placeholder="Actual cost" value="<?php echo e($consumer['actual_cost'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger"><?php echo e($errors->first('actual_cost')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Required daily demand/ power in KWh/day <span class="error">*</span> </label>
                                        <input type="text" step="any" class="form-control"
                                            name="required_daily_power"
                                            placeholder=" Required daily demand/ power in KWh/day "
                                            value="<?php echo e($consumer['required_daily_power'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger"><?php echo e($errors->first('required_daily_power')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >No. of Biogas plants units with capacity of each cubic metre proposed  <span class="error">*</span> </label>
                                        <input type="text" step="any" class="form-control"
                                            name="no_of_plants" placeholder="Plant Capacity in cubic meter"
                                            value="<?php echo e($consumer['no_of_plants'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger"><?php echo e($errors->first('no_of_plants')); ?></span>
                                    </div>
                                </div>
                                
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Proposed operational hours per day entirely based on Biogas (100 % biogas utilization basis)  <span class="error">*</span> </label>
                                        <input type="text" step="any" class="form-control"
                                            name="operational_hours" placeholder="Hours"
                                            value="<?php echo e($consumer['operational_hours'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger"><?php echo e($errors->first('operational_hours')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Total estimated project cost (in Rs.)  <span class="error">*</span>  </label>
                                        <input type="text" class="form-control required" name="project_cost"
                                            placeholder="Project Cost" value="<?php echo e($consumer['project_cost'] ?? ''); ?>" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger"><?php echo e($errors->first('project_cost')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group">
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" class="min_hgt88" for="" >Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)  <span class="error">*</span>  </label>
                                        <input type="text" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit" class="form-control "
                                            name="amount_of_cfa" placeholder="No of plant Units"
                                            value="<?php echo e($consumer['amount_of_cfa'] ?? ''); ?>" >
                                        <span class="text-danger"><?php echo e($errors->first('amount_of_cfa')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group" >
                                        <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="">Upload Undertaking on Non- Judical Stamp/e -Stamp paper only specified format is allowed in PDF   <span class="error">*</span> </label>
                                        <input class="form-control" type="file" id="undertaking" name="undertaking"
                                            value="<?php echo e($consumer['undertaking'] ?? ''); ?>" <?php if(!isset($consumer['undertaking'])): ?> required <?php endif; ?> accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  <?php if(isset($consumer['undertaking']) && $consumer['undertaking']!=''): ?>
                                        <a href="<?php echo e(URL::to($docBaseUrl.$consumer['undertaking'])); ?>" class="text-primary"
                                            style='float: right;'>View File</a>
                                        <?php endif; ?>
                                        <span class="text-danger"><?php echo e($errors->first('undertaking')); ?></span>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group"><label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" >Land Document <span class="error">*</span>  </label><input type="file"  class="form-control" id="land_document" name="land_document" value="<?php echo e($consumer['land_document'] ?? ''); ?>" <?php if(!isset($consumer['land_document'])): ?> required <?php endif; ?> accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  <?php if(isset($consumer['land_document']) && $consumer['land_document']!=''): ?>
                                        <a href="<?php echo e(URL::to($docBaseUrl.$consumer['land_document'])); ?>" class="text-primary"
                                            style='float: right;'>View File</a>
                                        <?php endif; ?> </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" >
                                    <div class="form-group"><label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" >Plant Layout <span class="error">*</span>  </label><input type="file"  class="form-control" id="plant_layout" name="plant_layout" value="<?php echo e($consumer['plant_layout'] ?? ''); ?>" <?php if(!isset($consumer['plant_layout'])): ?> required <?php endif; ?> accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  <?php if(isset($consumer['plant_layout']) && $consumer['plant_layout']!=''): ?>
                                        <a href="<?php echo e(URL::to($docBaseUrl.$consumer['plant_layout'])); ?>" class="text-primary"
                                            style='float: right;'>View File</a>
                                        <?php endif; ?> </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" >
                                    <div class="form-group"><label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5"  for="name" >Bank Manadate Form <span class="error">*</span>  </label><input type="file"  class="form-control" id="bank_manadate_form" name="bank_manadate_form" value="<?php echo e($consumer['bank_manadate_form'] ?? ''); ?>" <?php if(!isset($consumer['bank_manadate_form'])): ?> required <?php endif; ?> accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  <?php if(isset($consumer['bank_manadate_form']) && $consumer['bank_manadate_form']!=''): ?>
                                        <a href="<?php echo e(URL::to($docBaseUrl.$consumer['bank_manadate_form'])); ?>" class="text-primary"
                                            style='float: right;'>View File</a>
                                        <?php endif; ?> </div>
                                </div>
                                <div class="col-xxl-12">
                                    <input type="checkbox" required id="" name="authorized" value="1" <?php if(($consumer->authorized
                                    ?? '') ==1): ?>checked <?php endif; ?>>
                                    <label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" for="vehicle1" class="pt-3"> I authorize that entered information in proposal are
                                        correct and verified</label> <br>
                                    <span class="text-danger"><?php echo e($errors->first('authorized')); ?></span>
                                </div>
                                <div class="col-xxl-12 text-center pt-3 pb-3">
                                    <input type="submit" name="save" value="save" class="btn btn-success" id="">
                                    <input type="hidden" name="editId" value="<?php echo e($consumer->id ?? 0); ?>">
                                    <?php if(($consumer['final_submission'] ?? '') == '0'): ?>
                                    <input type="submit" <?php echo e($editable ?? ''); ?>

                                        class="mt-1 btn btn-success <?php if($consumer['final_submission']=='0'): ?> <?php else: ?> hidden  <?php endif; ?>"
                                        value="Final Submission" name="final_submission"
                                        onclick="if (confirm('Are You Sure ? Once You Submit Your Application, You Will Not Update it Latter')) {}else{return false;}">
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                </form>
            </div>
        </section>
    </div>
</div>
<?php echo $__env->make('modals.consumerInstallerAssociation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
<?php if(($consumer['final_submission'] ?? '') == '0'): ?>
<script>
$(document).ready(function() {
    getDistrictByState('<?php echo e($consumer["state_id"]); ?>', '<?php echo e($consumer["district_id"]); ?>');
    getSubDistrictByDistrict('<?php echo e($consumer["district_id"]); ?>', '<?php echo e($consumer["sub_district_id"]); ?>');
});
</script>
<?php endif; ?>



<script>
function validate() {
    // var file_size = $('#undertaking')[0].files[0].size;
    // if(file_size>1048576) {
    //    alert('File size is not greater than 1MB');
    //     return false;
    // } 
    // return true;
    if($('#undertaking').val() != '') {            
      $.each($('#undertaking').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#land_document').val() != '') {            
      $.each($('#land_document').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#plant_layout').val() != '') {            
      $.each($('#plant_layout').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#bank_manadate_form').val() != '') {            
      $.each($('#bank_manadate_form').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#caste_certificate').val() != '') {            
      $.each($('#caste_certificate').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
}



$(document).ready(function(){
  $("#category").change(function(){
   var category = $("#category").val();
   var caste="";
   if(category=='st' || category=='sc')
   {
     $("#insertcaste").remove(); 
  var caste='<div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" id="insertcaste"><div class="form-group"><label style="padding-top: 15px; padding-bottom: 5px;" class="pading_top15_btm_5" for="name" >Caste Certificate <span class="error">*</span>  </label><input type="file" required class="form-control" id="caste_certificate" name="caste_certificate"> </div></div>';
    $(caste).insertAfter("#categorycode");
}else{
   $("#insertcaste").remove(); 
}

  });
});
$("#consumerInterestForm").validate({

  // rules: {
  // undertaking: {required: true,extension:"jpg,jpeg"},
  // state_id: {required: true,},
  // sub_district_id: {required: true,},
  // project_name: {required: true,},
  // project_address: {required: true,},
  // applications_details: {required: true,},
  // capacity: {required: true,},
  // cattles_details: {required: true,},
  // other_sources: {required: true,},
  // },
  // messages: {
  // undertaking: {required: "dsfdsfsdffsd",axlength: "Your name maxlength should be 200 characters long."},
  // organization_address: {required: "Please enter organization address",maxlength: "Your name maxlength should be 200 characters long."},
  // state_id: {required: "Please select state name"},
  // district_id: {required: "Please select district name"},
  // },
  submitHandler: function(form) {
    submit();
  }
  });
 </script>
<!-- <script>
    $(function(){
        alert(1);
        $('#editProfileForm').validate();
    });
</script> -->
<?php $__env->stopPush(); ?>
<!-- <?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>
<?php $__env->stopSection(); ?> -->
<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/beneficiary/upto10KWMediumPlant.blade.php ENDPATH**/ ?>