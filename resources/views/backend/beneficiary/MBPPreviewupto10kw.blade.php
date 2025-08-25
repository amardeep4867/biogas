@extends('layouts.masters.backend')
@section('content')
@php $docBaseUrl =Auth::getDefaultDriver().'/preview-docs/BioDocument/';
$downloadBaseUrl =Auth::getDefaultDriver().'/download-file/reportfile_by_mnre/mediumBelow10kw/';
@endphp
@section('title', 'Proposal for Medium Biogas Plant Proposal for Medium Biogas Plant')
<div class="col-md-12">
    <div class="frontPagesBox">
        <div class="box box-primary">
            <div class="pagetitle">
                <h1>Dashboard</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{URL::to(Auth::getDefaultDriver().'/')}}">Home</a></li>
                        <li class="breadcrumb-item active">Proposal for Medium Biogas Plant (Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>) Project - upto 10kw</li></li>
                    </ol>
                </nav>

            </div>
            @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
            @endif
            <form id="consumerInterestForm" action="{{URL::to(Auth::getDefaultDriver().'/mediumBiogasPlants')}}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <div class="box-header with-border text-right">
                    <h3 class="card-title text-center"> Proposal for Medium Biogas Plant (Above 25 M<sup>3</sup> to 2500 M<sup>3</sup>) Project - upto 10kw<br> Application No. : {{$consumer['application_id'] ?? 'NA'}}
                        <br>
                              <!-- Status: @if($consumer['status_by_mnre'] == '1')
                                    <span style="color:green">Approved</span>
                                    <br>
                                    <span>Principal Approval: <a href="{{URL::to($downloadBaseUrl.$consumer['upload_file_by_mnre_report'])}}">Download</a></span>
                                    @else
                                    <span style="color:red">Pending</span>
                                    @endif -->

                                      <br>
                                      SNA Review: @if($consumer['status'] == '1')
                                    <span style="color:green; font-weight:bold;">Approved</span>
                                     @elseif( $consumer['status'] == '2')
                                     <span style="color:orange; font-weight:bold;">Partial Approved</span>
                                     <a  href="{{URL::to('/'.Auth::getDefaultDriver().'/updateMediumBiogasPlants/'.$consumer['id'])}}"> Update</a>
                                      @elseif( $consumer['status'] == '3')
                                     <span style="color:red; font-weight:bold;">Rejected</span>
                                      @elseif( $consumer['status'] == '4')
                                     <span style="color:blue; font-weight:bold;">Forwarded</span>
                                    @else
                                    <span style="color:red">Pending</span>
                                    @endif 
                    </h3>
                </div><br>

                <div class="box-body">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <td>Name of state Govt. Nodal Deptt. / Nodal Agency / BDTC/ KVIC other Approved
                                Organization </td>
                            <th>{{$consumer['organization_name'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Address of state Govt. Nodal Deptt./Nodal Agency/BDTC/ KVIC other Approved
                                Organization</td>
                            <th>{{$consumer['organization_address'] ?? ''}}</th>
                        </tr>
                         <tr>
                            <td>State</td>
                            <th>{{$consumer['state_name'] ?? ''}}</th>
                        </tr>
                         <tr>
                            <td>District</td>
                            <th>{{$consumer['district_name'] ?? ''}}</th>
                        </tr>
                         <tr>
                            <td>Sub District</td>
                            <th>{{$consumer['sub_district_name'] ?? ''}}</th>
                        </tr>
                         <tr>
                            <td>Category{{$consumer['category']}}</td>
                            <th>
                              @if($consumer['category']=='GENERAL')
                                 General
                                  @elseif($consumer['category']=='SC')
                                   SC
                                    @elseif($consumer['category']=='ST')
                                   ST                          
                                   @elseif($consumer['category']=='B')
                                   Private
                                     @elseif($consumer['category']=='C')
                                     Government
                                       @elseif($consumer['category']=='D')
                                       Public Organization
                                         @else
                                     Others
                                      @endif
                        </th>
                        </tr>
                        @if($consumer['category']=='SC' || $consumer['category']=='ST')
                         <tr>
                            <td>Caste Certificate</td>
                            <th><a href="{{URL::to($docBaseUrl.$consumer['caste_certificate'])}}" target="_blank">View</a></th>
                        </tr>
                        @endif
                        <tr>
                            <td>Name of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)</td>
                            <th>{{$consumer['project_name'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Address of project executing organization/agency (if other than SNA/SND./BDTC/ KVIC)
                            </td>
                            <th>{{$consumer['project_address'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Details of site indicating location and address with expected load and use of
                                electricity or biogas for thermal applications</td>
                            <th>{{$consumer['applications_details'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Capacity of biogas plant (cubic meter per day/per hour)</td>
                            <th>{{$consumer['capacity'] ?? ''}}</th>
                        </tr>

                        <tr>
                            <td>Mention details of cattles</td>
                            <th>Adult: {{$consumer['cattles_details']['no_adult'] ?? ''}}<br>
                                Age: {{$consumer['cattles_details']['age'] ?? ''}}<br>
                                Weight: {{$consumer['cattles_details']['weight'] ?? ''}}
                            </th>
                        </tr>
                        <tr>
                            <td>Any other source of waste (goats, pigs, poultry diary effluent, food, kitchen, Agro/
                                Food processing waste etc.)</td>
                            <th>{{$consumer['other_sources']}}</th>
                        </tr>

                        <tr>
                            <td>Name of manufacturer/supplier and cost of 100% biogas engines, DG-Genset and associated
                                control panel etc')</td>
                            <th>{{$consumer['manufacturer_name'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Required daily demand /power in KWh/day')</td>
                            <th>{{$consumer['required_daily_power'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Required amount of biogas generation daily( in cubic metre) including cooking/
                                heating/cooling etc.(Kcal requirement per day for thermal energy applications)</td>
                            <th>{{$consumer['biogas_generation'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>No. of biogas plants units with capacity of each cubic metre proposed</td>
                            <th>{{$consumer['no_of_plants'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Estimated actual cost worked out by concerned user agency /manufacturer and verified by
                                concerned SND / SNA / KVIC /BDTC etc</td>
                            <th>{{$consumer['actual_cost'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Proposed operational hours per day entirely based on Biogas (100% biogas utilization
                                basis)</td>
                            <th>{{$consumer['operational_hours'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Total estimated project cost (in Rs.)</td>
                            <th>{{$consumer['project_cost'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td>Amount of CFA worked out as per the approved rates and norms of scheme of BPGTP (in Rs.)
                            </td>
                            <th>{{$consumer['amount_of_cfa'] ?? ''}}</th>
                        </tr>
                        <tr>
                            <td> Upload Undertaking on Non- Judical Stamp/e - Stamp
                                paper</td>
                            <th><a href="{{URL::to($docBaseUrl.$consumer['undertaking'])}}" target="_blank">View</a>
                            </th>
                        </tr>
                         <tr>
                            <td>Land Document </td>
                            <th><a href="{{URL::to($docBaseUrl.$consumer['land_document'])}}" target="_blank">View</a></th>
                        </tr>
                         <tr>
                            <td>Plant Layout </td>
                            <th><a href="{{URL::to($docBaseUrl.$consumer['plant_layout'])}}" target="_blank">View</a></th>
                        </tr>
                         <tr>
                            <td>Bank Manadate Form </td>
                            <th><a href="{{URL::to($docBaseUrl.$consumer['bank_manadate_form'])}}" target="_blank">View</a></th>
                        </tr>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- </div>
</div> -->
@endsection
<!-- @section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
@endsection -->