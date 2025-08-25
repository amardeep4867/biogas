@extends('layouts.masters.backend')
@section('content')
@section('title', 'Small Biogas Plant')
<div class="pagetitle">
    <h1>Small Biogas Plant</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver().'/')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25 M<sup>3</sup>)</li>
        </ol>
    </nav>
</div>
@if(session()->has('message'))
<div class="alert alert-success">
    {{ session()->get('message') }}
</div>
@endif
<section class="section dashboard">
    <div class="row">
        <form id="consumerInterestForm" action="{{URL::to(Auth::getDefaultDriver().'/smallBiogasPlants')}}"
            method="POST">
            @csrf
            <h4 class="pb-3">Proposal for Small Biogas Plants (1 M<sup>3</sup> to 25 M<sup>3</sup>)</h2>

                <div class="col-lg-12 form_main_stng">
                    <div class="row form_cmn_stng">
                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="name">Name
                                    <span class="error">*</span></label>

                                <input type="text" class="form-control required" name="name"
                                    value="{{Auth::user()->name}}" readonly>
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="name">Contact Number
                                    <span class="error">*</span></label>
                                <input type="number" class="form-control required" name="phone"
                                    value="{{Auth::user()->contact_number}}" readonly>
                                <!-- <textarea class="form-control" name="contact_number" cols="30" rows="1"
                                    placeholder="Address Write here..." value="{{Auth::user()->contact_number}}"
                                    readonly></textarea> -->
                                <span class="text-danger">{{ $errors->first('phone') }}</span>
                            </div>
                        </div>
                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="name">Email
                                    <!-- <span class="error">*</span> --></label>
                                    <input type="text" class="form-control" name="email" id="email"
                                        value="{{Auth::user()->email}}" autocomplete="off">
                                    <!-- <span class="text-danger">{{ $errors->first('email') }}</span> -->
                            </div>
                        </div>
                        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="form-group">
                                <label for="category">Category<span class="error">*</span></label>
                                @if (($editable ?? '') == 'disabled')
                                @if (($consumer['category'] ?? '') == 'gen')
                                <p>General</p>
                                @elseif(($consumer['category'] ?? '') == 'sc')
                                <p>SC</p>
                                @elseif(($consumer['category'] ?? '') == 'st')
                                <p>ST</p>
                                @else
                                <p>Not defined</p>
                                @endif                     
                                @else
                                <select class="form-control" name="category" {{$editable ?? ''}} required>
                                    <option value="">Select Category</option>
                                    @foreach(Config::get('constants.categories') as $category)
                                    <option value="{{$category['code']}}" @if(($consumer['category'] ?? ''
                                        )==$category['code']) selected @endif>{{$category['name']}}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger">{{ $errors->first('category') }}</span>
                                @endif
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
                                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                                            <label for="district_id">{{ __('District') }} <span
                                                    class="error">*</span></label>
                                            @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['district'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="district_id" name="district_id"
                                                onchange="getSubDistrictByDistrict(this.value,'');getBlockByDistricts(this.value,''); getMunicipalityByDistrict(this.value,'')" required>
                                                <option value="">Select District</option>
                                            </select>
                                            <span class="text-danger">{{ $errors->first('district_id') }}</span>
                                            @endif
                                        </div>
                                        <div class="col-xxl-4 col-xl-4 col-lg-12 col-md-12 col-12">
                                            <label for="sub_district_id">{{ __('Sub District/Tehsil/Taluka') }} <span
                                                    class="error">*</span></label>
                                            @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['sub_district'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="sub_district_id"
                                                name="sub_district_id"
                                                 required>
                                                <option value="" selected disabled>Select Sub-District</option>

                                            </select>
                                            <span class="text-danger">{{ $errors->first('sub_district_id') }}</span>
                                            @endif
                                        </div>
                                        
                                    </div>
                                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12 pb-3">
                                        <label for="panchayat_id">{{ __('Localbody Type') }} <span
                                                class="error">*</span></label>
                                        @if (($editable ?? '') == 'disabled')
                                        <p>{{$consumer['panchayat'] ?? ''}}</p>
                                        @else
                                        <select class="form-control" id="localbody_id" name="localbody_type" onchange="toggleFields()"
                                             required> 
                                            <option value="">Select </option>
                                            <option value="1" @if (($consumer->localbody_type ?? '') ==
                                                '1')Selected
                                                @endif>RURAL
                                            </option>
                                            <option value="2" @if (($consumer->localbody_type ?? '') ==
                                                '2')Selected
                                                @endif>URBAN
                                            </option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('localbody_type') }}</span>
                                        @endif
                                    </div>
                                    <!-- Common Row for Block, Village, or Municipality and Ward -->
                                    <div class="row" id="rural-fields" style="display: {{ ($consumer['localbody_type'] ?? '') == 1  ? 'flex' : 'none'}};">
                                        <!-- Block -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="block_id">{{ __('Block') }}</label>
                                            @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['block'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="block_id" name="block" onchange="getPanchayatByLocalbodies(this.value,'')" value="{{$consumer['block'] ?? ''}}">
                                                <option value="" selected disabled>Select Block</option>
                                            </select>
                                            @endif
                                        </div>
                                        <!-- Panchayat -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="panchayat">Panchayat <span class="error">*</span></label>
                                            @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['panchayat'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="panchayat_id" name="panchayat" onchange="getVillageByPanchayat(this.value,'')" value="{{$consumer['panchayat'] ?? ''}}" required>
                                                <option value="" selected disabled>Select Panchayat</option>
                                            </select>
                                            @endif
                                        </div>
                                        <!-- Village -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="village">Village / Area <span class="error">*</span></label>
                                            @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['village'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="village_id" name="village" value="{{$consumer['village'] ?? ''}}" required>
                                                <option value="" selected disabled>Select Village</option>
                                            </select>
                                            @endif
                                        </div>
                                        <!-- Post Office -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">Post office / Pincode <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="post_rural" placeholder="Post office / Pincode" 
                                                value="{{$consumer['post'] ?? ''}}" 
                                                onKeyPress="if(this.value.length==6) return false;" 
                                                pattern="^[0-9]{6}$" 
                                                required title="Please enter only 6 digit pin number">
                                            <span class="text-danger">{{ $errors->first('post') }}</span>
                                        </div>
                                        <!-- House No -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">House No. and Name</label>
                                            <input type="text" class="form-control" name="house_no_rural" placeholder="House Number" 
                                                value="{{$consumer['house_no'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('house_no') }}</span>
                                        </div>
                                    </div>

                                    <div class="row" id="urban-fields" style="display: {{ ($consumer['localbody_type'] ?? '') == 2  ? 'flex' : 'none'}};">
                                        <!-- Municipal Corporation -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="municipality_id">Municipal Corporation/Municipal Board/NAC</label>
                                            @if (($editable ?? '') == 'disabled')
                                            <p>{{$consumer['municipal'] ?? ''}}</p>
                                            @else
                                            <select class="form-control" id="municipality_id" name="municipality" onchange="getWardByPanchayat(this.value,'')" value="{{$consumer['panchayat'] ?? ''}}">
                                                <option value="" selected disabled>Select Municipality</option>
                                            </select>
                                            @endif
                                        </div>
                                        <!-- Ward -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="ward_no">Ward No</label>
                                            <select class="form-control" id="ward_id" name="ward_no" value="{{$consumer['ward_no'] ?? ''}}">
                                                <option value="">Select Ward</option>
                                            </select>
                                        </div>
                                        <!-- Post Office -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">Post office / Pincode <span class="error">*</span></label>
                                            <input type="text" class="form-control" name="post" placeholder="Post office / Pincode" 
                                                value="{{$consumer['post'] ?? ''}}" 
                                                onKeyPress="if(this.value.length==6) return false;" 
                                                pattern="^[0-9]{6}$" 
                                                required title="Please enter only 6 digit pin number">
                                            <span class="text-danger">{{ $errors->first('post') }}</span>
                                        </div>
                                        <!-- House No -->
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name">House No. and Name</label>
                                            <input type="text" class="form-control" name="house_no" placeholder="House Number" 
                                                value="{{$consumer['house_no'] ?? ''}}">
                                            <span class="text-danger">{{ $errors->first('house_no') }}</span>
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
                                                @if(($consumer->toilet_linked ?? '') == 1)
                                            checked @endif> Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="toilet_linked" value="0"
                                                @if(($consumer->toilet_linked ?? '') == 0)
                                            checked @endif> No
                                        </label>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('biogas_generation') }}</span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Do you already have a biogas plant
                                        installed?
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="existing_biogas_plant"
                                                value="1" @if(($consumer->existing_biogas_plant ?? '') ==
                                            1)checked @endif >
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="existing_biogas_plant"
                                                value="0" @if(($consumer->existing_biogas_plant ?? '') == 0) checked
                                            @endif> No
                                        </label>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('biogas_generation') }}</span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Interested in taking loan from bank?
                                        <span class="text-danger">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="bank_loan" value="Yes"
                                                @if(($consumer->bank_loan ?? '') ==
                                            1)checked @endif>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="bank_loan" value="No"
                                                @if(($consumer->bank_loan ?? '') ==
                                            0)checked @endif> No
                                        </label>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('bank_loan') }}</span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Has LPG connection?
                                        <span class="text-danger">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="lpg_connection"
                                                value="Yes" @if(($consumer->lpg_connection ?? '') ==
                                            1)checked @endif>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="lpg_connection"
                                                value="No" @if(($consumer->lpg_connection ?? '') ==
                                            0)checked @endif> No
                                        </label>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('lpg_connection') }}</span>
                                </div>

                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="">Intrested in biogas for..<span class="error">*</span></label>
                                    <select class="form-control" id="" name="purpose_biogas" required>

                                        <option value="">Select Option</option>
                                        <option value="1" @if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                            1)selected @endif>Cooking</option>
                                        <option value="2" @if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                            2)selected @endif>Lightening</option>
                                            <option value="3" @if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                            3)selected @endif>Both Cooking & Lightening</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('purpose_biogas') }}</span>

                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Do you require biogas slurry filter unit?
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="slurry_filter_unit"
                                                value="1" @if(($consumer->slurry_filter_unit ?? '') ==
                                            1)checked @endif>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="slurry_filter_unit"
                                                value="0" @if(($consumer->slurry_filter_unit ?? '') ==
                                            0)checked @endif> No
                                        </label>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('slurry_filter_unit') }}</span>
                                </div>
                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                    <label for="name" class="pb-2">Number of cattle available
                                        <span class="error">*</span></label>
                                    <br>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="cattle_available"
                                                value="1" @if(($consumer->cattle_available ?? '') ==
                                            1)checked @endif>
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="cattle_available"
                                                value="0" @if(($consumer->cattle_available ?? '') ==
                                            0)checked @endif> No
                                        </label>
                                    </div>

                                </div>
                                <span id="cattle_id" style="display:@if(($consumer->cattle_available ?? '') ==
                                    0)none @endif">
                                    <div class="col-md-12 row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="">No. of  Big Buffalos <span class="error"></span></label>
                                                <input type="text" class="form-control  cattle_availability"
                                                    name="number_of_cattles[BuffaloesBig]" placeholder="Buffaloes (Big)"
                                                    onkeypress="return isNumber(event)" min="0"
                                                    value="{{$consumer['number_of_cattles']['BuffaloesBig'] ?? '0'}}" maxlength="2">
                                                <!-- <span class="text-danger">{{ $errors->first('number_of_cattles') }}</span> -->

                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                @if (($editable ?? '') == 'disabled')
                                                <p>Buffaloes (small) :
                                                    {{$consumer['number_of_cattle']['buffaloes']['small'] ?? ''}}</p>
                                                @else
                                                <label for="">No. of Small Buffalos<span class="error"></span></label>
                                                <input type="text" {{$editable ?? ''}} class="form-control  cattle_availability"
                                                    name="number_of_cattles[BuffaloesSmall]"
                                                    placeholder="Buffaloes (Small)" min="0" onkeypress="return isNumber(event)"
                                                    value="{{$consumer['number_of_cattles']['BuffaloesSmall'] ?? '0'}}" maxlength="2">
                                                <!-- <span
                                                class="text-danger">{{ $errors->first('cattles[buffaloes][small]') }}</span> -->
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                @if (($editable ?? '') == 'disabled')
                                                <p>Cows (big) : {{$consumer['number_of_cattle']['cows']['big'] ?? ''}}
                                                </p>
                                                @else
                                                <label for="">No. of Big Cows <span class="error"></span></label>
                                                <input type="text" {{$editable ?? ''}} class="form-control cattle_availability"
                                                    name="number_of_cattles[CowsBig]" placeholder="Cows (Big)" min="0"
                                                    onkeypress="return isNumber(event)"
                                                    value="{{$consumer['number_of_cattles']['CowsBig'] ?? '0'}}" maxlength="2">
                                                <!-- <span class="text-danger">{{ $errors->first('cattles[cows][big]') }}</span> -->
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                @if (($editable ?? '') == 'disabled')
                                                <p>Cows (small) :
                                                    {{$consumer['number_of_cattle']['cows']['small'] ?? ''}}
                                                </p>
                                                @else
                                                <label for="">No. of Small Cows<span class="error"></span></label>
                                                <input type="text" {{$editable ?? ''}} class="form-control cattle_availability"
                                                    name="number_of_cattles[CowsSmall]" placeholder="Cows (Small)"
                                                    onkeypress="return isNumber(event)" min="0"
                                                    value="{{$consumer['number_of_cattles']['CowsSmall'] ?? '0'}}" maxlength="2">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-12 pt-3" >
                                            @error('number_of_cattles.*')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </span>

                                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12">
                                    <label for="name">Other Comment</label>
                                    <textarea class="form-control" rows="3" id="comment"
                                        name="comment" placeholder="Include other animals (e.g., 3 goats, 4 sheeps), alternate phone, or nearby landmark, etc" maxlength="350" autocomplete="off">{{$consumer['comment'] ?? ''}}</textarea>
                                    <span class="text-danger">{{ $errors->first('comment') }}</span>
                                </div>

                            </div>
                        </div>

                    </div>
                        </div>
                    </div>
                    <div class="col-xxl-12 mt-3">
                        <input type="checkbox" id="" name="authorized" value="1" @if(($consumer->authorized
                        ?? '') ==1)checked @endif required>
                        <label for="vehicle1"> I authorize that entered information in proposal are
                            correct and verified</label> <br>
                        <span class="text-danger">{{ $errors->first('authorized') }}</span>
                    </div>


                    <div class="col-xxl-12 text-center pt-3 pb-3">
                        <a href="{{URL::to(Auth::getDefaultDriver().'/smallBiogasPlants')}}" {{$editable ?? ''}}
                            class="mt-1 btn btn-secondary @isset($editable) hidden @endisset"> Cancel</a>

                        <input type="submit" {{$editable ?? ''}}
                            class="mt-1 btn btn-success @isset($editable) hidden @endisset" value="Save" onclick="">
                        @if(($consumer['final_submission'] ?? '') == '0')
                        <input type="submit" {{$editable ?? ''}}
                            class="mt-1 btn btn-success @if($consumer['final_submission']=='0') @else hidden  @endif"
                            value="Final Submission" name="final_submission"
                            onclick="if (confirm('Are You Sure ? Once You Submit Your Application, You Cant Update it Later')) {}else{return false;}">

                        <input type="hidden" name="editId" value="{{$consumer->id ?? ''}}">
                        @endif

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
@endsection
@push('backend-js')
<script src="{{asset('public/js/custom.js')}}"></script>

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
            window.location = '{{URL::to("/".Auth::getDefaultDriver()."/consumer-list")}}'
        }
    })
}
</script>

@if(($consumer['final_submission'] ?? '') == '0')
<script>
$(document).ready(function() {
   getDistrictByState('{{ $consumer["state_id"] }}', '{{ $consumer["district_id"] }}');
    getSubDistrictByDistrict('{{ $consumer["district_id"] }}', '{{ $consumer["sub_district_id"] }}');
    getBlockByDistricts('{{ $consumer["district_id"] }}', '{{ $consumer["block"] }}');
    // block table k  column ka name
    getVillageByPanchayat('{{ $consumer["panchayat"] }}', '{{ $consumer["village"] }}');
    getPanchayatByLocalbodies('{{$consumer["block"] }}', '{{$consumer["panchayat"]}}');
    getMunicipalityByDistrict('{{$consumer["district_id"] }}', '{{$consumer["panchayat"] }}');
    getWardByPanchayat('{{ $consumer["panchayat"] }}', '{{$consumer["ward_no"] }}');    
});

</script>
@endif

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

@endpush