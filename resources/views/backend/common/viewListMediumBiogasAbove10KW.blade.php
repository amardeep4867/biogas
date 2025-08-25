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
                <form action="{{url(Auth::getDefaultDriver().'/view-medium-biogas-above10kw-list')}}" method="post">@csrf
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
                        @endif
                        <div class="col-md-3 filter_states">
                            <label>Status</label>
                            <select class="form-control select2" name="filter[status]">
                                <option value="">Select</option>
                                <option value="1" @if(@$filters['status'] == "1") selected @endif>Verified</option>
                                <option value="2" @if(@$filters['status'] == "2") selected @endif>Partial Verified</option>
                                <option value="3" @if(@$filters['status'] == "3") selected @endif>Rejected</option>
                                <option value="4" @if(@$filters['status'] == "4") selected @endif>Forward to MNRE</option>
                                <option value="0" @if(@$filters['status'] == "0") selected @endif>Pending</option>
                            </select>
                        </div>
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" type="submit">Filter</button>
                        </div>
                    </div>
                </form>
                <div class="mt-25">
                    <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Application ID</th>
                                <th>Beneficiary Name</th>
                                <th>State</th>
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
                                 <td>{{$biogasData->state_name}}</td>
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
                                 <td><span id="forwardToMnre_{{$biogasData->id}}"><a class="" data-bs-toggle="modal" data-bs-target="#myModalbelow" onclick="popup({{$biogasData->id}})"><i class="fa-solid fa-eye" style="color:#085170"></i></a></span></td>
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
<div class="modal" id="myModalbelow">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">View</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <!-- Modal body -->
    <div class="modal-body">
    </div>
    <!-- Modal footer -->
    <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
    </div>
</div>

<script>
    function popup(id)
    { 
       $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/viewPopupMediumBiogasAbove10List")}}',
        type: "POST",
          data: {ids:id},
         datatpe:'html',
        success: function( response ) {
           $('.modal-body').html(response);
        }
       });
    }
</script>
@endsection