@extends('layouts.masters.backend')
@section('content')

@section('title', 'Beneficiaries')
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
         <h2 style="padding-top:20px;">Notification List</h2>
    </div>
    <table class="table table-striped">
        <tr>
        <th>Notification Messages</th><th>Date</th>
    </tr>
    @foreach($notifications as $notification)
     <tr>
        <td>{{$notification->notification_message}}</td><td>{{date('d M y h:i A',strtotime($notification->created_date))}}</td>
    </tr>
    @endforeach
        </table>
</div>
</div>
@endsection
@push('backend-js')
@endpush
