@extends('layouts.masters.backend')
@section('content')
@section('title', 'Medium Biogas Interest Form')
@php $docBaseUrl =Auth::getDefaultDriver().'/preview-docs/BiogasAbove10KW/';
$cattles =  json_decode($consumer['cattles']);
$other_sources =  json_decode($consumer['   other_sources']);
@endphp
<style>
    .error{color: red}
    </style>
<div class="pagetitle">
    <h1>Medium Biogas Plants</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver().'/')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Medium Biogas Plants ( Above 25 M^3 to 25 M3) - Above 10 KW</li>
        </ol>
    </nav>
</div>
<section class="section dashboard manage_form_height">
    <div class="row">
        <form id="consumerInterestForm" action="{{URL::to(Auth::getDefaultDriver().'/updateMediumBiogasPlantsAbove10KW/'.$consumer['id'])}}"
            method="POST" enctype="multipart/form-data">
            @csrf
            <h4 class="pb-3">Proposal for Medium Biogas Plants ( Above 25 M^3 to 25 M3) - Above 10 KW</h2>

                <div class="col-lg-12 form_main_stng">
                    <div class="row form_cmn_stng">
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                            
                            <div class="form-group">
                                <label for="name">Beneficiary name : 
                                    </label>                             
                            </div><strong>{{Auth::user()->name}}</strong>  
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                            @if($logdata->beneficiary_address==1)
                            <div class="form-group">
                                <label for="name">Beneficiary Address
                                    <span class="error">*</span></label>

                                <textarea class="form-control" name="beneficiary_address" cols="30" rows="1"
                                    placeholder="Address Write here..."
                                    value="{{$consumer['beneficiary_address'] ?? ''}}" required>{{$consumer['beneficiary_address'] ?? ''}}</textarea>
                                <span class="text-danger">{{ $errors->first('beneficiary_address') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                                Beneficiary Address : 
                            </div><strong>{{$consumer['beneficiary_address'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             
                             <div class="form-group">
                                Beneficiary Address : 
                            </div><strong>{{$arr['state'] ?? ''}}</strong>
                          
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->district_id==1 || $logdata->sub_district==1)
                                    <div class="form-group">
                                        <label for="name" class="ellipse">{{__('District')}}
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
                                    @else
                             <div class="form-group">
                                District : {{$arr['district'] ?? ''}}
                            </div>
                            @endif
                                </div> 
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                                             @if($logdata->district_id==1 || $logdata->sub_district==1)
                                    <div class="form-group" >
                                        <label for="name" class="ellipse">{{ __('Sub District') }}
                                            <span class="error">*</span> 
                                        </label>
                                        @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['sub_district'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="sub_district_id"
                                                name="sub_district_id"
                                                required>
                                            <option value="" selected disabled>Select Sub-District</option>
                                            @foreach($sub_districts as $district)
                                            <option value="{{$district->code}}" @if(isset($consumer->district_id) && $district->code==$consumer->sub_district_id)selected
                                                    @endif>
                                                    {{$district->name}}</option>
                                                  @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('sub_district_id') }}</span>
                                            @endif
                                    </div>
                                    @else
                             <div class="form-group">
                                District : {{$arr['sub_district'] ?? ''}}
                            </div>
                            @endif
                                </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                            @if($logdata->gps==1)
                            <div class="form-group">
                                <label for="name">GPS of Plant site
                                    <span class="error">*</span></label>

                                <input type="text" class="form-control" name="gps"
                                    value="{{$consumer['gps'] ?? ''}}" required>
                                
                            </div><strong><span class="text-danger">{{ $errors->first('gps') }}</span></strong>
                            @else
                             <div class="form-group">
                                GPS of Plant site : 
                            </div><strong>{{$consumer['gps'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->contact_number==1)
                            <div class="form-group">
                                <label for="name">Contact Number of Plant site
                                    <span class="error">*</span></label>

                                <input type="text" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit" class="form-control required" name="contact_number"
                                    value="{{$consumer['contact_number'] ?? ''}}"  >
                                <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                                Contact Number of Plant site : 
                            </div> <strong>{{$consumer['contact_number'] ?? ''}}</strong>
                            @endif
                        </div>

                        <div class="col-xxl-12 border1px">
                             @if($logdata->state_agency_name==1)
                            <div class="form-group pb-4">
                                <label for="name">Name of address of the State Agency/BDTC who propose to undertake the
                                    work
                                    <span class="">*</span></label>

                                <textarea class="form-control" name="state_agency_name" cols="25" rows="2"
                                    placeholder="Address Write here..."
                                    value="{{$consumer['state_agency_name'] ?? ''}}" required>{{$consumer['state_agency_name'] ?? ''}}</textarea>
                                
                            </div><strong> <span class="text-danger">{{ $errors->first('state_agency_name') }}</span> </strong>
                             @else
                             <div class="form-group">
                                Name of address of the State Agency/BDTC who propose to undertake the
                                    work : 
                            </div>
                            <strong>{{$consumer['state_agency_name'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px" id="categorycode">
                             @if($logdata->category==1)
                            <div class="form-group">
                                <label for="name">Select Category
                                    <span class="error">*</span></label>

                                <select class="form-control" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="GENERAL" @if(($consumer->category ?? '') ==
                                        'GENERAL') selected
                                        @endif> General</option>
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
                                        @endif> 
                                    Public Organization</option>
                                    <option value="Others"> Others</option>
                                </select>
                                
                            </div> <strong><span class="text-danger">{{ $errors->first('category') }}</span></strong>
                             @else
                             <div class="form-group">
                                 Category : 
                            </div><strong> @if($consumer['category']=='GENERAL')
                                 General
                                  @elseif($consumer['category']=='SC')
                                   SC
                                    @elseif($consumer['category']=='ST')
                                   ST                          
                                   @elseif($consumer['category']=='B')
                                   Private
                                     @elseif($consumer['category']=='C')
                                     Government
                                       @elseif($consumer['category']=='D')
                                       Public Organization
                                         @else
                                     Others
                                      @endif</strong>
                           
                            @endif
                        </div>
                           @if(($consumer['category']=='SC' || $consumer['category']=='ST') && $logdata->category==1)
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px" >
                             <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12" id="insertcaste"><div class="form-group"><label for="name" class="ellipse">Caste Certificate <span class="error">*</span>  </label><input type="file" @if(!$consumer['caste_certificate']) required @endif class="form-control" id="caste_certificate" name="caste_certificate"> 

                            <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is Allow(Max :1MB)</i></small>
                                                  @if(isset($consumer['caste_certificate']) && $consumer['caste_certificate']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['caste_certificate'])}}" class="text-primary"
                                            style='float: right;'>View File</a>
                                        @endif
                        </div></div>
                        </div>
 @endif
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->generated_power==1)
                            <div class="form-group">
                                <label for="name" class="ellipse">Proposed use of generated power with detailed configuration
                                    <span class="error">*</span> </label>
                                <input type="text" class="form-control" name="generated_power"
                                    value="{{$consumer['generated_power'] ?? ''}}" required>
                                <span class="text-danger">{{ $errors->first('generated_power') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                               Proposed use of generated power with detailed configuration : 
                            </div><strong> {{$consumer['generated_power'] ?? ''}} </strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->required_biogas==1)
                            <div class="form-group">
                                <label for="name" class="ellipse">Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)
                                    <span class="error">*</span> </label>
                                <input type="text"  class="form-control" name="required_biogas"
                                    value="{{$consumer['required_biogas'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('required_biogas') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                               PMode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day) : 
                            </div><strong>{{$consumer['required_biogas'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->plant_size==1)
                            <div class="form-group">
                                <label for="name">Proposed size of Biogas plant (m3)
                                    <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="plant_size"
                                    value="{{$consumer['plant_size'] ?? ''}}"  required>
                                <span class="text-danger">{{ $errors->first('plant_size') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                               Proposed size of Biogas plant (m3): 
                            </div><strong>{{$consumer['plant_size'] ?? ''}}</strong>
                            @endif
                        </div>

                        <div class="col-xxl-12 border1px">
                              @if($logdata->cattles==1)
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="name">Available population of cattle
                                        <span class="error">*</span></label>
                                </div>
                                <div class="col-md-12 inner_table_form mb-3 mt-2">
                                    <div class="row">
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                            <label for="name">Number of Adults
                                                <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="cattles[adults]"
                                                placeholder=" Number of Adults"
                                                value="{{$cattles->adults ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">

                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                            <label for="name">Number of cattles smaller than 5 yrs
                                                <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="cattles[small]"
                                                placeholder="  Number of cattles smaller than 5 yrs"
                                                value="{{$cattles->small?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                            <span class="text-danger"></span>
                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                            <label for="name">Total number of dung in kg
                                                <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="cattles[dug_in_kg]"
                                                placeholder=" Total number of dung in kg"
                                                value="{{$cattles->dug_in_kg ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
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
                             @else
                             <div class="form-group">
                             <div class="col-md-12">
                                    <label for="name">Available population of cattle</label>
                                        
                                </div>
                               <div class="row" style="padding-left:15px; padding-right:15px">
                               <div class="col-md-12" style="background: #ffffff;
    border: 1px solid #dedede;
    padding-top: 10px;
    padding-bottom: 15px;"> 
                                <div class="row">
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                               Number of Adults <strong>{{$cattles->adults ?? ''}}</strong> 
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                               Number of cattles smaller than 5 yrs <strong>{{$cattles->small?? ''}}</strong>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12"> 
                               Total number of dung in kg <strong>{{$cattles->dug_in_kg ?? ''}}</strong>
                                </div>
                                </div>
                               </div>
                               </div>
                            </div>
                            @endif
                        </div>
                         @if($logdata->other_sources==1)
                        <div class="form-group border1px">
                            <div class="col-md-12 ">

                                <label for="name">Any other source of waste like goats, pigs, poultry dairy effluent ,
                                    food
                                    &amp;
                                    kitchen , Agro/ Food processing waste etc.
                                    <span class="error">*</span></label>
                            </div>
                            <div class="col-md-12 inner_table_form mb-3 mt-2">
                                <div class="row">
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                        <label for="name">Number of animals/birds
                                            <span class="error">*</span></label>
                                        <input type="text" class="form-control" name="other_sources[animals]"
                                            placeholder=" Number of animals/birds"
                                            value="{{$other_sources->animals??''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                        <span class="text-danger"></span>
                                    </div>
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                        <label for="name">Total number of dropping in kg
                                            <span class="error">*</span></label>
                                        <input type="text" class="form-control" name="other_sources[dropping]"
                                            placeholder=" Total number of dropping in kg"
                                            value="{{$other_sources->dropping ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                        <span class="text-danger"></span>
                                    </div>
                                    <div class="col-md-12">
                                        @error('other_sources.*')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                         @else
                             <div class="form-group border1px">
                              Any other source of waste like goats, pigs, poultry dairy effluent ,
                                    food kitchen , Agro/ Food processing waste etc.:<br>umber of animals/birds {{$other_sources->animals ?? ''}}<br>
                                    Total number of dropping in kg 
                            </div><strong>{{$other_sources->dropping ?? ''}}</strong>
                            @endif
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->agricultural_waste==1)
                            <div class="form-group">
                                <div class="col-md-12">

                                    <label for="">Agricultural waste (in kg) <span class="error">*</span></label>
                                    <input type="text" class="form-control" name="agricultural_waste"
                                        placeholder="waste" value="{{$consumer['agricultural_waste'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                    
                                </div><span class="text-danger">{{ $errors->first('agricultural_waste') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                             Agricultural waste (in kg) .: 
                            </div><strong>{{$consumer['agricultural_waste'] ?? ''}}</strong>
                            @endif
                        </div>


                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                              @if($logdata->raw_material_file==1)
                            <div class="form-group">
                                <label for="">Please upload file consisting of details of each raw material.  Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="raw_material_file"
                                    required>
                                @if(isset($consumer['raw_material_file']) &&
                                $consumer['raw_material_file']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :
                                        1MB)</i></small>
                                
                                @endif
                                <span class="text-danger">{{ $errors->first('raw_material_file') }}</span>
                                <!-- <input type="file" name="" id="" class="form-control"> -->
                            </div>
                            @else
                             <div class="form-group">
                                Upload file consisting of details of each raw material.  Only PDF format is accepted.
                             <a href="{{URL::to($docBaseUrl.$consumer['raw_material_file'])}}" class="text-primary"
                                    style='float: right;
                                           '>View File</a>
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                            @if($logdata->latrine_attached_no==1)
                            <div class="form-group">
                                <label for="">Number of latrine attached <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="latrine_attached_no"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['latrine_attached_no'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('latrine_attached_no') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                               Number of latrine attached:
                            
                            </div><strong>{{$consumer['latrine_attached_no'] ?? ''}}</strong>
                            @endif
                        </div>

                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->users_no==1)
                            <div class="form-group">
                                <label for="">Number of users <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="users_no"
                                    placeholder=" Total number of users" value="{{$consumer['users_no'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('users_no') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                              Number of users:
                            
                            </div><strong>{{$consumer['users_no'] ?? ''}}</strong>
                            @endif
                        </div>


                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->land_for_plant==1)
                            <div class="form-group" >
                                <label for="">Availability of land for proposed biogas plant and housing
              generator <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="land_for_plant"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['land_for_plant'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('land_for_plant') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                            Availability of land for proposed biogas plant and housing
              generator:
                            
                            </div> <strong>{{$consumer['land_for_plant'] ?? ''}}</strong>
                            @endif
                        </div>

                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->commissioning_procurement_detail==1)
                            <div class="form-group">
                                <label for="">Upload Procurement and commissioning details Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile"
                                    name="commissioning_procurement_detail"
                                    required>
                                @if(isset($consumer['commissioning_procurement_detail']) &&
                                $consumer['commissioning_procurement_detail']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :
                                        1MB)</i></small>
                              
                                @endif
                                <span
                                    class="text-danger">{{ $errors->first('commissioning_procurement_detail') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                            Upload Procurement and commissioning details Only PDF format is accepted.:
                             <a href="{{URL::to($docBaseUrl.$consumer['commissioning_procurement_detail'])}}"
                                    class="text-primary" style='float: right;'>View File</a>
                            </div>
                            @endif
                        </div>

                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px ">
                             @if($logdata->quantum_power==1)
                            <div class="form-group" >
                                <label for="" class="ellipse">Estimated quantum of power to be generated through biogas plant,
              keeping in view the minimum 10 hours daily operation of the proposed power plant
              entirely based on Biogas generation <span class="error">*</span></label>
                                <input type="text"  class="form-control required" name="quantum_power"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['quantum_power'] ?? ''}}" required>
                                <span class="text-danger">{{ $errors->first('quantum_power') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                           Estimated quantum of power to be generated through biogas plant,
              keeping in view the minimum 10 hours daily operation of the proposed power plant
              entirely based on Biogas generation :
                             
                            </div><strong> {{$consumer['quantum_power'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                            @if($logdata->power_documents==1)
                            <div class="form-group">
                                <label for="" class="ellipse" value="">Proposed electrical load distribution with biogas power plant  <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="power_documents"
                                    required>
                                @if(isset($consumer['power_documents']) &&
                                $consumer['power_documents']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :
                                        1MB)</i></small>
                              
                                @endif
                                <span class="text-danger">{{ $errors->first('power_documents') }}</span>
                            </div>
                              @else                            
                            <div class="form-group">
                    Proposed electrical load distribution with biogas power plant: <a href="{{URL::to($docBaseUrl.$consumer['power_documents'])}}" style='float: right;'
                                    class="text-primary">View File</a> 
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->engine_type==1)
                            <div class="form-group">
                                <label for="">Types of engine proposed for power generation <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="engine_type"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['engine_type'] ?? ''}}" required>
                                <span class="text-danger">{{ $errors->first('engine_type') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                          Types of engine proposed for power generation :
                             
                            </div> <strong>{{$consumer['engine_type'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->engine_capacity==1)
                            <div class="form-group">
                                <label for="" class="ellipse">Capacity of engine/dual fuel (used with bio fuel only)/Biogas
              micro
              turbines etc. (in kVA)  <span class="error">*</span></label>
                                <input type="text"  class="form-control " name="engine_capacity"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['engine_capacity'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('engine_capacity') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                          Capacity of engine/dual fuel (used with bio fuel only)/Biogas micro turbines etc. (in kVA) :
                             
                            </div><strong>{{$consumer['engine_capacity'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->engine_capacity==1)
                            <div class="form-group">
                                <label for="">Upload cost of 100% biogas engine or dual fuel engine, coupled
              with
              Genset, associated Central panel and power room etc and cost of internal
              transmission system used for electrification. Only PDF format is accepted. 
                                    <span class="error">*</span> </label>
                                <input class="form-control" type="file" id="formFile" name="biogas_engine_file"
                                    required>
                                @if(isset($consumer['biogas_engine_file']) &&
                                $consumer['biogas_engine_file']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>
                              
                                @endif
                                <span class="text-danger">{{ $errors->first('biogas_engine_file') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                         Upload cost of 100% biogas engine or dual fuel engine, coupled
              with
              Genset, associated Central panel and power room etc and cost of internal
              transmission system used for electrification. Only PDF format is accepted.  :
                           <a href="{{URL::to($docBaseUrl.$consumer['biogas_engine_file'])}}" class="text-primary"
                                    style='float: right;
                                           '>View File</a>
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->plant_cost==1)
                            <div class="form-group">
                                <label for="">Cost of proposed biogas plant (in Rs): <span class="error">*</span></label>
                                <input type="text" class="form-control" name="plant_cost"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['plant_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('plant_cost') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                         Cost of proposed biogas plant (in Rs) :                        
                            </div><strong> {{$consumer['plant_cost'] ?? ''}}  </strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                              @if($logdata->manure_management==1)
                            <div class="form-group">
                                <label for="" >Manure Management and Handling system including safe and neat
              disposal
              for sale of Bio-manure <span class="error">*</span></label>
                                <input type="text" class="form-control" name="manure_management"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['manure_management'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('manure_management') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                         Manure Management and Handling system including safe and neat
              disposal
              for sale of Bio-manure:                          
                            </div><strong>{{$consumer['manure_management'] ?? ''}}</strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                              @if($logdata->electricity_cost==1)
                            <div class="form-group" >
                                <label for="" >Approximate cost of electricity may be generated through
              Biogas (kWh/
              day) <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="electricity_cost"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['electricity_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('electricity_cost') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                         Approximate cost of electricity may be generated through
              Biogas (kWh/
              day)                         
                            </div> <strong>{{$consumer['electricity_cost'] ?? ''}} </strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                               @if($logdata->project_funding==1)
                            <div class="form-group" >
                                <label for="" class="ellipse">Upload details of own funds, bank loan, central finance assistance and total cost. Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="project_funding"
                                   required> 
                                @if(isset($consumer['project_funding']) && $consumer['project_funding']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>
                               
                                @endif
                                <span class="text-danger">{{ $errors->first('project_funding') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                         Upload details of own funds, bank loan, central finance assistance and total cost. Only PDF format is accepted.:   <a href="{{URL::to($docBaseUrl.$consumer['project_funding'])}}" style='float: right;'
                                    class="text-primary">View
                                    File</a>                   
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->maintenance_funds==1)
                            <div class="form-group">
                                <label for="" class="ellipse">Source of funds for meeting operation and maintenance cost of
              system <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="maintenance_funds"
                                    placeholder=" Total number of dropping in kg"
                                    value="{{$consumer['maintenance_funds'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('maintenance_funds') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                        Source of funds for meeting operation and maintenance cost of
              system:                
                            </div><strong>{{$consumer['maintenance_funds'] ?? ''}} </strong>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->undertaking_nodal_ajency==1)
                            <div class="form-group" >
                                <label for="">An undertaking to this effect from agency for procurement
              installation, operation and maintenance of the system on regular basis. Only PDF format is accepted. <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="undertaking_nodal_ajency" required
                                   >
                                @if(isset($consumer['undertaking_nodal_ajency']) &&
                                $consumer['undertaking_nodal_ajency']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>
                                
                                @endif
                                <span class="text-danger">{{ $errors->first('undertaking_nodal_ajency') }}</span>
                            </div>
                            @else
                             <div class="form-group">
                       An undertaking to this effect from agency for procurement
              installation, operation and maintenance of the system on regular basis. Only PDF format is accepted.:  <a href="{{URL::to($docBaseUrl.$consumer['undertaking_nodal_ajency'])}}"
                                    style='float: right;' class="text-primary">View File</a>       
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->mechanism_to_transfer==1)
                            <div class="form-group" >
                                <label for="">Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="mechanism_to_transfer"
                                    placeholder=" Total number of dropping in kg" value="{{$consumer['mechanism_to_transfer']}}" required
                                   >
                                <span class="text-danger">{{ $errors->first('mechanism_to_transfer') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                       Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal: {{$consumer['mechanism_to_transfer']}}    
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->project_information==1)
                            <div class="form-group">
                                <label for="">Any other information regarding the project <span class="error">*</span></label>
                                <input type="text" class="form-control required" name="project_information"
                                    placeholder=" Total number of dropping in kg" value="{{$consumer->project_information}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Only enter numeric digit">
                                <span class="text-danger">{{ $errors->first('project_information') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                     Any other information regarding the project: {{$consumer['project_information']}}    
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->undertaking==1)
                            <div class="form-group" >
                                <label for="">Upload Undertaking on Non- Judical Stamp/e -Stamp paper <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="undertaking" required
                                  >
                                @if(isset($consumer['undertaking']) && $consumer['undertaking']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>
                               
                                @endif

                                <span class="text-danger">{{ $errors->first('undertaking') }}</span>
                            </div>
                             @else
                             <div class="form-group">
                    Upload Undertaking on Non- Judical Stamp/e -Stamp paper:   <a href="{{URL::to($docBaseUrl.$consumer['undertaking'])}}" style='float: right;'
                                    class="text-primary">View File</a> 
                            </div>
                            @endif
                        </div>

                         <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->plant_layout==1)
                            <div class="form-group">
                                <label for="">Plant Layout <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="plant_layout" required
                                  >
                                @if(isset($consumer['plant_layout']) && $consumer['plant_layout']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>
                               
                                @endif                                
                            </div>
                             @else
                             <div class="form-group">
                    Plant Layout:   <a href="{{URL::to($docBaseUrl.$consumer['plant_layout'])}}" style='float: right;'
                                    class="text-primary">View File</a> 
                            </div>
                            @endif
                        </div>
                         <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->land_document==1)
                            <div class="form-group" >
                                <label for="">Land Document <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="land_document" required
                                  > 
                                @if(isset($consumer['land_document']) && $consumer['land_document']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>
                               
                                @endif                               
                            </div>
                             @else
                             <div class="form-group">
                   Land Document:   <a href="{{URL::to($docBaseUrl.$consumer['land_document'])}}" style='float: right;'
                                    class="text-primary">View File</a> 
                            </div>
                            @endif
                        </div>
                         <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 border1px">
                             @if($logdata->bank_manadate_form==1)
                            <div class="form-group" >
                                <label for="">Bank Manadate Form <span class="error">*</span></label>
                                <input class="form-control" type="file" id="formFile" name="bank_manadate_form" required
                                  >
                                @if(isset($consumer['bank_manadate_form']) && $consumer['bank_manadate_form']!='')
                                <small class="text-primary"><i style="font-size: 12px !important;">Only PDF format is
                                        Allow(Max :1MB)</i></small>                               
                                @endif
                            </div>
                             @else
                             <div class="form-group">
                    Bank Manadate Form:   <a href="{{URL::to($docBaseUrl.$consumer['bank_manadate_form'])}}" style='float: right;'
                                    class="text-primary">View File</a> 
                            </div>
                            @endif
                        </div>
                        <div class="col-xxl-12 text-center pt-3 pb-3">
                            <input type="submit" name="Update" value="Update" class="btn btn-success btn-lg" id="">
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
<script src="{{asset('public/js/custom.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
@if(($consumer['final_submission'] ?? '') == '0')
<script>
$(document).ready(function() {
    getDistrictByState('{{ $consumer["state_id"] }}', '{{ $consumer["district_id"] }}');
    getSubDistrictByDistrict('{{ $consumer["district_id"] }}', '{{ $consumer["sub_district_id"] }}');
});

</script>
@endif
<script type="text/javascript">
    $("#consumerInterestForm").validate({

  submitHandler: function(form) {
    submit();
  }
  });


function validate() {
    var file_size = $('#undertaking')[0].files[0].size;
    if(file_size>1048576) {
       alert('File size is not greater than 1MB');
        return false;
    } 
    return true;
}

$(document).ready(function(){
  $("#category").change(function(){
   var category = $("#category").val();
   var caste="";
   if(category=='ST' || category=='SC')
   {
     $("#insertcaste").remove(); 
  var caste='<div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12" id="insertcaste"><div class="form-group"><label for="name" class="ellipse">Caste Certificate <span class="error">*</span>  </label><input type="file" required class="form-control" id="caste_certificate" name="caste_certificate"> </div></div>';
    $(caste).insertAfter("#categorycode");
}else{
   $("#insertcaste").remove(); 
}

  });
});
</script>
<!-- @section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection -->