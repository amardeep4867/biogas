@extends('layouts.masters.backend')
@section('content')
@section('button')
@endsection
@section('title', 'Feedback List')
<div class="col-md-12 main_table_form mt-3">
    <div class="box box-primary ">
        <div class="box-body">
            <form action="{{url(Auth::getDefaultDriver().'/feedback')}}" method="post">@csrf
            <div class="row">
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
<div class=" pt-3">
    <div class="col-md-12 inner_table_form ">
       <div class="table-responsive " >
       <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($feedbacks as $feedback)
                <tr id="row_{{$feedback->id}}">
                    <td>{{$feedback->name}}</td>
                    <td>{{$feedback->contact_no}}</td>
                    <td>{{$feedback->email}}</td>
                    <td>{{$feedback->type}}</td>
                    <td>{{$feedback->message}}</td>
                    <td>{{date('d M Y H:i A', strtotime($feedback->created_date))}}</td>
                    <td><a href="mailto:{{$feedback->email}}" class="btn btn-primary btn-xs">Reply</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
       </div>
    </div>
</div>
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
        if(from_date!= '' && to_date!= '' && sDate> eDate)
        {
            alert("Please ensure that the End Date is greater than or equal to the Start Date.");
            return false;
        }
    });
   });  
</script> 
@endpush
