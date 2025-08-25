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
        <tr><td>Beneficiary name</td><td>{{$value['beneficiary_name']}}</td></tr>
        <tr><td>Beneficiary Address</td><td>{{$value['beneficiary_address']}}</td></tr>
        <tr><td>State</td><td>{{$value['state_name']}}</td></tr>
        <tr><td>District</td><td>{{$value['district_name']}}</td></tr>
        <tr><td>Sub District</td><td>{{$value['sub_district_name']}}</td></tr>
        <tr><td>GPS of Plant site</td><td>{{$value['gps']}}</td></tr>
      
        <tr><td>Contact Number of Plant site</td><td>{{$value['contact_number']}}</td></tr>
        <tr><td>Name of address of the State Agency/BDTC who propose to undertake the work</td><td>{{$value['state_agency_name']}}</td></tr>
        <tr><td>Category</td><td>{{$value['category']}}</td></tr>
        <tr><td>Proposed use of generated power with detailed configuration</td><td>{{$value['generated_power']}}</td></tr>
        <tr><td>Mode of use and total requirement of power (kWh/day)/total requirements of biogas (cu.m.per day)</td><td>{{$value['required_biogas']}}</td></tr>
        <tr><td>Proposed size of Biogas plant (m3)</td><td>{{$value['plant_size']}}</td></tr>
        <tr><td>Available population of cattle</td><td>{{$value['cattles']}}</td></tr>
        <tr><td>Any other source of waste like goats, pigs, poultry dairy effluent , food & kitchen , Agro/ Food processing waste etc</td><td>{{$value['other_sources']}}</td></tr>
        <tr><td>Contact Number of Plant site</td><td>{{$value['contact_number']}}</td></tr>
        <tr><td>Agricultural waste (in kg)</td><td>{{$value['agricultural_waste']}}</td></tr>
        
        <tr><td>Number of latrine attached</td><td>{{$value['latrine_attached_no']}}</td></tr>
        <tr><td>Number of users</td><td>{{$value['users_no']}}</td></tr>
        <tr><td>Availability of land for proposed biogas plant and housing generator</td><td>{{$value['land_for_plant']}}</td></tr>
         
        <tr><td>Estimated quantum of power to be generated through biogas plant, keeping in view the minimum 10 hours daily operation of the proposed power plant entirely based on Biogas generation</td><td>{{$value['quantum_power']}}</td></tr>
       
        <tr><td>Types of engine proposed for power generation</td><td>{{$value['engine_type']}}</td></tr>
        <tr><td>Capacity of engine/dual fuel (used with bio fuel only)/Biogas micro turbines etc. (in kVA)</td><td>{{$value['engine_capacity']}}</td></tr>
       
        <tr><td>Cost of proposed biogas plant (in Rs)</td><td>{{$value['plant_cost']}}</td></tr>
        <tr><td>Manure Management and Handling system including safe and neat disposal for sale of Bio-manure</td><td>{{$value['manure_management']}}</td></tr>
        <tr><td>Approximate cost of electricity may be generated through Biogas (kWh/ day)</td><td>{{$value['electricity_cost']}}</td></tr>
        
        <tr><td>Source of funds for meeting operation and maintenance cost of system</td><td>{{$value['maintenance_funds']}}</td></tr>
         
        <tr><td>Mechanism to transfer the power plant to user / panchayat/ Society/ Entrepreneur etc. by SNA/SND/BDTC after specific period if applicable for the project proposal</td><td>{{$value['mechanism_to_transfer']}}</td></tr>
        <tr><td>Any other information regarding the project</td><td>{{$value['project_information']}}</td></tr>
        </tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div>
        @endforeach
    
