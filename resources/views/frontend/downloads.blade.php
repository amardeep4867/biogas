@extends('layouts.masters.home')
@section('content')
<div class="container-fluid px-5">
    <div class="box box-primary frontPagesBox">
        <section class="download_section pt-5 pb-5">
            <div class="container-fluid " style="padding:0">
                <div class="row">
                    <div id="accordion_downlod" class="comn_acrdn_stng">
                        <div class="accordion_downlod">
                            <div class="card">
                                <div class="card-header">
                                    <a class="btn" data-bs-toggle="collapse" href="#collapseOne_downlod">
                                        <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>BDTC
                                    </a>
                                </div>
                                <div id="collapseOne_downlod" class="collapse show" data-bs-parent="#accordion_downlod">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/BDTC/Model Syllabus for Biogas Trainings under MNRE Biogas Programme.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Model Syllabus for Biogas Trainings under MNRE Biogas Programme</p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <a class="collapsed btn" data-bs-toggle="collapse" href="#collapseThree_downlod">
                                        <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> State Implementing Agencies
                                    </a>
                                </div>
                                <div id="collapseThree_downlod" class="collapse" data-bs-parent="#accordion_downlod">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/SNA/Claim Proforma for submission with respect to MNRE CFA only, for settlement of accounts under biogas programme (1 m3 to 25 m3).docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Claim Proforma for submission with respect to MNRE CFA only, for settlement of accounts under biogas programme (1 m3 to 25 m3)</p>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/SNA/Completion Certificate of Biogas Plant.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Completion Certificate of Biogas Plant</p>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/SNA/Monthly Progress Report.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Monthly Progress Report</p>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/SNA/Statement of Expenditure (SoE).docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Statement of Expenditure (SoE)</p>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/SNA/Year-wise detail of small biogas plants (1 to 25M3) supported by MNRE to be displayed on the websites of the respective PIA.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Year-wise detail of small biogas plants (1 to 25M3) supported by MNRE to be displayed on the websites of the respective PIA</p>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <a class="collapsed btn" data-bs-toggle="collapse" href="#collapseFour_downlod">
                                        <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Beneficiary
                                    </a>
                                </div>
                                <div id="collapseFour_downlod" class="collapse" data-bs-parent="#accordion_downlod">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/Beneficiary/Application Form for installation of medium biogas plants.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Application Form for installation of medium biogas plants</p>
                                                    </a>
                                                </div>

                                            </div>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/Beneficiary/Biogas Consumer Interest Form for installation of small biogas plants.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Biogas Consumer Interest Form for installation of small biogas plants</p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- -->
                            <div class="card">
                                <div class="card-header">
                                    <a class="collapsed btn" data-bs-toggle="collapse" href="#collapseThree_downlod4">
                                        <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i>  Inspector

                                    </a>
                                </div>
                                <div id="collapseThree_downlod4" class="collapse" data-bs-parent="#accordion_downlod">
                                    <div class="card-body">
                                        <div class="row">
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                    <div class="col-xl-12 text-center file_download">
                                                        <a
                                                            href="{{url('public/annexures/Inspector/Commissioning Certificate of Biogas Project for biogas plant above 25 to 2500 M3.docx')}}">
                                                            <i class="fa-solid fa-download"></i>
                                                            <p>Commissioning Certificate of Biogas Project for biogas plant above 25 to 2500 M3</p>
                                                        </a>
                                                    </div>

                                                </div>
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/Inspector/Third Party Inspection Report After Completion & Commissioning of The Biogas Project (for biogas plant above 25 to 2500 M3).docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Third Party Inspection Report After Completion & Commissioning of The Biogas Project (for biogas plant above 25 to 2500 M3)</p>
                                                    </a>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                            <!-- -->
                            <div class="card">
                                <div class="card-header">
                                    <a class="collapsed btn" data-bs-toggle="collapse" href="#collapseThree_downlod5">
                                        <i class="fa-solid fa-plus"></i> <i class="fa-solid fa-minus"></i> Installer
                                    </a>
                                </div>
                                <div id="collapseThree_downlod5" class="collapse" data-bs-parent="#accordion_downlod">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/Installer/8 DAYS PERFORMANCE REPORT.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>8 Days Performance Report</p>
                                                    </a>
                                                </div>

                                            </div>
<div class="col-lg-3 col-md-4 col-sm-6 col-12">

                                                <div class="col-xl-12 text-center file_download">
                                                    <a
                                                        href="{{url('public/annexures/Installer/Performance Report.docx')}}">
                                                        <i class="fa-solid fa-download"></i>
                                                        <p>Performance Report</p>
                                                    </a>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
       

    </div>

</div>

@endsection