@extends('layouts.masters.backend')
@section('content')
@section('title', 'Consumer Interest Form')
@php $docBaseUrl =Auth::getDefaultDriver().'/preview-docs/BioDocument/';

$cattles_details =  json_decode($consumer['cattles_details']);
$other_sources =  json_decode($consumer['other_sources']);


@endphp
<style>
    .error{color: red};
   
    </style>
<div class="container-fluid">
    <div class="row">
        <div class="pagetitle">
            <h1>Medium Biogas Plants</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver().'/')}}">Home</a></li>
                    <li class="breadcrumb-item active">Proposal for Medium Biogas Plants ( Above 25 M^3 to 25 M^3) -
                        Upto 10 KW</li>
                </ol>
            </nav>
        </div>
        @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message') }}
        </div>
        @endif
        <section class="section dashboard manage_form_height">
            <div class="row">
                <form id="consumerInterestForm" action="{{URL::to(Auth::getDefaultDriver().'/updateMediumBiogasPlants/'.$consumer['id'])}}"
                    method="POST" enctype="multipart/form-data" onSubmit="return validate();">
                    @csrf
                    <h4 class="pb-3">Proposal for Medium Biogas Plants ( Upto 4 class="pb-3"5 M^3 to 25 M3) - Upto 10 KW
                        </h2>
                        <div class="col-lg-12 form_main_stng">
                            <div class="row form_cmn_stng">
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                      @if($logdata->organization_name==1)
                                    <div class="form-group" >                                      
                                        <label for="name" class="ellipse">Name of state Govt. Nodal Deptt. / Nodal
                                            Agency / BDFTC/KVIC Or other Approved Organization
                                        </label>
                                        <input type="text" class="form-control" name="organization_name"
                                            value="
                                            " placeholder="Name of state Govt. Nodal Deptt. / Nodal
                                            Agency.."  required title="Please enter organization name">
                                        <span class="text-danger">{{ $errors->first('organization_name') }}</span>
                                       
                                    </div>
                                     @else
                                    <div class="form-group" >
                                        Name of state Govt. Nodal Deptt. / Nodal Agency / BDFTC/KVIC Or other Approved Organization
                                    </div>
                                    <strong>{{$consumer['organization_name'] ?? ''}}</strong>
                                        @endif

                                        
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->organization_address==1)
                                    <div class="form-group">
                                        <label for="name" class="ellipse">Address of state Govt. Nodal Deptt. / Nodal
                                            Agency / BDFTC/KVIC Or other Approved Organization
                                            <span class="error">*</span> 
                                        </label>
                                        <textarea class="form-control" name="organization_address" cols="30" rows="1"
                                            placeholder="Address Write here..." title="Please enter address" required>{{$consumer['organization_address'] ?? ''}}</textarea>
                                        <span class="text-danger">{{ $errors->first('organization_address') }}</span>
                                    </div>
                                      @else
                                    <div class="form-group" >
                                        Address of state Govt. Nodal Deptt. / Nodal
                                            Agency / BDFTC/KVIC Or other Approved Organization
                                    </div>
                                    <strong>{{$consumer['organization_address'] ?? ''}}</strong>
                                        @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">                                    
                                    <div class="form-group" >
                                       State
                                         
                                    </div>   
                                    <strong>{{$arr['state'] ?? ''}}</strong>                                                                    
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->district_id==1 || $logdata->sub_district_id==1)
                                    <div class="form-group">
                                        <label for="name" class="ellipse">{{__('District')}}
                                            <span class="error">*</span>                                       
                                        </label>
                                       <select class="form-control" id="district_id" name="district_id"
                                                onchange="getSubDistrictByDistrict(this.value,'')" required title="Please enter district">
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
                                    <div class="form-group" >
                                       District
                                           
                                    </div>
                                    <strong>{{$arr['district'] ?? ''}}</strong> 
                                    @endif
                                </div> 
                                        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                             @if($logdata->district_id==1 || $logdata->sub_district_id==1)
                                    <div class="form-group" >
                                        <label for="name" class="ellipse">{{ __('Sub District') }}
                                            <span class="error">*</span> 
                                        </label>
                                        @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['sub_district'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="sub_district_id"
                                                name="sub_district_id"
                                                required title="Please enter sub district">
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
                                    <div class="form-group" >
                                       District
                                         
                                    </div>
                                    <strong>{{$arr['sub_district'] ?? ''}}</strong>   
                                    @endif
                                </div>
                                  
                      
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                      @if($logdata->project_name==1)
                                    <div class="form-group">
                                        <label for="name" class="ellipse">Name of Project executing organisation/agency (If other than SNA/SND/BDTC/KVIC)
                                            <span class="error">*</span> 
                                        </label>
                                        <input type="text" class="form-control" name="project_name"
                                            value="{{$consumer['project_name'] ?? ''}}" placeholder="Project Name" required title="Please enter project name">
                                        <span class="text-danger">{{ $errors->first('project_name') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" >
                                       Name of Project executing organisation/agency (If other than SNA/SND/BDTC/KVIC)
                                        <strong>{{$consumer['project_name'] ?? ''}}</strong>    
                                    </div>
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->project_address==1)
                                    <div class="form-group" >
                                        <label for="name" class="ellipse">Address of Project executing organisation/agency (If other than SNA/SND/BDTC/KVIC)
                                            <span class="error">*</span> 
                                        </label>
                                        <textarea class="form-control" name="project_address" cols="30" rows="1"
                                            placeholder="Address Write here..."
                                            value="{{$consumer['project_address'] ?? ''}}"  required title="Please enter address">{{$consumer['project_address'] ?? ''}}</textarea>
                                        <span class="text-danger">{{ $errors->first('project_address') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" >
                                     Address of Project executing organisation/agency (If other than SNA/SND/BDTC/KVIC)<br><br><br>
                                        <strong>{{$consumer['project_address'] ?? ''}}</strong>    
                                    </div>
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
                                <div class="col-xxl-12 border1px">
                                     @if($logdata->applications_details==1)
                                    <div class="form-group ">
                                        <label style="min-height: auto; padding-bottom:8px" for="name">Details of site indicating location and address with expected
                                            load
                                            and use of electricity or biogas for thermal applications
                                            <span class="">*</span></label>

                                        <textarea class="form-control" name="applications_details" cols="25" rows="2"
                                            placeholder="Details Write here..."
                                            value="{{$consumer['applications_details'] ?? ''}}" required title="Please enter details">{{$consumer['applications_details'] ?? ''}}</textarea>
                                        <span class="text-danger">{{ $errors->first('applications_details') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" >
                                    Details of site indicating location and address with expected
                                            load
                                            and use of electricity or biogas for thermal applications<br><br><br>
                                         
                                    </div><strong>{{$consumer['applications_details'] ?? ''}}</strong>   
                                    @endif
                                </div>
                                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12 border1px">
                                     @if($logdata->capacity==1)
                                    <div class="form-group" >
                                        <label style="min-height: auto; padding-bottom:8px" for="name" class="ellipse">Capacity of biogas plant (cubic meter per
                                            day/per
                                            hour)
                                            <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="capacity"
                                            value="{{$consumer['capacity'] ?? ''}}"  placeholder="Capacity of biogas plant" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required title="Please only enter numeric digit" min="0" required>
                                        <span class="text-danger">{{ $errors->first('capacity') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" >
                                   Capacity of biogas plant (cubic meter per day/per hour)<br><br><br>
                                            
                                    </div><strong>{{$consumer['capacity'] ?? ''}}</strong>
                                    @endif
                                </div>
                               
                                <div class="col-xxl-12 border1px">
                                    @if($logdata->cattles_details==1)
                                    <div class="form-group" >
                                        <div class="col-md-12">
                                            <label style="min-height: inherit;" for="name">Mention Details of cattles
                                                <span class="error">*</span></label>
                                        </div>

                                        <div class="col-md-12 inner_table_form mb-3 mt-2">
                                            <div class="row">
                                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 mb-3">

                                                    <input type="text" class="form-control"
                                                        name="cattles_details[no_adult]" placeholder="Number Of Adult"
                                                        value="{{$cattles_details->no_adult ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required  min="0" title="Please only enter numeric digit">
                                                    <span class="text-danger"></span>
                                                </div>
                                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                                    <input type="text" class="form-control"
                                                        name="cattles_details[age]" placeholder=" Number Of Age"
                                                        value="{{$cattles_details->age ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required  min="0" title="Please only enter numeric digit">
                                                    <span class="text-danger"></span>
                                                </div>
                                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 mb-3">
                                                    <input type="text" class="form-control required"
                                                        name="cattles_details[weight]" placeholder="Number Of Weight"
                                                        value="{{$cattles_details->weight ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required  min="0" title="Please only enter numeric digit">
                                                </div>
                                                <div class="col-md-12">
                                                    @error('cattles_details.*')
                                                    <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <span class="text-danger"></span> -->
                                    </div>
                                     @else
                                    <div class="form-group border1px" >
                                  <span> Adult: {{$cattles_details->no_adult ?? ''}}<br>
                                Age: {{$cattles_details->age ?? ''}}<br>
                                Weight: {{$cattles_details->weight ?? ''}} </span>  
                                    </div>
                                    @endif
                                    
                                </div>
                                  @if($logdata->other_sources==1)
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label for="name">Any other source of waste like goats, pigs, poultry dairy
                                            effluent
                                            , food &amp; kitchen , Agro/ Food processing waste etc.
                                            <span class="error">*</span></label>
                                    </div>
                                    <div class="col-md-12 inner_table_form mb-3 mt-2 ">
                                        <div class="row">
                                            <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 ">
                                                <input type="text" class="form-control"
                                                    name="other_sources[No_animals]" placeholder=" Number Of Animals"
                                                    value="{{$other_sources->No_animals ?? '0'}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                            </div>
                                            <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12">
                                                <input type="text" class="form-control required"
                                                    name="other_sources[weight]" placeholder="Number Of Weight"
                                                    value="{{$other_sources->weight ?? '0'}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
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
                                 
                                    <div class="form-group border1px" >
                                  <span> Adult: {$cattles_details->no_adult ?? ''}}<br>
                                Age: {{$cattles_details->age ?? ''}}<br>
                                Weight: {{$cattles_details->weight ?? ''}} </span>  
                                    </div>
                                    @endif
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->manufacturer_name==1)
                                    <div class="form-group" >
                                        <label style="padding-bottom:8px; min-height:71px" for="" class="ellipse">Name of manufacturer/supplier and cost of 100% biogas engines, Dg-Genset and associated control panel etc   <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="manufacturer_name"
                                            placeholder=" Name of manufacturer/supplier"
                                            value="{{$consumer['manufacturer_name'] ?? ''}}" required title="Please enter Name of manufacturer/supplier">
                                        <span class="text-danger">{{ $errors->first('manufacturer_name') }}</span>
                                    </div>
                                     @else
                                    <div  class="form-group" style="padding-bottom:8px; min-height:71px" >
                                   Name of manufacturer/supplier and cost of 100% biogas engines, Dg-Genset and associated control panel etc 
                                        
                                    </div><strong>{{$consumer['manufacturer_name'] ?? ''}}</strong>    
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                    @if($logdata->required_daily_power==1)
                                    <div class="form-group">
                                        <label for="" class="ellipse">Required daily demand/ power in KWh/day <span class="error">*</span> </label>
                                        <input type="text" step="any" class="form-control"
                                            name="required_daily_power"
                                            placeholder=" Required daily demand/ power in KWh/day "
                                            value="{{$consumer['required_daily_power'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger">{{ $errors->first('required_daily_power') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group" style="min-height:71px;" >
                                   Required daily demand/ power in KWh/day 
                                         
                                    </div><strong>{{$consumer['required_daily_power'] ?? ''}}</strong>   
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                      @if($logdata->biogas_generation==1)
                                    <div class="form-group">
                                        <label style="min-height:71px;" for="" class="ellipse">Required amount of biogas generation daily (in cubic metre) including cooking/heating /cooling etc (Kcal requirement per day for thermal energy applications) <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="biogas_generation"
                                            placeholder="Biogas Generation in cubic meter"
                                            value="{{$consumer['biogas_generation'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger">{{ $errors->first('biogas_generation') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" style="min-height:71px;">
                                   Required amount of biogas generation daily (in cubic metre) including cooking/heating /cooling etc (Kcal requirement per day for thermal energy applications) 
                                          
                                    </div><strong>{{$consumer['biogas_generation'] ?? ''}}</strong>  
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->no_of_plants==1)
                                    <div class="form-group" >
                                        <label style="min-height:71px;" for="" class="ellipse">No. of Biogas plants units with capacity of each cubic metre proposed  <span class="error">*</span> </label>
                                        <input type="text" step="any" class="form-control"
                                            name="no_of_plants" placeholder="Plant Capacity in cubic meter"
                                            value="{{$consumer['no_of_plants'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger">{{ $errors->first('no_of_plants') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" style="min-height:71px;" >
                                  No. of Biogas plants units with capacity of each cubic metre proposed 
                                           
                                    </div><strong>{{$consumer['no_of_plants'] ?? ''}}</strong> 
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->actual_cost==1)
                                    <div class="form-group">
                                        <label style="min-height:71px;" for="" class="ellipse">Estimated actual cost worked out by concerned user agency / manufacturer and verified by concerened SND / SNA / KVIC / BDTC etc  <span class="error">*</span> </label>
                                        <input type="text" class="form-control" name="actual_cost"
                                            placeholder="Actual cost" value="{{$consumer['actual_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger">{{ $errors->first('actual_cost') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group" style="min-height:71px;">
                                 Estimated actual cost worked out by concerned user agency / manufacturer and verified by concerened SND / SNA / KVIC / BDTC etc 
                                          
                                    </div><strong>{{$consumer['actual_cost'] ?? ''}}</strong>  
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->operational_hours==1)
                                    <div class="form-group">
                                        <label style="min-height:71px;" for="" class="ellipse">Proposed operational hours per day entirely based on Biogas (100 % biogas utilization basis)  <span class="error">*</span> </label>
                                        <input type="text" step="any" class="form-control"
                                            name="operational_hours" placeholder="Hours"
                                            value="{{$consumer['operational_hours'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger">{{ $errors->first('operational_hours') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group" style="min-height:71px;">
                                Proposed operational hours per day entirely based on Biogas (100 % biogas utilization basis)  
                                           
                                    </div><strong>{{$consumer['operational_hours'] ?? ''}}</strong> 
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->project_cost==1)
                                    <div class="form-group">
                                        <label style="min-height:71px;" for="" class="ellipse">Total estimated project cost (in Rs.)  <span class="error">*</span>  </label>
                                        <input type="text" class="form-control required" name="project_cost"
                                            placeholder="Project Cost" value="{{$consumer['project_cost'] ?? ''}}" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit">
                                        <span class="text-danger">{{ $errors->first('project_cost') }}</span>
                                    </div>
                                     @else
                                    <div class="form-group" style="min-height:71px;">
                                Total estimated project cost (in Rs.) 
                                           
                                    </div><strong>{{$consumer['project_cost'] ?? ''}}</strong> 
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                    @if($logdata->amount_of_cfa==1)
                                    <div class="form-group">
                                        <label style="min-height:71px;" for="" class="ellipse">Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)  <span class="error">*</span>  </label>
                                        <input type="text" onKeyPress="if(isNumeric(this.value)) return false;" pattern="^[0-9]+$" required min="0" title="Please only enter numeric digit" class="form-control "
                                            name="amount_of_cfa" placeholder="No of plant Units"
                                            value="{{$consumer['amount_of_cfa'] ?? ''}}" >
                                        <span class="text-danger">{{ $errors->first('amount_of_cfa') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group" style="min-height:71px;">
                                Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)  
                                         
                                    </div><strong>{{$consumer['amount_of_cfa'] ?? ''}}</strong>   
                                    @endif
                                </div>
                                <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12 border1px">
                                     @if($logdata->amount_of_cfa==1)
                                    <div class="form-group" >
                                        <label for="">Upload Undertaking on Non- Judical Stamp/e -Stamp paper only specified format is allowed in PDF   <span class="error">*</span> </label>
                                        <input class="form-control" type="file" id="undertaking" name="undertaking"
                                            value="{{$consumer['undertaking'] ?? ''}}" @if(!isset($consumer['undertaking'])) required @endif accept="application/pdf">
                                      
                                        <small class="text-primary"><i style="font-size: 12px !important;">Only PDF
                                                format is
                                                Allow(Max :
                                                1MB)</i></small>
                                                  @if(isset($consumer['undertaking']) && $consumer['undertaking']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['undertaking'])}}" class="text-primary"
                                            style='float: right;'>View File</a>
                                        @endif
                                        <span class="text-danger">{{ $errors->first('undertaking') }}</span>
                                    </div>
                                    @else
                                    <div class="form-group"  >
                               Upload Undertaking on Non- Judical Stamp/e -Stamp paper only specified format is allowed in PDF   
                                        @if(isset($consumer['undertaking']) && $consumer['undertaking']!='')
                                        <a href="{{URL::to($docBaseUrl.$consumer['undertaking'])}}" class="text-primary"
                                            style='float: right;'>View File</a> @endif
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
                                    <input type="submit" name="Update" value="Update" class="btn btn-success" id="">
                                </div>
                            </div>
                        </div>
                </form>
            </div>
        </section>
    </div>
</div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>


<script>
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
   if(category=='st' || category=='sc')
   {
     $("#insertcaste").remove(); 
  var caste='<div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6 col-12" id="insertcaste"><div class="form-group"><label for="name" class="ellipse">Caste Certificate <span class="error">*</span>  </label><input type="file" required class="form-control" id="caste_certificate" name="caste_certificate"> </div></div>';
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
@endpush
<!-- @section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection -->