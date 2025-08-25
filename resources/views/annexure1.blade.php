@extends('layouts.masters.home')
@section('content')

<head>
    <script async="true" src="https://cdn.jsdelivr.net/npm/mathjax@2/MathJax.js?config=AM_CHTML"> </script>

</head>
<div class="content">

    <div class="container-fluid" style="width:80%;">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header border-0">
                        <p>
                        <h3 class="card-title text-center">PROFORMA FOR SUBMISSION OF CLAIMS WITH RESPECT TO MNRE FUNDS
                            ONLY, FOR SETTLEMENT OF ACCOUNTS UNDER NATIONAL BIOGAS PROGRAMME (1
                            <var>M</var><sup>3</sup> TO 25 <var>M</var><sup>3</sup>)
                        </h3>
                        </p>

                    </div>
                    <div class="card-body table-responsive" style="background-color:#ccc;">
                        <p>
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <table class="table table-bordered">


                                <tr>
                                    <th>1</th>
                                    <td width="30%"> <strong>Name and address of the State PIA</strong> </td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Name of PIA" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>2</th>
                                    <td width="30%"> <strong>Year of the implementation</strong> </td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="date" name="" placeholder="Year of implementation" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>3</th>
                                    <td width="30%"> <strong>Annual Physical target (Category-wise) :</strong> </td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Year of implementation" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>4</th>
                                    <td width="30%"> <strong>Reported achievements for: Q1/ Q2/Q3/Q4(Month) </strong>
                                    </td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="col-md-3">
                                                    <label for="">From :</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="date" name="" placeholder="Achievements Report" id=""
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="col-md-3">
                                                    <label for="">To :</label>
                                                </div>
                                                <div class="col-md-9">
                                                    <input type="date" name="" placeholder="Achievements Report" id=""
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>5</th>
                                    <td width="30%"> <strong>Physical Achievement (Actual category -wise) Nos. of plants
                                            commissioned size wise:</strong> </td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Physical Achievement" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th width="6%">6</th>
                                    <th colspan="8">Details of the Central Finance Assistance (CFA) claims:</th>
                                </tr>
                                <tr class="bg-gray">
                                    <th>S.No</th>
                                    <th colspan="3">Particulars</th>
                                    <th>Size ofthe Plant (in cub.Metre)</th>
                                    <th>No.of Plants actually installed</th>
                                    <th>Rate of CFA per plant (Rs.)</th>
                                    <th>CFA to be disbursed (Rs.)</th>
                                    <th>Remarks,if any</th>
                                </tr>


                                <tr>
                                    <td><strong>A.</strong> </td>
                                    <td colspan="3"> <strong>Central Subsidy</strong> </td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>

                                <tr>
                                    <td>1.</td>
                                    <td colspan="3"> <strong>Hilly/NER States / Islands </strong> /SCs/ STs Categories
                                        of all other
                                        states </td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td colspan="3"> All others States (General Category)</td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td><strong>B.</strong></td>
                                    <td colspan="3"> <strong>Additional Subsidy</strong> <br><br>
                                        (i) biogas plants if linked with sanitary toilets <br><br>
                                        (ii)Biogas Slurry Filter Unit as and when approved by MNRE</td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td colspan="3"><strong>Total Subsidy (A+B)</strong></td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th width="6%">7</th>
                                    <th colspan="8"> Details of claims of Turn-key Job Fee paid to TKWs / RETs/BMs etc.:
                                    </th>
                                </tr>
                                <tr class="bg-gray">

                                    <th colspan="5">Particulars of Biogas plant viz, model, type, size(s) and numbers in
                                        each size</th>
                                    <th>Size(s) of biogas plants set up actually on Turn-key basis</th>
                                    <th>Size-wise Nos. of Biogas plants commissioned</th>
                                    <th>Applicable rate of TK Fee per biogas plant (Rs.)</th>
                                    <th>Amount to be disbursed (In Rupees)</th>
                                </tr>
                                <tr>
                                    <td colspan="5"> Biogas plants involving brick masonry construction work for
                                        digester or gas holder or for both ( give the numbers of biogas plants installed
                                        size-wise) </td>
                                    <td>a). 1 M<sup>3</sup>. <br> b) 2-4 M<sup>3</sup> . <br> c) 6 M<sup>3</sup> <br>
                                        d)8-10 m<sup>3</sup> . <br> e)15 M<sup>3</sup>. <br> f) 20-25 M<sup>3</sup> .
                                    </td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td colspan="5">Total Turn –Key Job Charges </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th width="6%">8</th>
                                    <th colspan="8">Training Courses:</th>
                                </tr>
                                <tr class="bg-gray">
                                    <th>S.No</th>
                                    <th>Type of Training Course</th>
                                    <th>Target</th>
                                    <th>Achievement</th>
                                    <th>Venue of Training course</th>
                                    <th>Periodicity (Dates from--to--)</th>
                                    <th>Nos.of Trainees trained</th>
                                    <th>Nos. of plants constructed during training</th>
                                    <th>Actual Expenditure incurred(Rs.)</th>
                                </tr>


                                <tr>
                                    <td>(a)</td>
                                    <td>Construction-cum-Maintenance / Refresher Course (CMC)</td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="date"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td>(b)</td>
                                    <td>Turn –Key Workers Management Training course for TKW / RET /SHG / Biogas Mitra
                                        etc.</td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="date"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td>(c)</td>
                                    <td>Users Training Course(UTC)</td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="date"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td>(d)</td>
                                    <td>Staff Training Course </td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="date"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td>(e)</td>
                                    <td>Skill Development Courses of BDTCs or other Biogas centres authorized and
                                        approved by MNRE</td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="date"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>TOTAL</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th width="6%">9</th>
                                    <th colspan="8">Details of Administrative Charges (As per actual achievements at the
                                        end of FY ):</th>
                                </tr>
                                <tr>
                                    <th>(i)</th>
                                    <td width="30%">Physical achievements (With reference to CFA claims): </td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <input type="text" name="" placeholder="Achievements Report" id=""
                                                    class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="">Nos. of Biogas Plants</label>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>(ii)</th>
                                    <td width="30%">Total amount of Claims : Rs.</td>
                                    <th colspan="8">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Achievements Report" id=""
                                                    class="form-control">
                                                <label for="">(As per the range given in the Administrative
                                                    Sanction-cum-Guidelines).</label>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th width="6%">10</th>
                                    <th colspan="8">10. Claim for Incentive for saving fossil fuel by using biogas in
                                        100% biogas engine/Biogas generator sets for water pumping and for other small
                                        Farm Power/electricity needs-:</th>
                                </tr>
                                <tr class="bg-gray">
                                    <th>S.No</th>
                                    <th colspan="4">Category of the beneficiary</th>
                                    <th>Installed Actual Nos. of plants with 100% Biogas Engines/ Biogas Genset</th>
                                    <th>CFA/ Subsidy Rate (Rs.)</th>
                                    <th>Beneficiary’s share (in Rs.)</th>
                                    <th>Total eligible CFA (in Rs.)</th>

                                </tr>


                                <tr>
                                    <td>1.</td>
                                    <td colspan="4"> Biogas plant size up to 10 Cu. Met) With biogas engine/ gen set
                                        capacity </td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>

                                </tr>
                                tr>
                                <td>2.</td>
                                <td colspan="4"> Biogas plant size from 15 , 20 and 25 Cu. Met) With biogas engine/
                                    genset capacity</td>
                                <td> <input type="text"></td>
                                <td> <input type="text"></td>
                                <td> <input type="text"></td>
                                <td> <input type="text"></td>

                                </tr>
                                tr>
                                <td>3.</td>
                                <td colspan="4"> Expenditure incurred in actual</td>
                                <td> <input type="text"></td>
                                <td> <input type="text"></td>
                                <td> <input type="text"></td>
                                <td> <input type="text"></td>

                                </tr>
                                tr>
                                <td></td>
                                <td colspan="4">Total eligible claim (in Rs.)</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>

                                </tr>
                                <!-- <tr>
                                    <td colspan="3"><br><br></td>
                                </tr> -->
                                <tr>
                                    <td colspan="9"><br><br><br><br><br></td>
                                </tr>
                            </table>
                        </form>
                        </p>
                    </div>

                </div>
                <!-- /.card -->
            </div>

            <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>

@endsection