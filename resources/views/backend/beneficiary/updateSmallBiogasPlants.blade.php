@extends('layouts.masters.backend')
@section('content')
@section('title', 'Small Biogas Plant')
<div class="pagetitle">
    <h1>Update Small Biogas Plant</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver().'/')}}">Dashboard</a></li>
            <li class="breadcrumb-item active">Proposal for Small Biogas Plants (1 M^3 to 25 M^3)</li>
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
        <form id="consumerInterestForm" action="{{URL::to(Auth::getDefaultDriver().'/updateSmallBiogasPlants/'.$consumer->id)}}"
              method="POST">
            @csrf
            <h4 class="pb-3">Proposal for Small Biogas Plants (1 M^3 to 25 M^3)</h2>

                <div class="col-lg-12 form_main_stng">
                    <div class="row form_cmn_stng">
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <strong>{{Auth::user()->name}}</strong>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label for="name">Contact Number</label>
                                <strong>{{Auth::user()->contact_number}}</strong>
                            </div>
                        </div>
                        @if($logdata->email==1)                        
                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label for="name">Email
                                    <!-- <span class="error">*</span></label> -->

                                    <input type="text" class="form-control required" name="email"
                                           value="{{Auth::user()->email}}">
                                       <!-- <span class="text-danger">{{ $errors->first('email') }}</span> -->
                                    </div>
                                    </div>
                                    @else
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="name">Email: <strong>{{Auth::user()->email}}</strong></label>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12">
                                        @if($logdata->category==1)     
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
                                        @else 
                                        @if (($consumer['category'] ?? '') == 'gen')
                                        <p>Category:  <strong>General</strong></p>
                                        @elseif(($consumer['category'] ?? '') == 'sc')
                                        <p> Category:  <strong>SC</strong></p>
                                        @elseif(($consumer['category'] ?? '') == 'st')
                                        <p>Category: <strong>ST</strong></p>
                                        @else
                                        <p>Not defined</p>
                                        @endif
                                        @endif

                                    </div>

                                    <div class="col-xxl-12">
                                        <div class="form-group">
                                            <div class="col-md-12">
                                                <label for="name">Address Details
                                                    <span class="error">*</span></label>
                                            </div>
                                            <div class="col-md-12 inner_table_form mb-3 mt-2">
                                                <div class="row">
                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->state_id==1)
                                                        <label for="district_id">State <span class="error">*</span></label>
                                                        <select class="form-control" id="state_id" name="state_id"
                                                                onchange="getDistrictByState(this.value, '')" required>
                                                            <option value="">Select State</option>
                                                            @foreach($states as $state)<option value="{{$state->code}}"
                                                                                               @if(isset($consumer->
                                                                state_id) && $state->code==$consumer->state_id)selected
                                                                @endif>
                                                                {{$state->name}}
                                                            </option>
                                                            @endforeach
                                                        </select>                                           
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">State: {{$arr['state']}}
                                                        </div>
                                                        @endif
                                                    </div>

                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1 || $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                        <label for="district_id">{{ __('District') }} </label>
                                                        <select class="form-control" id="district_id" name="district_id"
                                                                onchange="getSubDistrictByDistrict(this.value, ''); getBlockByDistricts(this.value, '')" required>
                                                            <option value="">Select District</option>
                                                            @foreach($districts as $district)
                                                            <option value="{{$district->code}}" @if($district->code==$consumer->district_id) selected @endif>{{$district->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">District: {{$arr['district']}}
                                                        </div>
                                                        @endif

                                                    </div>
                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1 || $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                        <label for="sub_district_id">{{ __('Sub District') }} </label>
                                                        <select class="form-control" id="sub_district_id"
                                                                name="sub_district_id"
                                                                onchange="getVillageBySubDistrict(this.value, '')" required>
                                                            <option value="" selected disabled>Select Sub District</option>
                                                            @foreach($sub_districts as $district)
                                                            <option value="{{$district->code}}" @if($district->code==$consumer->sub_district_id) selected @endif>{{$district->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">Sub District: {{$arr['sub_district']}}
                                                        </div>
                                                        @endif
                                                    </div>
                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1 || $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                        <label for="sub_district_id">{{ __('Block') }} </label>
                                                        <select class="form-control" id="block_id" name="block"
                                                                required>
                                                            <option value="" selected disabled>Select Sub District</option>
                                                            @foreach($blocks as $block)
                                                            <option value="{{$block->code}}" @if($block->code==$consumer->block) selected @endif>{{$block->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">Block: {{$arr['block']}}
                                                        </div>
                                                        @endif
                                                    </div>

                                                </div>
                                                <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                    @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1  ||  $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                    <label for="panchayat_id">{{ __('Localbody Type') }}</label>

                                                    <select class="form-control" id="localbody_id" name="localbody_type"
                                                            onchange="getPanchayatByLocalbodies(this.value, '')" required> 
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
                                                    @else
                                                    <div class="form-group">
                                                        <label for="name">Localbody: @if($consumer->localbody_type=='1') RURAL @elseif($consumer->localbody_type=='2')  URBAN @endif
                                                    </div>
                                                    @endif
                                                </div>
                                                <div class="row">
                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1 || $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                        <label for="village">Village / Area <span class="error">*</span></label>

                                                        <select class="form-control" id="village_id" name="village" required>
                                                            <option value="" selected disabled>Select Village</option>
                                                            @foreach($villages as $village)
                                                            <option value="{{$village->code}}" @if($village->code==$consumer->village) selected @endif>{{$village->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">Localbody: {{$arr['village']}}
                                                        </div>
                                                        @endif
                                                    </div>

                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1 || $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                        <label for="panchayat_id">Panchayat / Municipal Corporation<span
                                                                class="error">*</span></label>

                                                        <select class="form-control" id="panchayat_id" name="panchayat"
                                                                onchange="getWardByPanchayat(this.value, '')" required>
                                                            <option value="">Select Panchayat</option>
                                                            @foreach($panchayats as $panchayat)
                                                            <option value="{{$panchayat->code}}" @if($panchayat->code==$consumer->panchayat) selected @endif>{{$panchayat->localbody_name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">Localbody: {{$arr['panchayat']}}
                                                        </div>
                                                        @endif
                                                    </div>

                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->district_id==1 || $logdata->sub_district_id==1 || $logdata->block==1 ||  $logdata->village==1 || $logdata->localbody_type==1 || $logdata->panchayat==1 || $logdata->ward==1)
                                                        <label for="ward_no">Ward No</label>

                                                        <select class="form-control" id="ward_id" name="ward_no">
                                                            <option value="">Select Ward</option>
                                                            @foreach($wards as $ward)
                                                            <option value="{{$ward->code}}" @if($ward->code==$consumer->ward) selected @endif>{{$ward->ward_name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">Ward: {{$arr['ward']}}
                                                        </div>
                                                        @endif

                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->post==1)
                                                        <label for="name">Post office / Pincode
                                                            <span class="error">*</span></label>
                                                        <input type="text" class="form-control" name="post"
                                                               placeholder="Post Office Number" value="{{$consumer['post'] ?? ''}}"  onKeyPress="if (this.value.length == 6)
                                                            return false;" pattern="^[0-9]{6}$" required title="Please enter only 6 digit pin number">
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">Postoffice: {{$consumer['post'] ?? ''}}
                                                        </div>
                                                        @endif                                 
                                                    </div>
                                                    <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                                        @if($logdata->house_no==1)
                                                        <label for="name">House No.and Name
                                                            <span class="error">*</span></label>
                                                        <input type="text" class="form-control" name="house_no"
                                                               placeholder=" House Number" value="{{$consumer['house_no'] ?? ''}}" required>  
                                                        @else
                                                        <div class="form-group">
                                                            <label for="name">House No.and Name : {{$consumer['house_no'] ?? ''}}
                                                        </div>
                                                        @endif                                         
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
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
                                            @if($logdata->toilet_linked==1)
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
                                            @else
                                            <div class="form-group">
                                                <label for="name"> @if($consumer->toilet_linked) Yes @else No @endif
                                            </div>
                                            @endif 
                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name" class="pb-2">Do you already have a biogas plant
                                                installed?
                                                <span class="error">*</span></label>
                                            <br>
                                            @if($logdata->existing_biogas_plant==1)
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
                                            @else
                                            <div class="form-group">
                                                <label for="name"> @if($consumer->existing_biogas_plant) Yes @else No @endif
                                            </div>
                                            @endif 
                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name" class="pb-2">Interested in taking loan from bank?
                                                <span class="text-danger">*</span></label>
                                            <br>
                                            @if($logdata->bank_loan==1)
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
                                            @else
                                            <div class="form-group">
                                                <label for="name"> @if($consumer->existing_biogas_plant) Yes @else No @endif
                                            </div>
                                            @endif 
                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name" class="pb-2">Has LPG connection?
                                                <span class="text-danger">*</span></label>
                                            <br>
                                            @if($logdata->bank_loan==1)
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
                                            @else
                                            <div class="form-group">
                                                <label for="name"> @if($consumer->existing_biogas_plant) Yes @else No @endif
                                            </div>
                                            @endif 
                                        </div>

                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="">Intrested in biogas for..<span class="error">*</span></label>
                                            @if($logdata->purpose_biogas==1)
                                            <select class="form-control" id="" name="purpose_biogas" required>

                                                <option value="">Select Option</option>
                                                <option value="1" @if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                                    1)selected @endif>Cooking</option>
                                                <option value="2" @if(($consumer->purpose_biogas ?? old('purpose_biogas')) ==
                                                    2)selected @endif>Lightening</option>
                                            </select>  
                                            @else
                                            <div class="form-group">
                                                <label for="name"> @if($consumer->existing_biogas_plant) Cooking @else Lightening @endif
                                            </div>
                                            @endif 
                                        </div>
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">
                                            <label for="name" class="pb-2">Do you require biogas slurry filter unit?
                                                <span class="error">*</span></label>
                                            @if($logdata->slurry_filter_unit==1)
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
                                            @else
                                            <div class="form-group">
                                                <label for="name"> @if($consumer->slurry_filter_unit) Yes @else No @endif
                                            </div>
                                            @endif 
                                        </div>
                                        @if($logdata->cattle_available==1)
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

                                                        <input type="text" class="form-control required"
                                                               name="number_of_cattles[BuffaloesBig]" placeholder="Buffaloes (Big)"
                                                               onkeypress="return isNumber(event)" min="0"
                                                               value="{{$consumer['number_of_cattles']['BuffaloesBig'] ?? '0'}}">
                                                           <!-- <span class="text-danger">{{ $errors->first('number_of_cattles') }}</span> -->

                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        @if (($editable ?? '') == 'disabled')
                                                        <p>Buffaloes (small) :
                                                            {{$consumer['number_of_cattle']['buffaloes']['small'] ?? ''}}</p>
                                                        @else
                                                        <input type="text" {{$editable ?? ''}} class="form-control required"
                                                               name="number_of_cattles[BuffaloesSmall]"
                                                               placeholder="Buffaloes (Small)" min="0" onkeypress="return isNumber(event)"
                                                               value="{{$consumer['number_of_cattles']['BuffaloesSmall'] ?? '0'}}">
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
                                                        <input type="text" {{$editable ?? ''}} class="form-control required"
                                                               name="number_of_cattles[CowsBig]" placeholder="Cows (Big)" min="0"
                                                               onkeypress="return isNumber(event)"
                                                               value="{{$consumer['number_of_cattles']['CowsBig'] ?? '0'}}">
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
                                                        <input type="text" {{$editable ?? ''}} class="form-control required"
                                                               name="number_of_cattles[CowsSmall]" placeholder="Cows (Small)"
                                                               onkeypress="return isNumber(event)" min="0"
                                                               value="{{$consumer['number_of_cattles']['CowsSmall'] ?? '0'}}">
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    @error('number_of_cattles.*')
                                                    <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </span>
                                        @else
                                        <div class="col-xxl-3 col-xl-4 col-lg-6 col-md-6 col-12 pb-3">

                                            <div class="form-group">
                                                <label for="name"> Number of cattle available @if($consumer->cattle_available) <Strong>Yes </Strong>@else<Strong>No </Strong> @endif
                                            </div>

                                        </div>
                                        @endif
                                        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-12">
                                            <label for="name">Comment</label>
                                            @if($logdata->comment==1)
                                            <textarea class="form-control" rows="3" id="comment"
                                                      name="comment">{{$consumer['comment'] ?? ''}}</textarea>
                                            @else
                                            <div class="form-group">
                                                {{$consumer['comment'] ?? ''}}
                                            </div>
                                            @endif 
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-12 text-center pt-3 pb-3">
                                <input type="submit" class="mt-1 btn btn-primary" value="Update" onclick="">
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
                    <script>
                                                                            $('input[name=cattle_available]').change(function () {
                                                                                var value = $('input[name=cattle_available]:checked').val();
                                                                                if (value == 0) {
                                                                                    $('#cattle_id').hide();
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
                        $(document).ready(function () {
                            getDistrictByState('{{ $consumer["state_id"] }}', '{{ $consumer["district_id"] }}');
                            getSubDistrictByDistrict('{{ $consumer["district_id"] }}', '{{ $consumer["sub_district_id"] }}');
                            getBlockByDistricts('{{ $consumer["district_id"] }}', '{{ $consumer["block"] }}');
                            // block table k  column ka name
                            getVillageBySubDistrict('{{ $consumer["sub_district_id"] }}', '{{ $consumer["village"] }}');
                            getPanchayatByLocalbodies('{{$consumer["localbody_type"] }}', '{{ $consumer["panchayat"] }}', '{{ $consumer["district_id"] }}', '{{ $consumer["sub_district_id"] }}');
                            getWardByPanchayat('{{ $consumer["panchayat"] }}', '{{$consumer["ward_no"] }}');
                        });
                        $(document).ready(function () {
                            $("#state_id").change(function () {
                                $("#localbody_id").val('').change();
                            });
                        });
                    </script>
                    @endif
                    @endpush