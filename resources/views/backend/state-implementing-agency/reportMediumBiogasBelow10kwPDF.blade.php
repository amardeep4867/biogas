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
    <H2 style="text-align:center;">Medium Below 10kw Biogas Plant Application(s)</H2>
        @foreach($reports as $value)
        <table class='table' style='background-color:#f1f1f1;'><tbody>
        <tr><td>Application Id: <b>{{$value['application_id']}}</b></td><td style="color:green; width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important ">Status:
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
       <tr><td colspan='2'>SNA Remarks: {{$value['sna_remarks']}}</td></tr>
        <tr><td colspan='2'>Forword to mnre Remarks: {{$value['mnre_remarks_by_sna']}}</td></tr>
       <tr><td>
Name of state Govt. Nodal Deptt. / Nodal Agency / BDTC/ KVIC other Approved Organization</td><td>{{$value['organization_name']}}</td></tr>
        <tr><td>Address of state Govt. Nodal Deptt./Nodal Agency/BDTC/ KVIC other Approved Organization</td><td>{{$value['organization_address']}}</td></tr>
        <tr><td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>{{$value['project_name']}}</td></tr>
      
        <tr><td>Address of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td><td>{{$value['project_address']}}</td></tr>
       <tr><td>Details of site indicating location and address with expected load and use of electricity or biogas for thermal applications</td><td>{{$value['applications_details']}}</td></tr>
        <tr><td>Capacity of biogas plant (cubic meter per day/per hour)</td><td>{{$value['capacity']}}</td></tr>;
       <tr><td>Mention details of cattles</td><td>{{$value['cattles_details']}}</td></tr>
        <tr><td>Any other source of waste (goats, pigs, poultry diary effluent, food, kitchen, Agro/ Food processing waste etc.)</td><td>{{$value['other_sources']}}</td></tr>"
      <tr><td>Name of manufacturer/supplier and cost of 100% biogas engines, DG-Genset and associated control panel etc')</td><td>{{$value['manufacturer_name']}}</td></tr>
        <tr><td>Required daily demand /power in KWh/day')</td><td>{{$value['required_daily_power']}}</td></tr>
        <tr><td>Required amount of biogas generation daily( in cubic metre) including cooking/ heating/cooling etc.(Kcal requirement per day for thermal energy applications)</td><td>{{$value['biogas_generation']}}</td></tr>
        <tr><td>No. of biogas plants units with capacity of each cubic metre proposed</td><td>{{$value['no_of_plants']}}</td></tr>
        
        <tr><td>Estimated actual cost worked out by concerned user agency /manufacturer and verified by concerned SND / SNA / KVIC /BDTC etc</td><td>{{$value['operational_hours']}}</td></tr>
        <tr><td>Do you already have a biogas plant installed?</td><td>".$value['operational_hours']."</td></tr>
        <tr><td>Proposed operational hours per day entirely based on Biogas (100% biogas utilization basis)</td><td>{{$value['actual_cost']}}</td></tr>
       <tr><td>Total estimated project cost (in Rs.)</td><td>{{$value['project_cost']}}</td></tr>
        <tr><td>Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)</td><td>{{$value['amount_of_cfa']}}</td></tr>
        </tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>
        @endforeach
    
