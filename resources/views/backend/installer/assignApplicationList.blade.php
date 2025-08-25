@extends('layouts.masters.backend')
@section('content')
@section('title', 'Manage Target List')
   <h2>Assigned Application</h2>
<div class="col-md-12 main_table_form mt-3">
    
<div class="box box-primary ">
    <div class="box-body">
     
        <form action="{{url(Auth::getDefaultDriver().'/assign-application')}}" method="post" class="pt-2">@csrf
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
                            <div class="col-md-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <select class="form-control" id="status" name="filter[status]">
                                        <option value="">Choose Status</option>
                                        <option value="1" @if(@$filters['status'] == "1") selected @endif>Pending</option>
                                        <option value="2" @if(@$filters['status'] == "2") selected @endif>Installer</option>
                                        <option value="3" @if(@$filters['status'] == "3") selected @endif>Reject</option>
                                        <option value="4" @if(@$filters['status'] == "4") selected @endif>On Hold</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button class="btn  btn-info pull-right mt-25" id="search">Search</button>
                            </div>
                        </div>    

                </form>
        <div class="row px-2 pt-3">
            <div class="col-md-12 inner_table_form">
                <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>S No.</th>
                            <th>Application No</th>
                            <th>Approved Date</th>
                            <th>Contact No</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Assign Application Date</th>
                             <th>Installation Status</th>
                             <th>View Application</th>
                             <th>Mark Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $key=>$application)
                        @php
                        $category='';
                         if($application->category=='gen')
                         {
                         $category='General';
                         }
                          elseif($application->category=='sc')
                         {
                         $category='SC';
                         }
                          elseif($application->category=='st')
                         {
                         $category='ST';
                         }
                         $installer_status='';
                         if($application->installer_status=='1' || $application->installer_status=='')
                         {
                         $installer_status='Pending';
                         }
                          elseif($application->installer_status=='2')
                         {
                         $installer_status='Installed';
                         }
                          elseif($application->installer_status=='3')
                         {
                          $installer_status='Rejected';
                         }
                         elseif($application->installer_status=='4')
                         {
                          $installer_status='On Hold';
                         }
                         $created_date= \App\Models\ConsumerLog::where('application_id',$application->id)->where('status_by_mnre',1)->value('created_at');
                        @endphp
                        <tr>
                           <td>{{$key+1}}</th>
                            <td>{{$application->consumer_id}}</td>
                           <td>{{date('d M Y',strtotime($created_date))}}</td>
                           <td>{{$application->phone}}</td>
                           <td>{{$application->email}}</td>
                           <td>{{$category}}</td>
                           <td>{{date('d M Y',strtotime($application->installer_assigned_date))}}</td>
                           <td>{{$installer_status}}</td>
                           <td><a href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#myModal" onclick="smallbiogasdetail({{$application->id}})">
               <i class="fa-solid fa-eye" style="color:#085170"></i>               
            </a></td>
                           <td><a class="" href="{{URL::to(Auth::getDefaultDriver().'/installer-remark/'.base64_encode($application->id))}}">Add Remarks</a></td>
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
<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content ">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">View</h4>
        <span id="downloadPDF" style="margin-left: 15px; margin-right: 15px;"></span>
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
</div>
</div>
<!-- The Modal -->
<div class="modal" id="myModalStatus">
  <div class="modal-dialog modal-xl" >
    <div class="modal-content ">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Mark Status</h4>
        <span id="downloadPDF" style="margin-left: 15px; margin-right: 15px;"></span>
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
</div>
</div>
<!-- Model End -->


@endsection
@push('backend-js')
<script>
    function smallbiogasdetail(id){
    
    $.ajax({
    url: '{{URL::to("/".Auth::getDefaultDriver()."/viewPopupSmallBiogasList")}}',
    type: "POST",
    data: {ids:id},
    datatpe:'html',
    success: function( response ) {
        if(response)
        {
            $(".modal-body").html(response);
            $("#downloadPDF").html("<a href='{{URL::to(Auth::getDefaultDriver()."/reportSmallBiogasPdf/downloadPDF?download=pdf&id=")}}"+text+"' class='btn btn-info pull-right'><span class='btn-icon-wrapper pr-2 opacity-7'><i class='fa fa-download fa-w-20'></i></span>Download PDF</a>");
        }
    }
});
}    
    function markStatus(id)
    {  
            var html="";
            html+= '<form name="ajax-contact-form" id="ajax-contact-form" method="post"  action="javascript:void(0)" ><tr><th >Mark Status</th><td><select name="installer_status" required id="installer_status" class="form-control">'; 
                                         html+= '<option value="1">Panding</option>';
                                        html+= '<option value="2">Installed</option>';
                                        html+= '<option value="3">Rejected</option>';
                                        html+= '<option value="4">On Hold</option>';
                                        html+= '</select></td></tr>';
                                        html+= '<td>Remarks</td><td><textarea name="installer_comment" required  id="installer_comment" class="form-control"></textarea></td></tr>';
                                        html+=' <input type="submit" id="submit" name="submit" value="Submit"></form>';
                                        $(".modal-body").html(html);
    }

</script>

    
    
    <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />

  
     <script>
        var today = new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
        $('#from_date').datepicker({
            uiLibrary: 'bootstrap5',
            format: 'dd-mm-yyyy',
            iconsLibrary: 'fontawesome',
           // minDate: today,
            maxDate: function () {
                return $('#to_date').val();
            }
        });
        $('#to_date').datepicker({
            uiLibrary: 'bootstrap5',
            format: 'dd-mm-yyyy',
            iconsLibrary: 'fontawesome',
            minDate: function () {
                return $('#from_date').val();
            }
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
    </script>
<!--<script>
     $(document).ready(function() {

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
    </script>-->
   
@endpush