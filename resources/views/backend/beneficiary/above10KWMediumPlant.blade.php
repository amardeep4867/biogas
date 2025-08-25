@extends('layouts.masters.backend')
@section('content')
@section('title', 'Medium Biogas Interest Form')
@php $docBaseUrl =Auth::getDefaultDriver().'/preview-docs/BiogasAbove10KW/';
@endphp
<style>
    .error{color: red}
  
    .pading_top15_btm_5{padding-top: 15px; padding-bottom: 5px;}

    </style>
<div class="pagetitle">
    <h1>Medium Biogas Plants</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver().'/')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Proposal for Medium Biogas Plant (Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>) Project - above 10kw</li>
        </ol>
    </nav>
</div>
<section class="section dashboard manage_form_height">
    <div class="row">
        <form id="consumerInterestForm" action="{{URL::to(Auth::getDefaultDriver().'/mediumBiogasPlantsAbove10KW')}}"
            method="POST" enctype="multipart/form-data" onSubmit="return validate();">
            @csrf
            <h4 class="pb-3">Proposal for Medium Biogas Plant (Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>) Project - above 10kw</h2>

                <div class="col-lg-12 form_main_stng">
                    <div class="row form_cmn_stng">
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5" class="pading_top15_btm_5" style="    " for="name">Beneficiary name
                                    <span class="error">*</span></label>

                                <input type="text" class="form-control required" name="beneficiary_name"
                                    value="{{Auth::user()->name}}" required>
                                <span class="text-danger">{{ $errors->first('beneficiary_name') }}</span>
                            </div>
                        </div>
                       
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="pading_top15_btm_5" for="name" >State
                                            <span class="error">*</span> 
                                        </label>
                                       <select class="form-control" id="state_id" name="state_id"
                                                onchange="getDistrictByState(this.value,'')" required>

                                                <option value="">Select State</option>
                                                @foreach($states as $state)<option value="{{$state->code }}"
                                                    @if(isset($consumer->
                                                    state_id) && $state->code==$consumer->state_id)selected
                                                    @endif>
                                                    {{$state->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('state_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="pading_top15_btm_5" for="name" >{{__('District')}}
                                            <span class="error">*</span> 
                                      
                                        </label>
                                       <select class="form-control" id="district_id" name="district_id"
                                                onchange="getSubDistrictByDistrict(this.value,'')" required>
                                                <option value="">Select District</option>
                                                
                                                 @foreach($districts as $district)<option value="{{$district->code}}"
                                                    @if(isset($consumer->
                                                    district_id) && $district->code==$consumer->district_id)selected
                                                    @endif>
                                                    {{$district->name}}</option>
                                                  @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('district_id') }}</span>
                                           
                                    </div>
                                </div> 
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="form-group" >
                                        <label class="pading_top15_btm_5"  for="name" >{{ __('Sub District') }}
                                            <span class="error">*</span> 
                                        </label>
                                        @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['sub_district'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="sub_district_id"
                                                name="sub_district_id"
                                                required>
                                            <option value="" selected disabled>Select Sub-District</option>
                                            @foreach($subDistrict as $district)
                                            <option value="{{$district->code}}" @if(isset($consumer->district_id) && $district->code==$consumer->sub_district_id)selected
                                                    @endif>
                                                    {{$district->name}}</option>
                                                  @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('sub_district_id') }}</span>
                                            @endif
                                    </div>
                                </div>
                                 <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5" for="name">Beneficiary Address
                                    <span class="error">*</span></label>

                                <textarea class="form-control" name="beneficiary_address" id="beneficiary_address" cols="30" rows="1"
                                    placeholder="Address Write here"
                                    value="{{$consumer['beneficiary_address'] ?? ''}}" required>{{$consumer['beneficiary_address'] ?? ''}}</textarea>
                                <span class="text-danger">{{ $errors->first('beneficiary_address') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5" for="name"> Geo tag of plant (latitude)
                                    <span class="error">*</span></label>
                                <input type="text" class="form-control" name="latitude" id="latitude"
                                    value="{{$consumer['latitude'] ?? ''}}" placeholder="latitude" required>
                                <span class="text-danger">{{ $errors->first('latitude') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5" for="name">Geo tag of plant (longitude)
                                    <span class="error">*</span></label>
                                <input type="text" class="form-control" name="longitude" id="longitude"
                                    value="{{$consumer['longitude'] ?? ''}}" placeholder="longitude" required>
                                <span class="text-danger">{{ $errors->first('longitude') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5" style="    " for="name">Contact Number of Plant site
                                    <span class="error">*</span></label>

                                <input type="text" onkeypress="if(this.value.length==10) return false;" pattern="^[0-9]{10}$" required="" title="Please enter only 10 digit contact number" required min="0"  class="form-control required" name="contact_number"
                                    value="{{$consumer['contact_number'] ?? ''}}"  >
                                <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-12">
                            <div class="form-group pb-4">
                                <label class="pading_top15_btm_5" style="    "  for="name">Name of address of the State Agency/BDTC who propose to undertake the work <span class="">*</span></label>
                                  <textarea class="form-control" name="state_agency_name" cols="25" rows="2"
                                    placeholder="Address"
                                    value="{{$consumer['state_agency_name'] ?? ''}}" required>{{$consumer['state_agency_name'] ?? ''}}</textarea>
                                <span class="text-danger">{{ $errors->first('state_agency_name') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" id="categorycode">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="name">Category of Beneficiary/Institution
                                    <span class="error">*</span></label>

                                <select class="form-control" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="GENERAL" @if(($consumer->category ?? '') ==
                                        'GENERAL') selected
                                        @endif>General</option>
                                        <option value="SC" @if(($consumer->category ?? '') ==
                                        'SC') selected
                                        @endif>SC</option>
                                         <option value="ST" @if(($consumer->category ?? '') ==
                                        'ST') selected
                                        @endif>ST</option>                                        
                                    <option value="B" @if(($consumer->category ?? '') == 'B') selected
                                        @endif> Private</option>
                                    <option value="C" @if(($consumer->category ?? '') == 'C')
                                        selected
                                        @endif> Government</option>
                                    <option value="D" @if(($consumer->category ?? '') ==
                                        'D') selected
                                        @endif> Public Organization</option>
                                    <option value="Others"> Others</option>
                                </select>
                                <span class="text-danger">{{ $errors->first('category') }}</span>
                            </div>
                        </div>
                         @if (($consumer['category'] ?? '') == 'SC' || ($consumer['category'] ?? '') == 'ST')
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="name" >Caste Certificate
                                    <span class="error">*</span> </label>
                                <input type="file" @if($consumer['caste_certificate']=='') required @endif class="form-control" id="caste_certificate" name="caste_certificate" accept="application/pdf">
                                 <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  @if(isset($consumer['plant_layout']) && $consumer['plant_layout']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['caste_certificate'])}}" class="text-primary"
                                            style='float: right;'>View File</a>
                                        @endif
                            </div>
                        </div>
                         @endif 
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="name" >Proposed use of generated power with detailed configuration
                                    <span class="error">*</span> </label>
                                <input type="text" class="form-control" name="generated_power"
                                    value="{{$consumer['generated_power'] ?? ''}}" placeholder="Proposed use of generated power" required>
                                <span class="text-danger">{{ $errors->first('generated_power') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"   for="name" >Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)
                                    <span class="error">*</span> </label>
                                <input type="text"  class="form-control" name="required_biogas"
                                    value="{{$consumer['required_biogas'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('required_biogas') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="name">Proposed size of Biogas plant (m<sup>3</sup>)
                                    <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="plant_size"
                                    value="{{$consumer['plant_size'] ?? ''}}" placeholder="Proposed size of Biogas plant"  required>
                                <span class="text-danger">{{ $errors->first('plant_size') }}</span>
                            </div>
                        </div>

                        <div class="col-xxl-12">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label class="pading_top15_btm_5" style="    " for="name">Available population of cattle
                                        <span class="error">*</span></label>
                                </div>
                                <div class="col-md-12 inner_table_form mb-3 mt-2">
                                    <div class="row">
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                            <label class="pading_top15_btm_5" style="    " for="name">Number of Adults
                                                <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="cattles[adults]"
                                                placeholder=" Number of Adults"
                                                value="{{$consumer['cattles']['adults'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">

                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                            <label class="pading_top15_btm_5" style="    " for="name">Number of cattles smaller than 5 yrs
                                                <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="cattles[small]"
                                                placeholder="  Number of cattles smaller than 5 yrs"
                                                value="{{$consumer['cattles']['small']?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                            <span class="text-danger"></span>
                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                            <label class="pading_top15_btm_5"  style="    " for="name">Total number of dung in kg
                                                <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="cattles[dug_in_kg]"
                                                placeholder=" Total number of dung in kg"
                                                value="{{$consumer['cattles']['dug_in_kg'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                            <span class="text-danger"></span>

                                        </div>
                                        <div class="col-md-12">
                                            @error('cattles.*')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- <span class="text-danger"></span> -->
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">

                                <label class="pading_top15_btm_5" style="    " for="name">Any other source of waste like goats, pigs, poultry dairy effluent ,
                                    food
                                    &amp;
                                    kitchen , Agro/ Food processing waste etc.
                                    <span class="error">*</span></label>
                                     <input type="text" class="form-control" name="other_sources"
                                            placeholder="Write details here"
                                            value="{{$consumer['other_sources'] ?? ''}}" required title="Write details here">
                            </div>
                            
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <div class="col-md-12">

                                    <label class="pading_top15_btm_5"  for="">Agricultural waste (in kg) <span class="error">*</span></label>
                                    <input type="text" class="form-control" name="agricultural_waste"
                                        placeholder="waste" value="{{$consumer['agricultural_waste'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                    <span class="text-danger">{{ $errors->first('agricultural_waste') }}</span>
                                </div>
                            </div>
                        </div>

<div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Cost of proposed biogas plant (in Rs): <span class="error">*</span></label>
                                <input type="text" class="form-control" name="plant_cost"
                                    placeholder="Cost of proposed biogas plant"
                                    value="{{$consumer['plant_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('plant_cost') }}</span>
                            </div>
                        </div>
                        
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Number of latrine attached <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="latrine_attached_no"
                                    placeholder="Number of latrine attached"
                                    value="{{$consumer['latrine_attached_no'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('latrine_attached_no') }}</span>
                            </div>
                        </div>

                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Number of users <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="users_no"
                                    placeholder="Number of users" value="{{$consumer['users_no'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('users_no') }}</span>
                            </div>
                        </div>


                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="">Availability of land for proposed biogas plant and housing
              generator <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="land_for_plant"
                                    placeholder="Availability of land"
                                    value="{{$consumer['land_for_plant'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('land_for_plant') }}</span>
                            </div>
                        </div>

                        
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Types of engine proposed for power generation <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="engine_type"
                                    placeholder="Types of engine"
                                    value="{{$consumer['engine_type'] ?? ''}}" required>
                                <span class="text-danger">{{ $errors->first('engine_type') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Any other information regarding the project <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="project_information"
                                    placeholder="Any other information" value="{{$consumer['project_information']??''}}"  required>
                                <span class="text-danger">{{ $errors->first('project_information') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="" >Capacity of engine/dual fuel (used with bio fuel only)/Biogas
              micro
              turbines etc. (in kVA)  <span class="error">*</span></label>
                                <input type="text"  class="form-control " name="engine_capacity"
                                    placeholder="Capacity of engine/dual fuel"
                                    value="{{$consumer['engine_capacity'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('engine_capacity') }}</span>
                            </div>
                        </div>
                        
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Cost of proposed biogas plant (in Rs): <span class="error">*</span></label>
                                <input type="text" class="form-control" name="plant_cost"
                                    placeholder="Cost of proposed biogas plant "
                                    value="{{$consumer['plant_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('plant_cost') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="" >Manure Management and Handling system including safe and neat
              disposal
              for sale of Bio-manure <span class="error">*</span></label>
                                <input type="text" class="form-control" name="manure_management"
                                    placeholder="Manure Management and Handling system"
                                    value="{{$consumer['manure_management'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('manure_management') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="" >Approximate cost of electricity may be generated through
              Biogas (kWh/
              day) <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="electricity_cost"
                                    placeholder="Approximate cost of electricity"
                                    value="{{$consumer['electricity_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('electricity_cost') }}</span>
                            </div>
                        </div>
                        
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="" >Source of funds for meeting operation and maintenance cost of
              system <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="maintenance_funds"
                                    placeholder="Source of funds"
                                    value="{{$consumer['maintenance_funds'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('maintenance_funds') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="">Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal <span class="error">*</span></label>
                                <input type="text" class="form-control" name="mechanism_to_transfer"
                                    value="{{$consumer['mechanism_to_transfer']??''}}" placeholder="Mechanism to transfer the power plant" required
                                   >
                                <span class="text-danger">{{ $errors->first('mechanism_to_transfer') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="" >Estimated quantum of power to be generated through biogas plant,
              keeping in view the minimum 10 hours daily operation of the proposed power plant
              entirely based on Biogas generation <span class="error">*</span></label>
                                <input type="text"  class="form-control required" name="quantum_power"
                                    placeholder="Estimated quantum"
                                    value="{{$consumer['quantum_power'] ?? ''}}"  onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" required>
                                <span class="text-danger">{{ $errors->first('quantum_power') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-12 col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="">An undertaking to this effect from agency for procurement
              installation, operation and maintenance of the system on regular basis. Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" type="file" id="undertaking_nodal_ajency" name="undertaking_nodal_ajency" @if(!isset($consumer['undertaking_nodal_ajency'])) required @endif
                                   accept="application/pdf">
                                
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow</i></small>
                                        @if(isset($consumer['undertaking_nodal_ajency']) &&
                                $consumer['undertaking_nodal_ajency']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['undertaking_nodal_ajency'])}}"
                                    style='float: right;' class="text-primary">View File</a>
                                @endif
                                <span class="text-danger">{{ $errors->first('undertaking_nodal_ajency') }}</span>
                            </div>
                        </div>
                        
                        <div class="col-xxl-12  col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Upload cost of 100% biogas engine or dual fuel engine, coupled
              with
              Genset, associated Central panel and power room etc and cost of internal
              transmission system used for electrification. Only PDF format is accepted. 
                                    <span class="error">*</span> </label>
                                <input class="form-control" type="file" id="biogas_engine_file" name="biogas_engine_file"
                                     @if(!isset($consumer['biogas_engine_file'])) required @endif accept="application/pdf">
                              
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow</i></small>
                                          @if(isset($consumer['biogas_engine_file']) &&
                                $consumer['biogas_engine_file']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['biogas_engine_file'])}}" class="text-primary"
                                    style='float: right;
                                           '>View File</a>
                                @endif
                                <span class="text-danger">{{ $errors->first('biogas_engine_file') }}</span>
                            </div>
                        </div>
                        
                        <div class="col-xxl-12  col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="" >Upload details of own funds, bank loan, central finance assistance and total cost. Only PDF format is accepted. <span class="error">*</span></label>
                            <input class="form-control" type="file" id="project_funding" name="project_funding"
                                    @if(!isset($consumer['project_funding'])) required @endif accept="application/pdf"> 
                               
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow</i></small>
                                         @if(isset($consumer['project_funding']) && $consumer['project_funding']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['project_funding'])}}" style='float: right;'
                                    class="text-primary">View
                                    File</a>
                                @endif
                                <span class="text-danger">{{ $errors->first('project_funding') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-12  col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"   for="">Upload Procurement and commissioning details Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" type="file" id="commissioning_procurement_detail"
                                    name="commissioning_procurement_detail"
                                    @if(!isset($consumer['commissioning_procurement_detail'])) required @endif accept="application/pdf">
                               
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow)</i></small>
                                         @if(isset($consumer['commissioning_procurement_detail']) &&
                                $consumer['commissioning_procurement_detail']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['commissioning_procurement_detail'])}}"
                                    class="text-primary" style='float: right;'>View File</a>
                                @endif
                                <span
                                    class="text-danger">{{ $errors->first('commissioning_procurement_detail') }}</span>
                            </div>
                        </div>
<div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for="">Please upload file consisting of details of each raw material.  Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" @if(!isset($consumer['raw_material_file'])) required @endif type="file" id="raw_material_file" name="raw_material_file"
                                    value="{{$consumer['raw_material_file'] ?? ''}}" accept="application/pdf">
                               
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow</i></small>
                                         @if(isset($consumer['raw_material_file']) &&
                                $consumer['raw_material_file']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['raw_material_file'])}}" class="text-primary"
                                    style='float: right;
                                           '>View File</a>
                                @endif
                                <span class="text-danger">{{ $errors->first('raw_material_file') }}</span>
                                <!-- <input type="file" name="" id="" class="form-control"> -->
                            </div>
                        </div>
                        
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label class="pading_top15_btm_5"  for=""  value="">Proposed electrical load distribution with biogas power plant  <span class="error">*</span></label>
                                <input class="form-control" type="file" id="power_documents" name="power_documents"
                            value="{{$consumer['power_documents'] ?? ''}}"  @if(!isset($consumer['power_documents'])) required @endif accept="application/pdf">
                                
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow</i></small>
                                        @if(isset($consumer['power_documents']) &&
                                $consumer['power_documents']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['power_documents'])}}" style='float: right;'
                                    class="text-primary">View File</a>
                                @endif
                                <span class="text-danger">{{ $errors->first('power_documents') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group" >
                                <label class="pading_top15_btm_5"  for="">Upload Undertaking on Non- Judical Stamp/e -Stamp paper <span class="error">*</span></label>
                                <input class="form-control" type="file" id="undertaking" name="undertaking"   @if(!isset($consumer['undertaking'])) required @endif
                                  accept="application/pdf">
                                
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow</i></small>
                                        @if(isset($consumer['undertaking']) && $consumer['undertaking']!='')
                                <a href="{{URL::to($docBaseUrl.$consumer['undertaking'])}}" style='float: right;'
                                    class="text-primary">View File</a>
                                @endif

                                <span class="text-danger">{{ $errors->first('undertaking') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <div class="form-group"><label class="pading_top15_btm_5" style="    " for="name" >Land Document <span class="error">*</span>  </label><input type="file"  class="form-control" id="land_document" name="land_document" value="{{$consumer['land_document'] ?? ''}}" @if(!isset($consumer['land_document'])) required @endif accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  @if(isset($consumer['land_document']) && $consumer['land_document']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['land_document'])}}" class="text-primary"
                                            style='float: right;'>View File</a>
                                        @endif </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" >
                                    <div class="form-group"><label class="pading_top15_btm_5" style="    " for="name" >Plant Layout <span class="error">*</span>  </label><input type="file"  class="form-control" id="plant_layout" name="plant_layout" value="{{$consumer['plant_layout'] ?? ''}}" @if(!isset($consumer['plant_layout'])) required @endif accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  @if(isset($consumer['plant_layout']) && $consumer['plant_layout']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['plant_layout'])}}" class="text-primary"
                                            style='float: right;'>View File</a>
                                        @endif </div>
                                </div>
                                <div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" >
                                    <div class="form-group"><label class="pading_top15_btm_5" style="    " for="name" >Bank Manadate Form <span class="error">*</span>  </label><input type="file"  class="form-control" id="bank_manadate_form" name="bank_manadate_form" value="{{$consumer['bank_manadate_form'] ?? ''}}" @if(!isset($consumer['bank_manadate_form'])) required @endif accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow</i></small>
                                                  @if(isset($consumer['bank_manadate_form']) && $consumer['bank_manadate_form']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['bank_manadate_form'])}}" class="text-primary"
                                            style='float: right;'>View File</a>
                                        @endif </div>
                                </div>
                        <div class="col-xxl-12">
                            <input type="checkbox" id="" name="authorize" required value="1" @if(($consumer->authorize ?? '')
                            ==1)checked @endif>
                            <label class="pading_top15_btm_5" style="    " for="vehicle1" class="pt-3"> I authorize that entered information in proposal are
                                correct and verified <span class="error">*</span></label> <br>
                            <span class="text-danger">{{ $errors->first('authorize') }}</span>
                        </div>


                        <div class="col-xxl-12 text-center pt-3 pb-3">
                            <input type="submit" name="submit" value="save" class="btn btn-success btn-lg" id="">
                            <input type="hidden" name="editId" value="{{$consumer->id ?? 0}}">
                            @if(($consumer['final_submission'] ?? '') == '0')
                            <input type="submit"
                                class="mt-1 btn btn-success @if($consumer['final_submission']=='0') @else hidden  @endif"
                                value="Final Submission" name="final_submission"
                                onclick="if (confirm('Are You Sure ? Once You Submit Your Application, You Will Not Update it Latter')) {}else{return false;}">
                            @endif
                        </div>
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
@include('modals.consumerInstallerAssociation')
@endsection
@push('backend-js')
<script src="{{asset('public/js/custom.js')}}"></script>
@if(($consumer['final_submission'] ?? '') == '0')
<script>

$(document).ready(function() {

    getDistrictByState('{{ $consumer["state_id"] }}', '{{ $consumer["district_id"] }}');
    getSubDistrictByDistrict('{{ $consumer["district_id"] }}', '{{ $consumer["sub_district_id"] }}');
});
</script>

@endif
<script type="text/javascript">
$("#beneficiary_address").blur(function(){
   
$ad =$("#beneficiary_address").val();
$st = $("#state_id option:selected").text();
$dis = $("#district_id option:selected").text();
$s_dis = $("#sub_district_id option:selected").text();
$fulladd = $ad+" "+$s_dis+" "+$dis+" "+$st;
var settings = {
          'cache': false,
          'dataType': "jsonp",
          "async": true,
          "crossDomain": true,
          "url": 'https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer/findAddressCandidates?SingleLine="'+$fulladd+'"&category=&outFields=Addr_type&forStorage=false&f=pjson',
          "method": "GET",
          "headers": {
              "accept": "application/json",
              "Access-Control-Allow-Origin":"*"
          }
      }

      $.ajax(settings).done(function (response) {     
      $("#latitude").val(response['candidates'][0]['location']['y'].toFixed(5));
       $("#longitude").val(response['candidates'][0]['location']['x'].toFixed(5));
         // console.log(response['candidates'][0]['location']['x'].toFixed(5));
      });

})

function validate() {     
    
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

if($('#raw_material_file').val() != '') {            
      $.each($('#raw_material_file').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#commissioning_procurement_detail').val() != '') {            
      $.each($('#commissioning_procurement_detail').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#power_documents').val() != '') {            
      $.each($('#power_documents').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#biogas_engine_file').val() != '') {            
      $.each($('#biogas_engine_file').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#project_funding').val() != '') {            
      $.each($('#project_funding').prop("files"), function(k,v){
          var filename = v['name'];    
          var ext = filename.split('.').pop().toLowerCase();
          if($.inArray(ext, ['pdf']) == -1) {
              alert('Please upload only pdf format files.');
              return false;
          }
          return true;
      });        
}
if($('#undertaking_nodal_ajency').val() != '') {            
      $.each($('#undertaking_nodal_ajency').prop("files"), function(k,v){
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
   if(category=='SC' || category=='ST')
   {    
     $("#insertcaste").remove(); 
  var caste='<div class="col-xxl-6 col-xl-12 col-lg-12 col-md-12 col-12" id="insertcaste"><div class="form-group"><label class="pading_top15_btm_5" for="name" >Caste Certificate <span class="error">*</span>  </label><input type="file" required class="form-control" id="caste_certificate" name="caste_certificate" accept="application/pdf"><small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is Allow</i></small></div></div>';
    $(caste).insertAfter("#categorycode");
}else{
   $("#insertcaste").remove(); 
}

  });
});
    $("#consumerInterestForm").validate({  
  submitHandler: function(form) {
    submit();
  }
  });
</script>
@endpush
<!-- @section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection -->