@extends('layouts.masters.backend')
@section('content')

<div class="mt-5">
    <h3>Year-wise detail of small biogas plants ( to 25 M<sup>3</sup>) </h3>
    <div class="col-md-12 main_table_form">

        @include('layouts.partials.backend._flash')
<div class=" px-2 mt-3">
    <div class="col-md-12 inner_table_form">
        <table id="stakeHoldersTable"  class="table table-bordered" style="width:100%">
            
            <tbody>
               <form  method="post" action="{{url(Auth::getDefaultDriver().'/yearly-report-small-biogas-plant')}}">
                @csrf
               <tr>
                <td>State Implementing Agencies <span class="error">*</span>
                <select class="form-control" name="filter[sna]" required id="sna">
                    <option value="" >Select</option>
                     @foreach($snas as $sna)
                      <option value="{{$sna->id}}" @if($sna->id == @$filters['sna']) selected @endif>{{$sna->name.' ('.$sna->username.')'}}</option>
                     @endforeach
               </select></td>
                <td>State<span class="error">*</span><select class="form-control" required name="filter[state]" id="state_id" onchange="getDistrictByState(this.value,'')">
                    <option value="">Select State</option>
                      @foreach($states as $state)
                        <option value="{{$state->code}}" @if($state->code == @$filters['state']) selected @endif>{{$state->name}}</option>
                   @endforeach
               </select></td>
              
               <td>District<span class="error">*</span><select class="form-control" required name="filter[district_id]" id="district_id" name="district_id">
                    <option value="">Select District</option>
                     @foreach($districts as $district)
                        <option value="{{$district->code}}" @if($district->code == @$filters['district_id']) selected @endif>{{$district->name}}</option>
                   @endforeach
                    
               </select></td>
               <td>Year <span class="error">*</span><select class="form-control" required name="filter[year]" id="year">
                    <option value="">Select Year</option>
                     @foreach(Config::get('constants.years') as $year)
                      <option value="{{$year}}" @if(@$filters['year']==$year) selected @endif>{{$year}}</option>
                     @endforeach
               </select></td>
              <!--  <td>Localbodies <span class="error">*</span><select class="form-control" name="filter[year]" id="year">
                    <option value="">Select Local bodies</option>
                    
               </select></td> -->

               <td><input type="submit" name="submit" class="btn btn-success" value="Submit"></td>
           </tr> 
       </form>
            </tbody>
        </table>

    </div>

   <div style="height:20px;"></div>
   <div id=""></div>
   <a href="javascript:void(0)" id="dbtDownload" class="btn btn-info pull-right mt-25">Excel Download</a>
  
   <div style="height:20px;"></div>

    <div class="col-md-12 inner_table_form" id="thirdDiv">
        <table id="stakeHoldersTable" class="table table-bordered" style="width:100%">
            
            <tbody>
              
               <tr>
               <th>Application No</th>
               <th>Name</th>
               <th>state</th>
               <th>District</th>
               <th>Category</th>
               <th>Number of Catles</th>
           </tr> 
           @foreach($applications as $application)
           @php
            $consumer['number_of_cattles'] = json_decode($application->number_of_cattle, true);
           @endphp
           <tr>
               <td>{{$application->consumer_id}}</th>
               <td>{{$application->name}}</td>
               <td>{{$application->state_name}}</td>
               <td>{{$application->district_name}}</td>
               <td>{{$application->category}}</td>
               <td>{{$consumer['number_of_cattles']['BuffaloesBig']+$consumer['number_of_cattles']['BuffaloesSmall']+$consumer['number_of_cattles']['CowsBig']+$consumer['number_of_cattles']['CowsSmall']}}</td>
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
<span id="exceldata" style="display:none;"></span>
@endsection
@push('backend-js')
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
<script src="{{asset('public/js/custom.js')}}"></script>
<script> 
    $(document).ready(function(){
  $("#dbtDownload").click(function(){ 
    var sna=$('#sna').val();
    var year=$('#year').val();
    var state_id=$('#state_id').val();
    var district_id=$('#district_id').val();
    if(sna=='' || year=='' || state_id=='' || district_id=='')
    {
    alert('Please select sna,state,district and year both');
    return false;
    }
//var url = '{{URL::to("/".Auth::getDefaultDriver()."/ajax-year-wise-small-biogas-plant")}}'+'?sna='+sna+'&year='+year+'&state_id='+state_id+'&district_id='+district_id;
  //  $("#dbtDownload").attr("href", url);

    $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/ajax-year-wise-small-biogas-plant")}}',
        type: "post",
        data: {sna:sna,state_id:state_id,district_id:district_id,year:year},
        datatype:'html',
          success: function(data) {
            alert(data);
            if (data.status == 'error') {
                $('#exceldata').html('Error');
            } else {
                $('#exceldata').html(data.result);
                ExportToExcel('xlsx');
            }
        }
 });
  });
});

function ExportToExcel(type, fn, dl) {

    var elt = document.getElementById('exceldata');
    var wb = XLSX.utils.table_to_book(elt,{
        sheet: "sheet1"
    });
    var wscols = [{
        wpx: 100
    }];
    wb['cols'] = wscols;
    return dl ?
        XLSX.write(wb, {
            bookType: type,
            bookSST: true,
            type: 'base64'
        }) :
        XLSX.writeFile(wb, fn || ('yearlyreport.' + (type || 'xlsx')));
}
 $(document).ready(function(){
  $("#sna").change(function(){ 
    var sna=$(this).val();
    $.ajax({
        url: '{{URL::to("/".Auth::getDefaultDriver()."/ajax-get-states-by-sna")}}',
        type: "post",
        data: {sna:sna},
        datatype:'html',
          success: function(data) {
            var html_code = '';
              html_code += '<option value="">Select state</option>';
                $.each(data.result, function(key, value){
                 html_code += '<option value="'+value.code+'">'+value.name+'</option>';
                 });
            $('#state_id').html(html_code);  
            
        }
 });
  });
});
</script>
@endpush



