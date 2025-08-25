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
        @php
       $address = $installer['address'].', '.$installer['district_name'].', '. $installer['state_name'].', '. $installer['pincode'].', '. $installer['email'].', '. $installer['phone'];
        @endphp
      
        <table class='table' style='background-color:#f1f1f1; width:100%!important'><tbody>
       <tr style='width:100%!important;'>
        <td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '  colspan='2'>installer_name: <b>{{$installer['installer_name']}}</b></td>
        </tr>
        <tr style='width:100%!important;'><td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>Address</td>
            <td style='width:50%!important; border-bottom: 1px solid #dedede!important; padding:8px!important '>
                {{$address}}
            </td></tr>
        
        </tbody></table> <div style='margin-top:45px; line-height:45px; background-color:#ffffff'></div> 
      
    
