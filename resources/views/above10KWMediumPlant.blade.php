@extends('layouts.masters.home')
@section('content')
@section('title', 'Consumer Interest Form')
<div class="container-fluid" style="width: 90%">
    <div class="row">
        @if(session()->has('message'))
        <div class="alert alert-success">
            {{ session()->get('message') }}
        </div>
        @endif
        <div class="col-md-12">
            <div class="frontPagesBox">
                <div class="box box-primary">
                    <form id="consumerInterestForm" action="{{URL::to('mediumBiogasPlantsAbove10KW')}}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="box-header with-border text-right">
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="card-header border-0">
                                    <h3 class="card-title text-center">Proposal for Medium Biogas Plants ( Above 25 M^3
                                        to 25 M3) - Above 10 KW</h3>
                                </div><br>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Beneficiary name ') }}
                                            <span class="error">*</span></label>

                                        <input type="text" {{$editable ?? ''}} class="form-control required"
                                            name="beneficiary_name" value="{{$consumer['beneficiary_name'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('beneficiary_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Beneficiary Address') }}
                                            <span class="error">*</span></label>

                                        <textarea class="form-control" {{$editable ?? ''}} name="beneficiary_address"
                                            cols="30" rows="2" placeholder="Address Write here..."
                                            value="{{$consumer['beneficiary_address'] ?? ''}}">{{$consumer['beneficiary_address'] ?? ''}}</textarea>
                                        <span class="text-danger">{{ $errors->first('beneficiary_address') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('GPS of Plant site') }}
                                            <span class="error">*</span></label>

                                        <input type="text" {{$editable ?? ''}} class="form-control required" name="gps"
                                            value="{{$consumer['gps'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('gps') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Contact Number of Plant site') }}
                                            <span class="error">*</span></label>

                                        <input type="number" {{$editable ?? ''}} class="form-control required"
                                            name="contact_number" value="{{$consumer['contact_number'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="name">{{ __('Name of address of the State Agency/BDTC who propose to undertake the work') }}
                                            <span class="">*</span></label>

                                        <textarea class="form-control" {{$editable ?? ''}} name="state_agency_name"
                                            cols="25" rows="2" placeholder="Address Write here..."
                                            value="{{$consumer['state_agency_name'] ?? ''}}">{{$consumer['state_agency_name'] ?? ''}}</textarea>
                                        <span class="text-danger">{{ $errors->first('state_agency_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Select Category') }}
                                            <span class="error">*</span></label>

                                        <select class="form-control  required" id="" name="category">
                                            <option value="">Select Category</option>
                                            <option value="A" @if(($consumer->category ?? '') ==
                                                'A') selected
                                                @endif> General/SC/ST/Others</option>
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
                                <div class="col-md-12">
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="name">{{ __('Proposed use of generated power with detailed configuration') }}
                                            <span class="error">*</span></label>
                                        <input type="text" class="form-control required" name="generated_power"
                                            value="{{$consumer['generated_power'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('generated_power') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            for="name">{{ __('Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)') }}
                                            <span class="error">*</span></label>
                                        <input type="number" step='any' class="form-control required"
                                            name="required_biogas" value="{{$consumer['required_biogas'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('required_biogas') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('Proposed size of Biogas plant (m3)') }}
                                            <span class="error">*</span></label>
                                        <input type="text" class="form-control required" name="plant_size"
                                            value="{{$consumer['plant_size'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('plant_size') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label for="name">{{ __('Available population of cattle') }}
                                            <span class="error">*</span></label>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control required" name="cattles[adults]"
                                            placeholder=" Number of Adults"
                                            value="{{$consumer['cattles[adults]'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('cattles[adults]') }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control required" name="cattles[small]"
                                            placeholder="  Number of cattles smaller than 5 yrs"
                                            value="{{$consumer['cattles[small]'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('cattles[small]') }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control required" name="cattles[dug_in_kg]"
                                            placeholder=" Total number of dung in kg"
                                            value="{{$consumer['cattles[dug_in_kg]'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('cattles[dug_in_kg]') }}</span>
                                    </div>
                                    <!-- <span class="text-danger">{{ $errors->first('cattles') }}</span> -->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">

                                        <label
                                            for="name">{{ __('Any other source of waste like goats, pigs, poultry dairy effluent , food & kitchen , Agro/ Food processing   waste etc.') }}
                                            <span class="error">*</span></label>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control required" name="other_sources[animals]"
                                            placeholder=" Number of animals/birds"
                                            value="{{$consumer['other_sources[animals]'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('other_sources[animals]') }}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control required" name="other_sources[dropping]"
                                            placeholder=" Total number of dropping in kg"
                                            value="{{$consumer['other_sources[dropping]'] ?? ''}}">
                                        <span class="text-danger">{{ $errors->first('other_sources[dropping]') }}</span>
                                    </div>

                                </div>
                                <div class="col-md-12">

                                    <label for="">Agricultural waste (in kg)</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="number" class="form-control required" name="agricultural_waste"
                                        placeholder="waste" value="{{$consumer['agricultural_waste'] ?? ''}}">
                                    <span class="text-danger">{{ $errors->first('agricultural_waste') }}</span>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Other degradable biomass (in kg)</label>
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" type="file" id="formFile" name="raw_material_file"
                                        value="{{$consumer['raw_material_file'] ?? ''}}">
                                    <span class="text-danger">{{ $errors->first('raw_material_file') }}</span>
                                    <!-- <input type="file" name="" id="" class="form-control"> -->
                                </div>
                                <div class="col-md-6">
                                    <label for="">Please upload file consisting of details of each raw material.

                                        <span class="text-primary">Only PDF format is accepted.</span></label>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Number of latrine attached</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="number" class="form-control required" name="latrine_attached_no"
                                        placeholder=" Total number of dropping in kg"
                                        value="{{$consumer['latrine_attached_no'] ?? ''}}">
                                    <span class="text-danger">{{ $errors->first('latrine_attached_no') }}</span>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Number of users</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="number" class="form-control required" name="users_no"
                                        placeholder=" Total number of users" value="{{$consumer['users_no'] ?? ''}}">
                                    <span class="text-danger">{{ $errors->first('users_no') }}</span>
                                </div>

                                <div class="col-md-12">
                                    <label for="">Availability of land for proposed biogas plant and housing
                                        generator</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="number" class="form-control required" name="land_for_plant"
                                        placeholder=" Total number of dropping in kg"
                                        value="{{$consumer['land_for_plant'] ?? ''}}">
                                    <span class="text-danger">{{ $errors->first('land_for_plant') }}</span>
                                </div>

                                <div class="col-md-12">
                                    <label for="">Upload Procurement and commissioning details</label>
                                </div>
                                <div class="col-md-6">
                                    <input class="form-control" type="file" id="formFile"
                                        name="commissioning_procurement_detail"
                                        value="{{$consumer['commissioning_procurement_detail'] ?? ''}}">
                                    <span
                                        class="text-danger">{{ $errors->first('commissioning_procurement_detail') }}</span>
                                    <!-- <input type="file" name="" id="" class="form-control"> -->
                                </div>
                                <div class="col-md-6">
                                    <label for="">Name of proposed power generating system, Mechanism for manufacturers
                                        and operation & Maintenance of the system suppliers to be given.
                                        <span class="text-primary">Only PDF format is accepted.</span></label>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Estimated quantum of power to be generated through biogas plant,
                                        keeping in view the minimum 10 hours daily operation of the proposed power plant
                                        entirely based on Biogas generation</label>
                                </div>
                                <div class="col-md-6">
                                    <input type="number" step='any' class="form-control required" name="quantum_power"
                                        placeholder=" Total number of dropping in kg"
                                        value="{{$consumer['quantum_power'] ?? ''}}">
                                    <span class="text-danger">{{ $errors->first('quantum_power') }}</span>
                                </div>
                                <div class="col-md-12">
                                    <label for="">Proposed electrical load distribution with biogas power plant
                                        <div class="col-md-6">
                                            <input class="form-control" type="file" id="formFile" name="power_documents"
                                                value="{{$consumer['power_documents'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('power_documents') }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Upload domestic, village industry, irrigation/agriculture,
                                                entire
                                                power to be used for self/ balanced surplus power/ biogas to be sold
                                                locally.
                                                <span class="text-primary">Only PDF format is accepted.</span></label>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Types of engine proposed for power generation </label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control required" name="engine_type"
                                                placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['engine_type'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('engine_type') }}</span>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Capacity of engine/dual fuel (used with bio fuel only)/Biogas
                                                micro
                                                turbines etc. (in kVA)</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" step='any' class="form-control required"
                                                name="engine_capacity" placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['engine_capacity'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('engine_capacity') }}</span>
                                        </div>

                                        <div class="col-md-12">
                                            <label for=""><span class="error">cost of biogas engine or dual fuel engine
                                                </span></label>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="form-control" type="file" id="formFile"
                                                name="biogas_engine_file"
                                                value="{{$consumer['biogas_engine_file'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('biogas_engine_file') }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Upload cost of 100% biogas engine or dual fuel engine, coupled
                                                with
                                                Genset, associated Central panel and power room etc and cost of internal
                                                transmission system used for electrification
                                                <span class="text-primary">Only PDF format is accepted.</span></label>
                                        </div>

                                        <div class="col-md-12">
                                            <label for="">Cost of proposed biogas plant (in Rs):</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" step='any' class="form-control required"
                                                name="plant_cost" placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['plant_cost'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('plant_cost') }}</span>

                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Manure Management and Handling system including safe and neat
                                                disposal
                                                for sale of Bio-manure</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control required" name="manure_management"
                                                placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['manure_management'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('manure_management') }}</span>

                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Approximate cost of electricity may be generated through
                                                Biogas (kWh/
                                                day)</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control required" name="electricity_cost"
                                                placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['electricity_cost'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('electricity_cost') }}</span>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Upload funding of projects</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="form-control" type="file" id="formFile" name="project_funding"
                                                value="{{$consumer['project_funding'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('project_funding') }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Upload details of own funds, bank loan, central finance
                                                assistance and
                                                total cost.
                                                <span class="text-primary">Only PDF format is accepted.</span></label>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Source of funds for meeting operation and maintenance cost of
                                                system</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" class="form-control required" name="maintenance_funds"
                                                placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['maintenance_funds'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('maintenance_funds') }}</span>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Undertaking from State Nodal
                                                Deptt/Agencies/BDTC</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input class="form-control" type="file" id="formFile"
                                                name="undertaking_nodal_ajency"
                                                value="{{$consumer['undertaking_nodal_ajency'] ?? ''}}">
                                            <span
                                                class="text-danger">{{ $errors->first('undertaking_nodal_ajency') }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">An undertaking to this effect from agency for procurement
                                                installation, operation and maintenance of the system on regular basis.
                                                <span class="text-primary">Only PDF format is accepted.</span></label>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Mechanism to transfer the power plant to user / panchayat/
                                                Society/
                                                Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable
                                                for the
                                                project proposal</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control required"
                                                name="mechanism_to_transfer"
                                                placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['mechanism_to_transfer'] ?? ''}}">
                                            <span
                                                class="text-danger">{{ $errors->first('mechanism_to_transfer') }}</span>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Any other information regarding the project</label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control required" name="project_information"
                                                placeholder=" Total number of dropping in kg"
                                                value="{{$consumer['project_information'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('project_information') }}</span>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="col-md-4">
                                                <label for="">Upload Undertaking on Non- Judical Stamp/e
                                                    -Stamp paper</label>
                                            </div>
                                            <div class="col-md-8">
                                                <input class="form-control" type="file" id="formFile" name="undertaking"
                                                    value="{{$consumer['undertaking'] ?? ''}}">
                                                <span class="text-danger">{{ $errors->first('undertaking') }}</span>

                                                <a href="" style='float: right;
                                           margin-top: -8px;'>Download Sample File</a>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <input type="checkbox" id="" name="authorize" value="1"
                                                @if(($consumer->authorize ??
                                            '') == 1) selected
                                            @endif>
                                            <label for="vehicle1"> I authorize that entered information in proposal are
                                                correct and verified</label> <br>
                                            <span class="text-danger">{{ $errors->first('authorize') }}</span>
                                        </div>
                                        <div class="card-title text-center">
                                            <div class="col-md-12">
                                                <input type="submit" name="submit" value="save" class="btn btn-success"
                                                    id="">
                                                <a href="" class="btn btn-danger">View</a>
                                            </div>
                                        </div>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('modals.consumerInstallerAssociation')
@endsection
<!-- @section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection -->