@extends('layouts.masters.backend')
@section('content')
@section('title', 'Edit Profile')
<style>
    .error{color:red}
</style>
<div class="row">
    <div class="col-md-4"></div>
    <div class="col-md-4 main_table_form mt-5">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                <form id="editProfileForm" action="{{URL::to('/beneficiary/edit-profile')}}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{ __('Name') }} <span class="error">*</span></label>
                                <input type="text" class="form-control" name="name" id="name" value="{{$user->name}}">
                                @error('user_code')
                                    <span class="invalid-feedback" role="alert" required>
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="user_code">{{__('Mobile Number')}}</label>
                                <input type="text" class="form-control" value="{{$user->contact_number}}"  disabled>
                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="email">{{ __('Email') }} <span class="error">*</span></label>
                                <input type="email" class="form-control" name="email" value="{{$user->email}}">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12 pt-3">
                            <div class="form-group">
                                <label for="email">{{ __('State') }} <span class="error">*</span></label>
                                 <select class="form-control" onchange="getDistrictByState(this.value,'')"
                                    id="state_id" name="state_id" value="{{old('state_id')}}" required>
                                    <option value="">Select State *</option>
                                    @foreach($stateData as $state)<option value="{{$state->code}}" @if($state->code==$user->state_id) selected @endif>
                                        {{$state->name }}
                                    </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-12 pt-3">
                        <label for="name">{{ __('Dsitict') }} <span class="error">*</span></label>
                        <select class="form-control" onchange="getSubDistrictByDistrict(this.value,'')"
                                    id="district_id" name="district_id"  value="{{old('district_id')}}" required>
                                    <option value="">Select District *</option>
                                     @foreach($districtData as $district)
                                     <option value="{{$district->code}}" @if($district->code==$user->district_id) selected @endif>
                                        {{$district->name}}
                                    </option>
                                    @endforeach
                                </select>
                    </div>
                    <div class="text-center pt-3"><input type="submit" class="mt-1 btn btn-primary" value="Submit"></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('backend-js')
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script src="{{asset('public/js/custom.js')}}"></script>
<script>
if ($("#editProfileForm").length > 0) {
$("#editProfileForm").validate({
  rules: {
    name: {required: true,maxlength: 200},
  state_id: {required: true,},
  district_id: {required: true,},
  },
  messages: {
  name: {required: "Please enter name",maxlength: "Your name maxlength should be 200 characters long."},
  state_id: {required: "Please select state name"},
  district_id: {required: "Please select district name"},
  },
  submitHandler: function(form) {
    submit();
  }
  })
}
</script>
<!-- <script>
    $(function(){
        alert(1);
        $('#editProfileForm').validate();
    });
</script> -->
@endpush


