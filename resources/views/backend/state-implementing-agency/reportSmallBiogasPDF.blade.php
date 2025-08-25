<style type="text/css">
table {
    caption-side: bottom;
    border-collapse: collapse;
}
*, ::after, ::before {
    box-sizing: border-box;
}

td {
    display: table-cell;
    vertical-align: inherit;
}
table {
    border-collapse: separate;
    text-indent: initial;
    border-spacing: 2px;
}
tbody, td, tfoot, th, thead, tr {
    border-color: inherit;
    border-style: solid;
    border-width: 0;
}
tbody tr{width:100%;}
tbody tr td{width:50%;}
</style>
<div class="container">
    <H2 style="text-align:center;">Small Biogas Plant Application(s)</H2>
        @foreach($reports as $value)
       @php
         $localbody_type=$value['localbody_type']=1?'RURAL':'URBAN';   
         $toilet_linked=$value['toilet_linked']=1?'Yes':'No';   
         $existing_biogas_plant=$value['existing_biogas_plant']=1?'Yes':'No';   
         $lpg_connection=$value['lpg_connection']=1?'Yes':'No';   
         $slurry_filter_unit=$value['slurry_filter_unit']=1?'Yes':'No';  
         $purpose_biogas=$value['purpose_biogas']=1?'Cooking':'Lightening'; 
         $number_of_cattle=$value['number_of_cattle']=1?'Yes':'No';      
         @endphp
        <table class='table' style='background-color:#f1f1f1; width:100%!important'><tbody>
       <tr style='width:100%!important;'>
        <td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Application Id: <b>{{$value['consumer_id']}}</b></td>
        <td  style="color:green; width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important ">Status:
                                    @if($value['status'] == '1')
                                    <span style="color:green">Verified</span>
                                    @elseif($value['status'] == '2')
                                    <span style="color:#9b35ce">Partial Approved</span>
                                    @elseif($value['status'] == '3')
                                    <span style="color:red">Rejected</span>
                                     @elseif($value['status'] == '4')
                                    <span style="color:blue">Forwarded</span>
                                    @endif
        </td></tr>
      <tr style='width:100%!important;'><td  style='width:100%!important; border-bottom: 1px solid #dedede!important; padding:8px!important' colspan='2'>SNA Remarks: {{$value['sna_remarks']}}</td></tr>
        <tr style='width:100%!important;'><td  style='width:100%!important; border-bottom: 1px solid #dedede!important; padding:8px!important' colspan='2'>Forword to mnre Remarks: {{$value['mnre_remarks_by_sna']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Name</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['name']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Contact Number</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['phone']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Email</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['email']}}</td></tr>
        <tr style='width:100%!important;'><td  style='width:100%!important; border-bottom: 1px solid #dedede!important; padding:8px!important' colspan='2'>Address Details</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>House No.and Name</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['house_no']}}</td></tr>
        @if($value['ward_no']!="")
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Ward No</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['ward_name']}}</td></tr>
        @endif
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Panchayat / Municipal Corporation</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['localbody_name']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Village / Area</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['village_name']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Localbody Type</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$localbody_type}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Block</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['blocks_name']}}</td></tr>
       <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Sub District</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['sub_districts_name']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>District</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['district_name']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>State</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['state_name']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Other Details</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '></td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Do you require toilet linked biogas plants?</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$toilet_linked}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Do you already have a biogas plant installed?</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$existing_biogas_plant}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Interested in taking loan from bank? </td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['bank_loan']}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Has LPG connection?</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$lpg_connection}}</td></tr>
       <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Intrested in biogas for..</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$purpose_biogas}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Do you require biogas slurry filter unit?</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$slurry_filter_unit}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Number of cattle available </td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$number_of_cattle}}</td></tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Comment</td><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>{{$value['comment']}}</td></tr>
        </tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div> 
        @endforeach
    
