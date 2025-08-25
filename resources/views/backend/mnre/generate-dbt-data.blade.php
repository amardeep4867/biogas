@extends('layouts.masters.backend')
@section('content')
@section('button')

@endsection
@php  
$editable = empty($editable) ? '' : $editable;
$months=Config::get('constants.financial_months');
 @endphp 
   <div class="text-start pb-2"><h4>Send Monthly Data</h4></div>

@section('title', 'DBT')
<div class="col-md-12 main_table_form mt-3">
      @include('layouts.partials.backend._flash')

<div class="box box-primary ">
    <div class="box-body">
        <form action="{{url(Auth::getDefaultDriver().'/send-dbt')}}" method="post" id="dbtform">@csrf
                     <div style="padding: 10px;">
            <div class="row pb-3" style="background: #f7f7f7;  padding: 15px;  border-radius: 8px; border: 1px solid #dedede;">
                      
                        <div class="col-md-3">
                            <label>Financial Year</label>
                             <select name="filter[financial_year]" id="financial_year" class="form-control">
                        <option value="">Select financial year</option>
                        <option @if('2023-2024' == @$filters['financial_year']) selected @endif value="2023-2024" >2023-2024</option>
                        <option @if('2024-2025' == @$filters['financial_year']) selected @endif value="2024-2025" >2024-2025</option>
                        </select>
                            
                        </div>
                        <div class="col-md-3">
                            <label>Month</label>
                            <select name="filter[month]" id="month" class="form-control">
                            <option value="">Select Month</option>
                            @foreach($months as $key=>$month)
                            <option @if($key == @$filters['month']) selected @endif  value="{{$key}}">{{$month}}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 pull-right pt-4">
                            <button class="btn btn-info pull-right mt-25" id="send_dbt_button" type="button">Send DBT</button>
                        </div>
                    </div>
                </div>
                </form>
        <div>{{$message}}</div>
    </div>
</div>
</div>
</div>

<!-- Confirmation Popup Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to send data?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAction">Confirm</button>
            </div>
        </div>
    </div>
</div>



{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
$(document).ready({
    $('#send_dbt_button').click(function(){
        $('#confirmModal').modal('show');
        // document.getElementById('confirmAction').addEventListener('click', function () {
        //     // $('#confirmModal').modal('show');
        //         alert("You confirmed!");
        //         // Perform the action here (e.g., submit a form or call an API)
        //         const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
        //         modal.hide(); // Close the modal after confirming
        //     });
    })

    $('#confirmAction').click(function(){
        // alert(10)
        $('#dbtform').submit();
        $('#confirmModal').hide();
    })

});

</script>
@include('layouts.partials.backend._scripts')

@endsection 

