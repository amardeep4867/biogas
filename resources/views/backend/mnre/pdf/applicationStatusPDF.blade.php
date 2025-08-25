<div class="container ">
    <H2 style="text-align:Center;">Small Biogas Plant Application(s)</H2>
       
        <table class="table " style="border:1px solid #dedede"><tbody>
       <tr style="text-align:center; background-color: #085170; color:#ffffff;">
        <th colspan="6" style="padding:10px;text-align:center;">Application Status</th>
       </tr>
        <tr>
            <th style="padding:10px;text-align:left;">Application ID</th>
            <th style="padding:10px;text-align:left;">Assign Installer</th>
            <th style="padding:10px;text-align:left;">Installation</th>
            <th style="padding:10px;text-align:left;">Inspection</th>
            <th style="padding:10px;text-align:left;">Verify</th>
             <th style="padding:10px;text-align:left;">Subsidy</th>
        </tr>
        
      
        @foreach($app as $ap)
        <tr style="text-align:left;">
           <th style="padding:10px;text-align:left;">{{$ap['application_id']}}</th>
            <th style="padding:10px;text-align:center;">{{$ap['installer_assign_date']??''}}</th>
            <th style="padding:10px;text-align:center;">{{$ap['installation']??''}}</th>
            <th style="padding:10px;text-align:center;">{{$ap['inspection']??''}}</th>
            <th style="padding:10px;text-align:center;">{{$ap['verify']??''}}</th>
             <th style="padding:10px;text-align:center;">{{$ap['subsidy']??''}}</th>
        </tr>
        @endforeach
        </tbody>
    </table> 

   
    
