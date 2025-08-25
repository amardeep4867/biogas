<style type="text/css">
table td,
table th {
    border: 1px solid black;
}
</style>
<div class="container">
    <H2 style="text-align:center;">SIA's Annual Target List</H2>
    <table>
        <tr>
            <th>No</th>
            <th>State</th>
            <th>State PIA</th>
            <th>General</th>
            <th>SC</th>
            <th>ST</th>
            <th>Total</th>
            <th>BGP Sanitary Toilet</th>
        </tr>
        @foreach ($targets as $key => $target)
        <tr>
            <td>{{ ++$key }}</td>
            <td>{{$target->state_name}}</td>
            <td>{{$target->state_pia}}</td>
            <td>{{$target->general}}</td>
            <td>{{$target->sc}}</td>
            <td>{{$target->st}}</td>
            <td>{{$target->total}}</td>
            <td>{{$target->bgp_sanitary_toilet}}</td>
        </tr>
        @endforeach
    </table>
</div>