<style>

</style>


<div class="container">
    <H2 style="text-align:center;">DBT Report</H2>
        <table>
            <thead>
            <tr>
            <th>State</th>
            <th>District</th>
            <th>Financial Year</th>
            <th>Month</th>
            <th>Number of beneficiaries covered from Normative Central or Central & State / UT share</th>
            <th>Number of additional beneficiaries supported by State / UT</th>
            <th>Total No. of Beneficiaries</th>
            <th>No. of beneficiaries’ records digitized</th>
            <th>No. of Aadhaar authenticated Beneficiaries</th>
            <th>No. of Beneficiaries for whom mobile number is captured</th>
            <th>Central Share Expenditure Incurred (in Rs)</th>
            <th>Normative - State Share Expenditure Incurred (in Rs)</th>
            <th>Additional State Expenditure Incurred (in Rs)</th>
            <th>State Share Expenditure Incurred for additional beneficiaries supported by State (in Rs)</th>
            <th>Total Expenditure Incurred (in Rs)</th>
            <th>Central Share Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)</th>
            <th>Normative - State Share Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)</th>
            <th>Additional State Expenditure Incurred through Aadhaar Authenticated Transactions (in Rs)</th>
            <th>State Share Expenditure Incurred for additional beneficiaries supported by State through Aadhaar Authenticated Transactions (in Rs)</th>
            <th>Total Expenditure incurred through Aadhaar Authenticated Transactions (in Rs)</th>
            <th>Total No. of Aadhaar authenticated Transactions</th>
            <th>Quantity Transferred</th>
            <th>data awaited</th>
        </tr>
        dbts
    </thead>
            <tbody>
                 @foreach($dbts as $dbt)
            <tr>
            <td>{{$dbt['state_name']}}</td>
            <td>{{$dbt['district_name']}}</td>
            <td>{{$dbt['financial_year']}}</td>
            <td>{{$dbt['month']}}</td>
            <td>{{$dbt['beneficiaries_total_x']}}</td>
            <td>{{$dbt['beneficiaries_state_additional_y']}}</td>
            <td>{{$dbt['beneficiaries_total']}}</td>
            <td>{{$dbt['beneficiaries_digitised']}}</td>
            <td>{{$dbt['beneficiaries_aadhaar_authenticated']}}</td>
            <td>{{$dbt['beneficiaries_mobile_seeded']}}</td>
            <td>{{$dbt['expenditure_inkind_state']}}</td>

            <td>{{$dbt['expenditure_inkind_additional_state_x']}}</td>
            <td>{{$dbt['expenditure_inkind_state_y']}}</td>
            <td>{{$dbt['expenditure_inkind_centre']}}</td>
            <td>{{$dbt['expenditure_inkind_total']}}</td>
            <td>{{$dbt['expenditure_inkind_authenticated_centre']}}</td>
            <td>{{$dbt['expenditure_inkind_authenticated_state']}}</td>
            <td>{{$dbt['expenditure_inkind_authenticated_additional_state_x']}}</td>
            <td>{{$dbt['expenditure_inkind_authenticated_state_y']}}</td>
            <td>{{$dbt['expenditure_inkind_authenticated']}}</td>
            <td>{{$dbt['transaction_inkind_authenticated']}}</td>
            <td>{{$dbt['quantity_transferred']}}</td>
            <td>@if($dbt['is_data_awaited']=='1') yes @else No @endif</td>
        </tr>
        @endforeach
        </tbody>
    </table> 

   
    
