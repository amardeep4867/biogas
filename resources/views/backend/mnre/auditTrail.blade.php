@extends('layouts.masters.backend')
@section('content')
@section('title', 'Audit Trail')
<div class="box box-primary">
    <div class="box-body">
        <div class="row">
            <div class="col-md-12">
                <h2 style="padding-top:20px;">Audit Trail</h2>
                <form action="{{url(Auth::getDefaultDriver().'/audit-trail')}}" method="post">@csrf
          
             <div class="row">
               <div class="col-md-3 col-sm-6 col-12">
                <div class="form-group">
                  <input type="text" class="form-control" id="from_date" name="filter[from_date]" placeholder="From Date"  @if(@$filters['from_date'] && @$filters['from_date']!='')  value="{{$filters['from_date']}}" @endif">
              </div>
          </div>
          <div class="col-md-3 col-sm-6 col-12">
            <div class="form-group">
              <input type="text" class="form-control" id="to_date" name="filter[to_date]"  placeholder="To Date" @if(@$filters['to_date'] && @$filters['to_date']!='')  value="{{$filters['to_date']}}" @endif">
          </div>
      </div>
      
    <div class="col-md-3">
        <button class="btn  btn-info pull-right mt-25" id="search">Search</button>
    </div>
</div>


</form>
                <!-- <button class="btn btn-sm btn-info pull-right mt-25" type="submit">Filter</button> -->
                <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Serial Number</th>
                            <th>User ID</th>
                             <th>Ip Address</th>
                             <th>Date and Time</th>                            
                             <th>Action Performed</th>
                             <th>Status</th>
                            


                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($auditTrailData as $key => $value)
                        <!--$auditTrailData-> MainController->auditTrail->compact se liya h  -->
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>
                                @if($value['user_type']=='0')
                                Guests
                                @elseif($value['user_type']=='1')
                                MNRE
                                @elseif($value['user_type']=='2')
                                State Implementing Agency Users
                                @elseif($value['user_type']=='3')
                                Localbody
                                @elseif($value['user_type']=='4')
                                Installer
                                 @elseif($value['user_type']=='5')
                                Inspector
                                @elseif($value['user_type']=='5')
                                Beneficiary
                                @else
                                N/A
                                @endif
                            </td>
                             <td>{{$value['ip_address']}}</td>
                              <td width="100">{{date('d-m-y h:i a',strtotime($value['entry_date']))}}</td>
                              <td>{{$value['module_name']}}</td>
                              <td>{{$value['description']}}</td>
                            <!-- <td>@if($value['action_type']=='1')
                                View
                                @elseif($value['action_type']=='2')
                                Insert
                                @elseif($value['action_type']=='3')
                                Update
                                @elseif($value['action_type']=='4')
                                Delete
                                @elseif($value['action_type']=='5')
                                List
                                @else
                                Download
                                @endif
                            </td>
                            <td>{{$value['module_name']}}</td>
                            <td>{{$value['description']}}</td>
                            <td>{{$value['device']}}</td>
                            <td>{{$value['ip_address']}}</td>
                            <td>{{$value['entry_date']}}</td> -->
                        </tr>
                        @endforeach
                    </tbody>



                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('backend-js')
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
<script>
     $(document).ready(function() {
     $(function() {
        $( "#from_date" ).datepicker({
           dateFormat: 'dd-mm-yy',
           onSelect: function(selected) {
               $("#to_date").datepicker("option","minDate", selected)
           }       
       });
        $( "#to_date" ).datepicker({
          dateFormat: 'dd-mm-yy',
          onSelect: function(selected) {
             $("#from_date").datepicker("option","maxDate", selected)
         }
     });
    });
    $("#search").click(function(){
    var from_date= document.getElementById('from_date').value;
    var to_date= document.getElementById('to_date').value;
    var eDate = new Date(to_date);
    var sDate = new Date(from_date);
    if(from_date== '' || to_date== '')
    {
        alert("Please start date and end date both");
        return false;
    }
    // if(from_date!= '' && to_date!= '' && sDate> eDate)
    // {
    //     alert("Please ensure that the End Date is greater than or equal to the Start Date.");
    //     return false;
    // }
});
    });
    </script>

@endpush