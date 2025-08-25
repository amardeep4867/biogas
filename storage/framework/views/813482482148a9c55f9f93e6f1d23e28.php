<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Small Biogas Plant'); ?>
<div class="pagetitle">
    <h1>Small Biogas Plant</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/')); ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25 M<sup>3</sup>)</li>
        </ol>
    </nav>
</div>
<?php if(session()->has('message')): ?>
<div class="alert alert-success">
    <?php echo e(session()->get('message')); ?>

</div>
<?php endif; ?>
<section class="section dashboard">
    <div class="row">
        <form id="consumerInterestForm" action="<?php echo e(URL::to(Auth::getDefaultDriver().'/smallBiogasPlants')); ?>"
            method="POST">
            <?php echo csrf_field(); ?>
            <h4 class="pb-3">Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25 M<sup>3</sup>)</h2>

                <div class="col-lg-12 form_main_stng">
                    <div class="row form_cmn_stng">
                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="name">Name
                                    <span class="error">*</span></label>

                                <input type="text" class="form-control required" name="name"
                                    value="<?php echo e(Auth::user()->name); ?>" readonly>
                                <span class="text-danger"><?php echo e($errors->first('name')); ?></span>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="name">Contact Number
                                    <span class="error">*</span></label>
                                <input type="number" class="form-control required" name="phone"
                                    value="<?php echo e(Auth::user()->contact_number); ?>" readonly>
                                <!-- <textarea class="form-control" name="contact_number" cols="30" rows="1"
                                    placeholder="Address Write here..." value="<?php echo e(Auth::user()->contact_number); ?>"
                                    readonly></textarea> -->
                                <span class="text-danger"><?php echo e($errors->first('phone')); ?></span>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="name">Email
                                    <!-- <span class="error">*</span> --></label>
                                    <input type="text" class="form-control" name="email" id="email"
                                        value="<?php echo e(Auth::user()->email); ?>" autocomplete="off">
                                    <!-- <span class="text-danger"><?php echo e($errors->first('email')); ?></span> -->
                            </div>
                        </div>
                        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="category">Category<span class="error">*</span></label>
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
                                <select class="form-control" name="category" <?php echo e($editable ?? ''); ?> required>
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

                        <div class="col-xxl-12">

                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="name">Address Details
                                        <span class="error">*</span></label>
                                </div>
                                <div class="col-md-12 inner_table_form mb-3 mt-2">
                                    <div class="row">
                                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                                            <label for="district_id">State <span class="error">*</span></label>
                                            <select class="form-control" id="state_id" name="state_id"
                                                onchange="getDistrictByState(this.value,'')" required >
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
                                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                                            <label for="district_id"><?php echo e(__('District')); ?> <span
                                                    class="error">*</span></label>
                                            <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['district'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="district_id" name="district_id"
                                                onchange="getSubDistrictByDistrict(this.value,'');getBlockByDistricts(this.value,''); getMunicipalityByDistrict(this.value,'')" required>
                                                <option value="">Select District</option>
                                            </select>
                                            <span class="text-danger"><?php echo e($errors->first('district_id')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                                            <label for="sub_district_id"><?php echo e(__('Sub District/Tehsil/Taluka')); ?> <span
                                                    class="error">*</span></label>
                                            <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['sub_district'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="sub_district_id"
                                                name="sub_district_id"
                                                 required>
                                                <option value="" selected disabled>Select Sub-District</option>

                                            </select>
                                            <span class="text-danger"><?php echo e($errors->first('sub_district_id')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        
                                    </div>
                                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12 pb-3">
                                        <label for="panchayat_id"><?php echo e(__('Localbody Type')); ?> <span
                                                class="error">*</span></label>
                                        <?php if(($editable ?? '') == 'disabled'): ?>
                                        <p><?php echo e($consumer['panchayat'] ?? ''); ?></p>
                                        <?php else: ?>
                                        <select class="form-control" id="localbody_id" name="localbody_type" onchange="toggleFields()"
                                             required> 
                                            <option value="">Select </option>
                                            <option value="1" <?php if(($consumer->localbody_type ?? '') ==
                                                '1'): ?>Selected
                                                <?php endif; ?>>RURAL
                                            </option>
                                            <option value="2" <?php if(($consumer->localbody_type ?? '') ==
                                                '2'): ?>Selected
                                                <?php endif; ?>>URBAN
                                            </option>
                                        </select>
                                        <span class="text-danger"><?php echo e($errors->first('localbody_type')); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <!-- Common Row for Block, Village, or Municipality and Ward -->
                                    <div class="row" id="rural-fields" style="display: <?php echo e(($consumer['localbody_type'] ?? '') == 1  ? 'flex' : 'none'); ?>;">
                                        <!-- Block -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="block_id"><?php echo e(__('Block')); ?></label>
                                            <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['block'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="block_id" name="block" onchange="getPanchayatByLocalbodies(this.value,'')" value="<?php echo e($consumer['block'] ?? ''); ?>">
                                                <option value="" selected disabled>Select Block</option>
                                            </select>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Panchayat -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="panchayat">Panchayat <span class="error">*</span></label>
                                            <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['panchayat'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="panchayat_id" name="panchayat" onchange="getVillageByPanchayat(this.value,'')" value="<?php echo e($consumer['panchayat'] ?? ''); ?>" required>
                                                <option value="" selected disabled>Select Panchayat</option>
                                            </select>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Village -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="village">Village / Area <span class="error">*</span></label>
                                            <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['village'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="village_id" name="village" value="<?php echo e($consumer['village'] ?? ''); ?>" required>
                                                <option value="" selected disabled>Select Village</option>
                                            </select>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Post Office -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">Post office / Pincode <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="post_rural" placeholder="Post office / Pincode" 
                                                value="<?php echo e($consumer['post'] ?? ''); ?>" 
                                                onKeyPress="if(this.value.length==6) return false;" 
                                                pattern="^[0-9]{6}$" 
                                                required title="Please enter only 6 digit pin number">
                                            <span class="text-danger"><?php echo e($errors->first('post')); ?></span>
                                        </div>
                                        <!-- House No -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">House No. and Name</label>
                                            <input type="text" class="form-control" name="house_no_rural" placeholder="House Number" 
                                                value="<?php echo e($consumer['house_no'] ?? ''); ?>">
                                            <span class="text-danger"><?php echo e($errors->first('house_no')); ?></span>
                                        </div>
                                    </div>

                                    <div class="row" id="urban-fields" style="display: <?php echo e(($consumer['localbody_type'] ?? '') == 2  ? 'flex' : 'none'); ?>;">
                                        <!-- Municipal Corporation -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="municipality_id">Municipal Corporation/Municipal Board/NAC</label>
                                            <?php if(($editable ?? '') == 'disabled'): ?>
                                            <p><?php echo e($consumer['municipal'] ?? ''); ?></p>
                                            <?php else: ?>
                                            <select class="form-control" id="municipality_id" name="municipality" onchange="getWardByPanchayat(this.value,'')" value="<?php echo e($consumer['panchayat'] ?? ''); ?>">
                                                <option value="" selected disabled>Select Municipality</option>
                                            </select>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Ward -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="ward_no">Ward No</label>
                                            <select class="form-control" id="ward_id" name="ward_no" value="<?php echo e($consumer['ward_no'] ?? ''); ?>">
                                                <option value="">Select Ward</option>
                                            </select>
                                        </div>
                                        <!-- Post Office -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">Post office / Pincode <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="post" placeholder="Post office / Pincode" 
                                                value="<?php echo e($consumer['post'] ?? ''); ?>" 
                                                onKeyPress="if(this.value.length==6) return false;" 
                                                pattern="^[0-9]{6}$" 
                                                required title="Please enter only 6 digit pin number">
                                            <span class="text-danger"><?php echo e($errors->first('post')); ?></span>
                                        </div>
                                        <!-- House No -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">House No. and Name</label>
                                            <input type="text" class="form-control" name="house_no" placeholder="House Number" 
                                                value="<?php echo e($consumer['house_no'] ?? ''); ?>">
                                            <span class="text-danger"><?php echo e($errors->first('house_no')); ?></span>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="row form_cmn_stng mt-3">
                        <div class="col-xxl-12">
                            <div class="form-group">
                        <div class="col-md-12">

                            <label for="name">Other Details
                                <span class="error">*</span></label>
                        </div>
                        <div class="col-md-12 inner_table_form mb-3 mt-2">
                            <div class="row">
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Do you require toilet linked biogas plants?
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="toilet_linked" value="1"
                                                <?php if(($consumer->toilet_linked ?? '') == 1): ?>
                                            checked <?php endif; ?>> Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="toilet_linked" value="0"
                                                <?php if(($consumer->toilet_linked ?? '') == 0): ?>
                                            checked <?php endif; ?>> No
                                        </label>
                                    </div>
                                    <span class="text-danger"><?php echo e($errors->first('biogas_generation')); ?></span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Do you already have a biogas plant
                                        installed?
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="existing_biogas_plant"
                                                value="1" <?php if(($consumer->existing_biogas_plant ?? '') ==
                                            1): ?>checked <?php endif; ?> >
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="existing_biogas_plant"
                                                value="0" <?php if(($consumer->existing_biogas_plant ?? '') == 0): ?> checked
                                            <?php endif; ?>> No
                                        </label>
                                    </div>
                                    <span class="text-danger"><?php echo e($errors->first('biogas_generation')); ?></span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Interested in taking loan from bank?
                                        <span class="text-danger">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="bank_loan" value="Yes"
                                                <?php if(($consumer->bank_loan ?? '') ==
                                            1): ?>checked <?php endif; ?>>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="bank_loan" value="No"
                                                <?php if(($consumer->bank_loan ?? '') ==
                                            0): ?>checked <?php endif; ?>> No
                                        </label>
                                    </div>
                                    <span class="text-danger"><?php echo e($errors->first('bank_loan')); ?></span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Has LPG connection?
                                        <span class="text-danger">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="lpg_connection"
                                                value="Yes" <?php if(($consumer->lpg_connection ?? '') ==
                                            1): ?>checked <?php endif; ?>>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="lpg_connection"
                                                value="No" <?php if(($consumer->lpg_connection ?? '') ==
                                            0): ?>checked <?php endif; ?>> No
                                        </label>
                                    </div>
                                    <span class="text-danger"><?php echo e($errors->first('lpg_connection')); ?></span>
                                </div>

                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="">Intrested in biogas for..<span class="error">*</span></label>
                                    <select class="form-control" id="" name="purpose_biogas" required>

                                        <option value="">Select Option</option>
                                        <option value="1" <?php if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                            1): ?>selected <?php endif; ?>>Cooking</option>
                                        <option value="2" <?php if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                            2): ?>selected <?php endif; ?>>Lightening</option>
                                            <option value="3" <?php if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                            3): ?>selected <?php endif; ?>>Both Cooking & Lightening</option>
                                    </select>
                                    <span class="text-danger"><?php echo e($errors->first('purpose_biogas')); ?></span>

                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Do you require biogas slurry filter unit?
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="slurry_filter_unit"
                                                value="1" <?php if(($consumer->slurry_filter_unit ?? '') ==
                                            1): ?>checked <?php endif; ?>>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="slurry_filter_unit"
                                                value="0" <?php if(($consumer->slurry_filter_unit ?? '') ==
                                            0): ?>checked <?php endif; ?>> No
                                        </label>
                                    </div>
                                    <span class="text-danger"><?php echo e($errors->first('slurry_filter_unit')); ?></span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Number of cattle available
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="cattle_available"
                                                value="1" <?php if(($consumer->cattle_available ?? '') ==
                                            1): ?>checked <?php endif; ?>>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="cattle_available"
                                                value="0" <?php if(($consumer->cattle_available ?? '') ==
                                            0): ?>checked <?php endif; ?>> No
                                        </label>
                                    </div>

                                </div>
                                <span id="cattle_id" style="display:<?php if(($consumer->cattle_available ?? '') ==
                                    0): ?>none <?php endif; ?>">
                                    <div class="col-md-12 row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">No. of  Big Buffalos <span class="error"></span></label>
                                                <input type="text" class="form-control  cattle_availability"
                                                    name="number_of_cattles[BuffaloesBig]" placeholder="Buffaloes (Big)"
                                                    onkeypress="return isNumber(event)" min="0"
                                                    value="<?php echo e($consumer['number_of_cattles']['BuffaloesBig'] ?? '0'); ?>" maxlength="2">
                                                <!-- <span class="text-danger"><?php echo e($errors->first('number_of_cattles')); ?></span> -->

                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <?php if(($editable ?? '') == 'disabled'): ?>
                                                <p>Buffaloes (small) :
                                                    <?php echo e($consumer['number_of_cattle']['buffaloes']['small'] ?? ''); ?></p>
                                                <?php else: ?>
                                                <label for="">No. of Small Buffalos<span class="error"></span></label>
                                                <input type="text" <?php echo e($editable ?? ''); ?> class="form-control  cattle_availability"
                                                    name="number_of_cattles[BuffaloesSmall]"
                                                    placeholder="Buffaloes (Small)" min="0" onkeypress="return isNumber(event)"
                                                    value="<?php echo e($consumer['number_of_cattles']['BuffaloesSmall'] ?? '0'); ?>" maxlength="2">
                                                <!-- <span
                                                class="text-danger"><?php echo e($errors->first('cattles[buffaloes][small]')); ?></span> -->
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <?php if(($editable ?? '') == 'disabled'): ?>
                                                <p>Cows (big) : <?php echo e($consumer['number_of_cattle']['cows']['big'] ?? ''); ?>

                                                </p>
                                                <?php else: ?>
                                                <label for="">No. of Big Cows <span class="error"></span></label>
                                                <input type="text" <?php echo e($editable ?? ''); ?> class="form-control cattle_availability"
                                                    name="number_of_cattles[CowsBig]" placeholder="Cows (Big)" min="0"
                                                    onkeypress="return isNumber(event)"
                                                    value="<?php echo e($consumer['number_of_cattles']['CowsBig'] ?? '0'); ?>" maxlength="2">
                                                <!-- <span class="text-danger"><?php echo e($errors->first('cattles[cows][big]')); ?></span> -->
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <?php if(($editable ?? '') == 'disabled'): ?>
                                                <p>Cows (small) :
                                                    <?php echo e($consumer['number_of_cattle']['cows']['small'] ?? ''); ?>

                                                </p>
                                                <?php else: ?>
                                                <label for="">No. of Small Cows<span class="error"></span></label>
                                                <input type="text" <?php echo e($editable ?? ''); ?> class="form-control cattle_availability"
                                                    name="number_of_cattles[CowsSmall]" placeholder="Cows (Small)"
                                                    onkeypress="return isNumber(event)" min="0"
                                                    value="<?php echo e($consumer['number_of_cattles']['CowsSmall'] ?? '0'); ?>" maxlength="2">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pt-3" >
                                            <?php $__errorArgs = ['number_of_cattles.*'];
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
                                </span>

                                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <label for="name">Other Comment</label>
                                    <textarea class="form-control" rows="3" id="comment"
                                        name="comment" placeholder="Include other animals (e.g., 3 goats, 4 sheeps), alternate phone, or nearby landmark, etc" maxlength="350" autocomplete="off"><?php echo e($consumer['comment'] ?? ''); ?></textarea>
                                    <span class="text-danger"><?php echo e($errors->first('comment')); ?></span>
                                </div>

                            </div>
                        </div>

                    </div>
                        </div>
                    </div>
                    <div class="col-xxl-12 mt-3">
                        <input type="checkbox" id="" name="authorized" value="1" <?php if(($consumer->authorized
                        ?? '') ==1): ?>checked <?php endif; ?> required>
                        <label for="vehicle1"> I authorize that entered information in proposal are
                            correct and verified</label> <br>
                        <span class="text-danger"><?php echo e($errors->first('authorized')); ?></span>
                    </div>


                    <div class="col-xxl-12 text-center pt-3 pb-3">
                        <a href="<?php echo e(URL::to(Auth::getDefaultDriver().'/smallBiogasPlants')); ?>" <?php echo e($editable ?? ''); ?>

                            class="mt-1 btn btn-secondary <?php if(isset($editable)): ?> hidden <?php endif; ?>"> Cancel</a>

                        <input type="submit" <?php echo e($editable ?? ''); ?>

                            class="mt-1 btn btn-success <?php if(isset($editable)): ?> hidden <?php endif; ?>" value="Save" onclick="">
                        <?php if(($consumer['final_submission'] ?? '') == '0'): ?>
                        <input type="submit" <?php echo e($editable ?? ''); ?>

                            class="mt-1 btn btn-success <?php if($consumer['final_submission']=='0'): ?> <?php else: ?> hidden  <?php endif; ?>"
                            value="Final Submission" name="final_submission"
                            onclick="if (confirm('Are You Sure ? Once You Submit Your Application, You Cant Update it Later')) {}else{return false;}">

                        <input type="hidden" name="editId" value="<?php echo e($consumer->id ?? ''); ?>">
                        <?php endif; ?>

                        <!-- <input type="submit" name="submit" value="cancel" class="btn btn-secondary btn-lg" id="">
                        <input type="submit" name="submit" value="save" class="btn btn-success btn-lg" id="">
                        <input type="submit" name="submit" value="Final Submission" class="btn btn-success green btn-lg"
                            id="">
                        <input type="hidden" name="editId" value="0"> -->
                    </div>


                </div>


        </form>

    </div>
</section>


<style>
.col-md-4 {
    display: inline-block;
}
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('backend-js'); ?>
<script src="<?php echo e(asset('public/js/custom.js')); ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

if ($("#consumerInterestForm").length > 0) {
$("#consumerInterestForm").validate({
  rules: {
    name: {required: true},
    phone: {required: true},
    category: {required: true},
    state_id: {required: true},
    district_id: {required: true},
    sub_district_id: {required: true},
    localbody_type: {required: true},
    village: {required: true},
    post: {required: true},
    purpose_biogas: {required: true},
  },
  messages: {
    name: {required: "Please enter name "},
    phone: {required: "Please enter Contact Number"},
    category: {required: "Please select category"},
    state_id: {required: "Please select state"},
    district_id: {required: "Please select district"},
    sub_district_id: {required: "Please select sub district"},
    localbody_type: {required: "Please select localbody type"},
    village: {required: "Please select village"},
    post: {required: "Please enter post office/pincode"},
    purpose_biogas: {required: "Please select purpose biogas"},
  },
  submitHandler: function(form) {
    submit();
  }
  })
}
    
$('input[name=cattle_available]').change(function() {
    var value = $('input[name=cattle_available]:checked').val();
    if (value == 0) {
        $('#cattle_id').hide();
        $('.cattle_availability').val(0);
    } else {
        $('#cattle_id').show();
    }
});
function setOrEditPriority(element) {
    let value = $(element).val();
    let systemId = $(element).data('system');
    ajaxcall('GET', {}, baseUrl + '/ajax/setOrEditPriority/' + systemId + '/' + value).then((resp) => {
        if (resp === 'SUCCESS') {
            window.location = '<?php echo e(URL::to("/".Auth::getDefaultDriver()."/consumer-list")); ?>'
        }
    })
}
</script>

<?php if(($consumer['final_submission'] ?? '') == '0'): ?>
<script>
$(document).ready(function() {
   getDistrictByState('<?php echo e($consumer["state_id"]); ?>', '<?php echo e($consumer["district_id"]); ?>');
    getSubDistrictByDistrict('<?php echo e($consumer["district_id"]); ?>', '<?php echo e($consumer["sub_district_id"]); ?>');
    getBlockByDistricts('<?php echo e($consumer["district_id"]); ?>', '<?php echo e($consumer["block"]); ?>');
    // block table k  column ka name
    getVillageByPanchayat('<?php echo e($consumer["panchayat"]); ?>', '<?php echo e($consumer["village"]); ?>');
    getPanchayatByLocalbodies('<?php echo e($consumer["block"]); ?>', '<?php echo e($consumer["panchayat"]); ?>');
    getMunicipalityByDistrict('<?php echo e($consumer["district_id"]); ?>', '<?php echo e($consumer["panchayat"]); ?>');
    getWardByPanchayat('<?php echo e($consumer["panchayat"]); ?>', '<?php echo e($consumer["ward_no"]); ?>');    
});

</script>
<?php endif; ?>

<script>

    // On page load, check the selected localbody_type and toggle fields
    // toggleFields();

    // On change event for the dropdown
    // $('#localbody_id').change(function () {
    //     toggleFields();
    // });

    function toggleFields() {

        var localbodyType = $('#localbody_id').val();
        // alert(1111);
        // console.log(localbodyType);
        
        if (localbodyType === "1") { // RURAL
            $('#rural-fields').show();
            $('#urban-fields').hide();
            // ruralFields.style.display = 'block';
            // urbanFields.style.display = 'none';
        } else if (localbodyType === "2") { // URBAN
            $('#rural-fields').hide();
            $('#urban-fields').show();
            // ruralFields.style.display = 'none';
            // urbanFields.style.display = 'block';
        } else {
            $('#rural-fields').hide();
            $('#urban-fields').hide();
        }
    }


$(document).ready(function(){
    
//     toggleFields();
//   $("#state_id").change(function(){
//      $("#localbody_id").val('').change();
//   });

  
});
</script>

<script>
  $(document).ready(function () {
    const maxLengths = {
        email: 100,
        comment: 350,
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
        comment: /^[a-zA-Z0-9 .,;:()'"!?-]*$/,   // Common sentence punctuation
    };

    const fields = ['email','comment'];

    fields.forEach(function (field) {
        const $input = $('#' + field);
        const $errorEl = $('#' + field + '_error');

        // Keypress restriction
        $input.on('keypress', function (e) {
            const char = String.fromCharCode(e.which);
            if (!patterns[field].test(char)) {
                e.preventDefault();
            }
        });

        // Paste restriction
        $input.on('paste', function (e) {
            const pasteData = e.originalEvent.clipboardData.getData('text');
            if (!patterns[field].test(pasteData) || pasteData.length > maxLengths[field]) {
                e.preventDefault();
                if ($errorEl.length) {
                    $errorEl.text('Pasted content contains invalid characters or is too long.');
                }
            }
        });

        // Blur/change validation
        $input.on('blur change', function () {
            const val = $input.val().trim();
            if ($errorEl.length) $errorEl.text('');

            if (val.length > maxLengths[field]) {
                $errorEl.text('Input is too long.');
            } else if (!patterns[field].test(val)) {
                $errorEl.text('Invalid characters used.');
            }

            if (field === 'email') {
                const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!emailPattern.test(val)) {
                    $errorEl.text('Please enter a valid email address.');
                } else if (val.includes('..') || val.split('@').length !== 2) {
                    $errorEl.text('Invalid email format.');
                }
            }

        });
    });
});
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.masters.backend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/biogas/resources/views/backend/beneficiary/smallBiogasPlants.blade.php ENDPATH**/ ?>