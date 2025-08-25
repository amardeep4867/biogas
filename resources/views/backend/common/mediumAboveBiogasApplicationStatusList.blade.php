@extends('layouts.masters.backend')
@section('content')
@section('title', 'Medium Biogas Requests')

  <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<div class="">
    <div class="col-md-12 main_table_form ">
        @include('layouts.partials.backend._flash')
        <div class="box box-primary">
            <div class="box-body">
                 <form action="{{url(Auth::getDefaultDriver().'/medium-above10KW-biogas-status-application/rejected')}}" method="post">@csrf
                    <div class="row pb-3">
                        @if (Auth::getDefaultDriver() === 'mnre')
                        <div class="col-md-3 filter_states">
                            <label>State</label>
                            <select class="form-control select2" name="filter[state]">
                                <option selected value="All">All</option>
                                @foreach($states as $state)
                                <option value="{{$state['code']}}" @if($state['code'] == @$filters['state']) selected @endif>{{$state['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                        </div>
                         @endif
                    </div>
                </form>
                <div class="mt-25">
                    <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Beneficiary Name</th>
                                <th>Category</th>
                                <th>Generated Power</th>
                                <th>Plant Size</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mediumBiogasData as $biogasData)


                            <!-- mediumBiogasData ek varriable hai jo mnre controller mai define kiya hai -->
                            <tr id="row_{{$biogasData->id}}">
                                <td>{{$biogasData->application_id}} </td>
                                <td>{{$biogasData->beneficiary_name}}</td>
                                <td>
                                    @if($biogasData->category == 'A')
                                    <span>General/SC/ST/Others</span>
                                    @elseif($biogasData->category == 'B')
                                    <span>Private</span>
                                    @elseif($biogasData->category == 'C')
                                    <span>Government</span>
                                    @else
                                    <span>Others</span>
                                    @endif
                                </td>
                                <td>{{$biogasData->generated_power}}</td>
                                <td>{{$biogasData->plant_size}} (m3)</td>
                                <td>
                                    @if($biogasData->status == '1')
                                    <span style="color:green">Verified</span>
                                    @elseif($biogasData->status == '2')
                                    <span>Partial Approved</span>
                                    @elseif($biogasData->status == '3')
                                    <span style="color:red">Rejected</span>
                                     @elseif($biogasData->status == '4')
                                    <span style="color:blue">Forwarded</span>
                                    @else
                                    <span>Pending</span>
                                    @endif
                                </td>
                                <td><a class="btn btn-xs btn-primary"
                                        href="{{URL::to(Auth::getDefaultDriver().'/displayAbove10KW/'.base64_encode($biogasData->id))}}"><i class="fa-solid fa-eye" style="color:#085170"></i></a></td>
                                 <th></th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ///popup /// -->
<!-- The Modal -->
@endsection