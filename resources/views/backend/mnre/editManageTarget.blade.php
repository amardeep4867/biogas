@extends('layouts.masters.backend')
@section('content')
@section('title', 'Manage Target')
@php $editable = empty($editable) ? '' : $editable; @endphp
<div class="">
    <div class="col-md-12 main_table_form">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <form action="{{ url('mnre/update-manage-target/'.$target->id) }}" id="submit-form" name="submit-form" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="program_id">{{ __('State') }} <span class="error">*</span></label>
                                <select class="form-control @error('state_id') is-invalid @enderror" id="state_id" name="state_id" disabled onchange="changeState(this.value)">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{$state->code}}"  {{ ($state->code) == ($target->state_id) ? 'selected' : '' }}>{{$state->name}}</option>
                                    @endforeach
                                </select>
                                @error('state_id')
                              <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                            </span>
                          @enderror
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('State PIA') }} <span class="error">*</span></label>
                                <input type="text"  class="form-control @error('state_pia') is-invalid @enderror" name="state_pia" id="state_pia" value="{{$sna_name}}">
                                @error('state_pia')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                            </div>
                        </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="name">{{ __('Year') }} <span class="error">*</span></label>
                                <input type="text" disabled  class="form-control @error('year') is-invalid @enderror" name="year" id="year" value="{{$years}}">
                                @error('year')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
                            </div>
                        </div>
                        </div>
                        <div class="row">
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal">{{ __('General') }} <span class="error">*</span></label>
                                 <input type="text" class="form-control  @error('general') is-invalid @enderror add_total"  name="general" id="general"  value="@if(old('general'))  {{old('general')}} @else {{$target->general}} @endif" >
                                  @error('general')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal">{{ __('SC') }} <span class="error">*</span></label>
                                 <input type="text" class="form-control @error('sc') is-invalid @enderror add_total" name="sc" id="sc"  value="@if(old('sc'))  {{old('sc')}} @else {{$target->sc}} @endif">
                                  @error('sc')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal">{{ __('ST') }} <span class="error">*</span></label>
                                 <input type="text" class="form-control @error('st') is-invalid @enderror add_total" name="st" id="st"  value="@if(old('st'))  {{old('st')}} @else {{$target->st}} @endif">
                                  @error('st')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                        <div class="col-md-3 pt-4 pb-3">
                            <div class="form-group" style="color:green; font-weight:600">
                                <label for="nodal">{{ __('Total') }} <span class="error">*</span></label>
                                 <span id="total">{{$target->total}}</span>
                            </div>
                        </div>
                       <div class="col-md-3 pb-3">
                            <div class="form-group">
                                <label for="nodal">{{ __('Target for sanitary Toilet`s linked BGP') }} <span class="error">*</span></label>
                                 <input type="text" class="form-control @error('bgp_sanitary_toilet') is-invalid @enderror" name="bgp_sanitary_toilet" id="bgp_sanitary_toilet"  value="{{old('bgp_sanitary_toilet')??$target->bgp_sanitary_toilet}}">
                                  @error('bgp_sanitary_toilet')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                 @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <input type="submit" class="btn btn-primary  pull-right" value="Submit">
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
        datatpe:'html',
        success: function( response ) {
            if(response)
            {
             var html_code = '';
              html_code += '<option value="">Select SIA</option>';
                $.each(response.data, function(key, value){
                 html_code += '<option value="'+value.id+'">'+value.name+'</option>';
                 });
            $('#state_pia').html(html_code);      
       }
        }
       });  
  }
</script>

@endpush
