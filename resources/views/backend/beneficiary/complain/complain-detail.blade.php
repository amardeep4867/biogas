<table>
       <tbody>
       <tr>
        <td>Application No: </td><td>{{$complain->application_no}}</td></tr>
        <td>Complain Status: </td><td>{{$complain->complain_status}}</td></tr>
        <td>Complain date: </td><td>{{date('d M Y',strtotime($complain->complain_date))}}</td></tr>
        <td>Working Status: </td><td>{{$workingStatus[$complain->working_status]}}</td></tr>
        <td>Complain Reason: </td><td>  {{$complainReasons[$complain->complain_reasons]}}</td></tr>
        <td>Complain type: </td><td>{{$complainType[$complain->complain_type]}}</td></tr>
        <td>Visit Date & Time: </td><td>{{date('d M Y h:i A',strtotime($complain->site_visit_date_time))}}</td></tr>
        <td>Contact No: </td><td>{{$complain->contact_number}}</td></tr>
        <td>Comment: </td><td>{{$complain->comments}}</td></tr>
        @if($complain->complain_status==1)
        <td>Image: </td><td><img src='{{url("storage/documents/systems/smallBiogas/".$complain->application_id."/installer/complain/".$complain->id."/".$complain->site_image)}}' height="200" width="200"></td></tr>
        <td>Installer Comment: </td><td>{{$complain->installer_comment}}</td></tr>
        <td>Complain Resolved Date: </td><td>{{$complain->complain_resolved_date}}</td></tr> 
        @endif
        </tbody>
 </table> 

