@extends('layouts.masters.backend')
@section('content')
@section('title', 'Create Manage Target')
@php $editable = empty($editable) ? '' : $editable;
$snas=[];
if(old('state_pia'))
{
   $state_pia=old('state_pia');
   $state_id=old('state_id');
    $snas = DB::table('sia_state_mapping')->select('state_implementing_agency_users.id','state_implementing_agency_users.name')->join('state_implementing_agency_users','state_implementing_agency_users.id','sia_state_mapping.sia_id')->where('sia_state_mapping.state_id', '=', $state_id)->get()->toArray();    
}
 @endphp 

<div class="row">
    
<div class="pagetitle">
                    <h1>Dashboard</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="http://localhost/biogas_live/beneficiary">Home</a></li>
                            <li class="breadcrumb-item active">Create Manage Target</li>
                        </ol>
                    </nav>
                </div>
    <div class="section dashboard">
        @include('layouts.partials.backend._flash')
        <div class="row ">
            <form action="{{URL::to('/'.Auth::getDefaultDriver().'/save-manage-target')}}" id="submit-form" name="submit-form" method="POST" enctype="multipart/form-data">
                @csrf
               <div class="col-xxl-12 padding_left_right15">
                <div class="row form_cmn_stng">
                <div class="col-xxl-12">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="program_id">{{ __('State') }} <span class="error">*</span></label>
                                <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id" onchange="changeState(this.value)">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{$state->code}}"  {{ ($state->code) == (old('state_id')) ? 'selected' : '' }}>{{$state->name}}</option>
                                    @endforeach
                                </select>
                                @error('state_id')
                              <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="name">{{ __('State PIA') }} <span class="error">*</span></label>
                                <select class="form-control @error('state_pia') is-invalid @enderror" name="state_pia" id="state_pia">
                                    <option value="">Select</option>
                                     @foreach ($snas as $sna)
                                        <option value="{{$sna->id}}"  {{ ($sna->id) == (old('state_pia')) ? 'selected' : '' }}>{{$sna->name}}</option>
                                    @endforeach
                                    
                                </select>
                               
                                @error('state_pia')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="name">{{ __('Year') }} <span class="error">*</span></label>
                                <select class="form-control @error('year') is-invalid @enderror" name="year" id="year">
                                    <option value="">Select</option>
                                     @foreach ($years as $year)
                                        <option value="{{$year->id}}"  {{ ($year->id) == (old('year')) ? 'selected' : '' }}>{{$year->financial_year}}</option>
                                    @endforeach
                                    
                                </select>
                               
                                @error('year')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                            </div>
                        </div>
                    </div>
                    <div class=" col-xxl-12 inner_table_form mb-3">
                    <div class="row ">
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal">{{ __('General') }} <span class="error">*</span></label>
                                 <input type="number" class="form-control  @error('general') is-invalid @enderror add_total" min='0'  name="general" id="general"  value="{{old('general')}}" maxlength="10" autocomplete="off">
                                  @error('general')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal">{{ __('SC') }} <span class="error">*</span></label>
                                 <input type="number" class="form-control @error('sc') is-invalid @enderror add_total" name="sc" id="sc" min='0' value="{{old('sc')}}" maxlength="10" autocomplete="off">
                                  @error('sc')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal">{{ __('ST') }} <span class="error">*</span></label>
                                 <input type="number" class="form-control @error('st') is-invalid @enderror add_total" name="st" id="st" min='0'  value="{{old('st')}}" maxlength="10" autocomplete="off">
                                  @error('st')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group pt-4" style=" font-weight:600; color:green">
                                <label  for="nodal">{{ __('Total') }} <span class="error"></span></label>
                                 <span id="total">0</span>
                            </div>
                        </div>
                        </div>
</div>
                        <div class="row">
                       <div class="col-md-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label for="nodal">{{ __('Target for sanitary Toilet`s linked BGP') }} <span class="error">*</span></label>
                                 <input type="number" class="form-control @error('bgp_sanitary_toilet') is-invalid @enderror" name="bgp_sanitary_toilet" id="bgp_sanitary_toilet" min='0'  value="{{old('bgp_sanitary_toilet')??0}}" maxlength="10" autocomplete="off">
                                  @error('bgp_sanitary_toilet')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="box-footer pt-3">
                    <input type="submit" class="btn btn-info pull-right" value="Submit">
                    </div>
                </div>
                </div>
</div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('backend-js')
<script>
$(document).ready(function(){
    var total=0;
    $(".add_total").keyup(function(){
       var general = $('#general').val()!=''?$('#general').val():0;
    var st = $('#sc').val()!=''?$('#sc').val():0;
    var sc = $('#st').val()!=''?$('#st').val():0;
         total = parseInt(general)+parseInt(st)+parseInt(sc);
        
       $('#total').text(total);
    });
});
function changeState(state_id){ 
 $.ajaxSetup({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
      $.ajax({
         url: '{{URL::to("/".Auth::getDefaultDriver()."/getSNA")}}',
        type: "post",
        data: {state_id:state_id},
        datatpe:'json',
        success: function( response ) {
             var html_code = '';
              html_code += '<option value="">Select SIA</option>';
                $.each(response.data, function(key, value){
                 html_code += '<option value="'+value.id+'">'+value.name+'</option>';
                 });
            $('#state_pia').html(html_code);      
              }
       });  
  }
</script>

@endpush
