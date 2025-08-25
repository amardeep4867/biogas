
<div class="container">
    <H2 style="text-align:center;">Small Biogas Plant Application(s)</H2>
       @php
         $localbody_type=$consumer->localbody_type=1?'RURAL':'URBAN'; 
         $toilet_linked=$consumer->toilet_linked=1?'Yes':'No';   
         $existing_biogas_plant=$consumer->existing_biogas_plant=1?'Yes':'No';   
         $lpg_connection=$consumer->lpg_connection=1?'Yes':'No';   
         $slurry_filter_unit=$consumer->slurry_filter_unit=1?'Yes':'No';  
         $purpose_biogas=$consumer->purpose_biogas=1?'Cooking':'Lightening'; 
         $cattles =  json_decode($consumer->number_of_cattle);
         $number_of_cattle=$consumer->number_of_cattle=1?'Yes':'No';
         @endphp
        <table ><tbody>
       <tr>
        <td>Application Id: </td><td>{{$consumer->consumer_id}}</td><td></td><td></td></tr>
        <tr><td>Name</td><td>{{$consumer->name}}</td>><td>Contact Number</td><td>{{$consumer->phone}}</td></tr>
        <tr><td>Email</td><td>{{$consumer->email}}</td><td>Category</td><td>{{$consumer->email}}</td></tr>
        <tr><td>Address Details</td></tr>
        <tr><td>House No.</td><td>{{$consumer->house_no}}</td></tr>
        @if($consumer->ward_no!="")
        <tr><td>Ward No.</td><td>{{$consumer->ward_no}}</td></tr>
        @endif
         <tr><td>State</td><td>{{$consumer->state}}</td><td>District</td><td>{{$consumer->district}}</td></tr>
        
       
       <tr><td>Sub District</td><td>{{$consumer->sub_district}}</td><td>Block</td><td>{{$consumer->block}}</td></tr>
       <tr><td>Village / Area</td><td>{{$consumer->village}}</td><td>Localbody Type</td><td>{{$localbody_type}}</td></tr>
       <tr><td>Panchayat</td><td>{{$consumer->sub_district}}</td><td>Ward No.</td><td>{{$consumer->block}}</td></tr>
       
        <tr><td>Other Details</td><td></td></tr>
        <tr><td>Do you require toilet linked biogas plants?</td><td>{{$toilet_linked}}</td></tr>
        <tr><td>Do you already have a biogas plant installed?</td><td>{{$existing_biogas_plant}}</td></tr>
        <tr><td>Interested in taking loan from bank? </td><td>{{$consumer->bank_loan}}</td></tr>
        <tr><td>Has LPG connection?</td><td>{{$lpg_connection}}</td></tr>
       <tr><td>Intrested in biogas for..</td><td >{{$purpose_biogas}}</td></tr>
        <tr><td>Do you require biogas slurry filter unit?</td><td>{{$slurry_filter_unit}}</td></tr>
        <tr><td>Number of cattle available </td><td>{{$number_of_cattle}}</td></tr>
        <tr ><td>cattles </td><td>Small Cow {{$cattles->CowsSmall??0}}<br>Big Cow {{$cattles->CowsBig??0}}<br>Small buffalo {{$cattles->BuffaloesSmall??0}}<br>Big buffalo {{$cattles->BuffaloesBig??0}}<br></td></tr>
        <tr><td>Bank Details</td><td ></td></tr>
        <tr><td>Bank Account Name</td>{{$bankDetail->bank_user_name??''}}<td></td><td>Bank Name</td><td>{{$bankDetail->bank_name??''}}</td></tr>
        <tr><td>Bank Address</td><td>{{$bankDetail->branch_address??''}}</td><td>Account No</td><td>{{$bankDetail->bank_account_no??''}}</td></tr>
        <tr><td>Account Seeded to Aadhar</td><td>{{$bankDetail->account_seeded_to_aadhar??''}}</td><td>IFSC Code</td><td>{{$bankDetail->ifsc_code??''}}</td></tr>
         <tr><td colspan="4"></td></tr>
         <tr><td colspan="4"></td></tr>
         <tr><td colspan="4"></td></tr>
        @if($installerdetail)
        <tr><td colspan="4"><strong>Installer Details</strong></td></tr>
         <tr><td colspan="2">Insaller Name {{$installerdetail->name??''}}</td><td colspan="2">Contact No. {{$installerdetail->phone??''}}</td></tr>
         @endif
          @if($inspectordetail)
         <tr><td colspan="4"><strong>Inspector Details</strong></td></tr>
         <tr><td colspan="2">Inspector Name {{$inspectordetail->name??''}}</td><td colspan="2">Contact No. {{$inspectordetail->phone??''}}</td></tr>
          @endif
      
        </tbody></table> 

   
    
