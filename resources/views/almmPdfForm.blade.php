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
                        <h3 class="card-title text-center">Application Format to apply for inclusion of Solar
                            Photovoltaic (PV) Module Model(s) in the List
                            of “Approved Models and Manufacturers of Solar Photovoltaic Modules (ALMM)”
                        </h3>

                    </div>
                    <div class="card-body table-responsive" style="background-color:#ccc;">
                        <p>
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <a href="{{ route('almmPdf',['download'=>'pdf']) }}">Download PDF</a>

                            <table class="table table-bordered">
                                <tr>
                                    <th width="6%">1.0</th>
                                    <th colspan="2">Details of Solar Photovoltaic (PV) Module Manufacturer</th>
                                </tr>
                                <tr>
                                    <th>1.1</th>
                                    <th colspan="2">
                                        Type of Application (Tick only one)<br><br>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <input type="radio" name="radio" id="" checked>New Application
                                            </div>
                                            <div class="col-md-4">
                                                <input type="radio" name="radio" id="">PV Model Addition at
                                                the existing manufacturing facility<br>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="radio" name="radio" id="">Application for new
                                                manufacturing facility<br>
                                            </div>
                                            <hr>
                                            <div class="col-md-4">
                                                <input type="radio" name="radio" id="">Renewal<br>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="radio" name="radio" id="">Co-ALMM<br>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>1.2</th>
                                    <td width="30%"> <strong>Name of Manufacturer</strong> <br>
                                        <small> <i>(Attach a copy of certificate of Incorporation issued by Registrar of
                                                Companies and Mark it as attachment 1)</i> </small>
                                    </td>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-6">
                                                SKD Private Ltd.
                                            </div>
                                            <!-- <div class="col-md-6">
                                                <div class="col-md-3">
                                                    <label for="">Upload Logo</label>

                                                </div>
                                                <div class="col-md-9">
                                                    <input class="form-control" type="file" id="formFile">
                                                    <input type="file" name="" id="" class="form-control">
                                                </div>
                                            </div> -->


                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>1.3</th>
                                    <td width="30%"> <strong>Manufacturer Brand Name & Logo</strong> <br>
                                        <small> <i>(In case of Co-ALMM, don’t fill this)</i> </small>
                                    </td>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-4">
                                                SKD Private Ltd.

                                            </div>
                                            <!-- <div class="col-md-6">
                                                <div class="col-md-3">
                                                    <label for="">Upload Logo</label>

                                                </div>
                                                   </div> -->
                                            <div class="col-md-8">
                                                <img src="data:image/png;base64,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"
                                                    data-deferred="1" class="rg_i Q4LuWd" jsname="Q4LuWd" width="283"
                                                    height="178"
                                                    alt="Free Logo Design, Professional &amp; Custom Company Logos"
                                                    data-iml="788.0999999977648" data-atf="true">
                                            </div>

                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>1.4</th>
                                    <td width="30%"> <strong>Registered Office Address of the
                                            Manufacturer
                                        </strong> <br>

                                    </td>
                                    <th>
                                        <label for="">Address:</label>
                                        Ministry of New and Renewable Energy ,CGO Complex, Lodhi Road, New Delhi, 110003
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="phone">Phone:</label>
                                                8889586458
                                            </div>

                                            <div class="col-md-6">
                                                <label for="email">Email:</label>
                                                almm@gov.in
                                            </div>
                                        </div>

                                    </th>
                                </tr>

                                <tr>
                                    <th>1.5</th>
                                    <td width="30%"> <strong>Communication Address of the
                                            Manufacturer</strong> <br>

                                    </td>
                                    <th>
                                        <label for="">Address:</label>
                                        Ministry of New and Renewable Energy ,CGO Complex, Gate no. 2,Lodhi Road, New
                                        Delhi, 110003
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="phone">Phone:</label>
                                                9889586458
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email">Email:</label>
                                                manufacture@gov.in
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>1.6</th>
                                    <td width="30%"> <strong>Location/Address of Manufacturing Plant including
                                            Latitude/Longitude for the current application</strong> <br>
                                    </td>
                                    <th>
                                        NIC,CGO Complex, Gate no. 2,Lodhi Road, New
                                        Delhi, 110003
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="phone">Phone:</label>
                                                9856857456
                                            </div>
                                            <div class="col-md-6"><label for="email">Email:</label>
                                                plant@gov.in
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Latitude:</label>
                                                7.12
                                            </div>
                                            <div class="col-md-6">
                                                <label for="Longitude">Longitude:</label>
                                                4.9
                                            </div>
                                        </div>
                                    </th>
                                </tr>

                                <tr>
                                    <th>1.7</th>
                                    <td width="30%"> <strong>Details of all Manufacturing Plant
                                            under same Brand/Company name
                                        </strong> <br>
                                        <small> <i>(In case of Co-ALMM, don’t fill this)</i> </small>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">No. of Manufacturing plant in India:</label>
                                                200
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">No. of Manufacturing plant out of India:</label>
                                                150
                                            </div>
                                        </div>
                                        <label for="">Provide details as per annexure 6 </label>
                                    </td>

                                </tr>
                                <tr>
                                    <th>1.8</th>
                                    <td width="30%"> <strong>Contact Person
                                        </strong> <br>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">Name:</label>
                                                Rajendra Singh
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Designation:</label>
                                                DG
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Phone No:</label>
                                                9594669210
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">E-mail:</label>
                                                rajendrasingh@gmail.com
                                            </div>

                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <th>1.9</th>
                                    <td width="30%"> <strong>Authorized signatory details</strong> <br></td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">Name:</label>
                                                Arun Rathi
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Designation:</label>
                                                CEO
                                            </div>

                                        </div>
                                    </td>

                                </tr>
                                </tr>
                                <tr>
                                    <th>1.10</th>
                                    <td width="30%"> <strong>No. of Main PV Model Applied</strong> <br>

                                        <small> <i>
                                                <label for="phone">Note:</label>
                                                (Attach a copy of certificate of Incorporation issued by Registrar of
                                                Companies and Mark it as attachment 1)</i> </small>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for=""><strong>Total No. of Main PV Models
                                                        Applied: </strong></label>
                                            </div>
                                            <div class="col-md-12">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Technology</th>
                                                        <th>No. of Main PV Models Applied</th>
                                                        <th>Highest Pmax (in Wp)</th>

                                                    </tr>
                                                    <?php
                                                             for($h=1; $h<=3; ++$h){ ?>
                                                    <tr>
                                                        <td><?php echo $h; ?></td>
                                                        <td>XYZ</td>
                                                        <td><?php echo rand(50,70) ; ?></td>
                                                        <td><?php echo rand(1.5,10.0) ."". "bar g"; ?></td>

                                                    </tr>
                                                    <?php  }   ?>

                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>1.11</th>
                                    <td width="30%"> <strong>Total PV Manufacturing Capacity (in MW/year)</strong>
                                        <br><br>
                                        <i>Formula for calculating PV model Manufacturing Capacity:</i><br>
                                        <br>
                                        <small> <i>
                                                <u><span
                                                        style="margin-top: 0px; position: absolute; margin-left: -9px;font-size: 18px;">(</span>No.
                                                    of Cells Processed in an Hour</u><br>
                                                <span style="margin-left: 15px;">No.of cells in highest Wp PV
                                                    model</span> <br>
                                                x Wattage of Highest Wp PV Model x
                                                24 x 350 x 0.9)

                                            </i> </small>
                                    </td>
                                    <th>

                                        <div class="row">
                                            <div class="col-md-12">
                                                9,010
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>1.12</th>
                                    <td width="30%"> <strong>Whether Already Enlisted in ALMM</strong> <br></td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">Yes</label>
                                                <input type="radio" name="" id="" checked>
                                                <label for="">No</label>
                                                <input type="radio" name="" id="">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="">If Yes,</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">No. of Main PV Model Enlisted:</label>
                                                50
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Total PV Module Manufacturing Capacity (MW/year):</label>
                                                2500
                                            </div>
                                            <div class="col-md-12">
                                                <label for="">ALMM Enlistment Validity: </label>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">From:</label>
                                                5/20/2022
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">to:</label>
                                                7/20/2022
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>1.13</th>
                                    <td width="30%"> <strong>Details of Payment of Fee</strong>
                                        <br><br><br><br><br>
                                        <small> <i>Attach Payment Proof as attachment No. 2</i> </small>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">Application Fees:</label>
                                                1500
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Inspection Fees:</label>
                                                500
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Total Amount Paid:</label>
                                                2000
                                            </div>


                                            <div class="col-md-6">
                                                <label for="">Payment Date:</label>
                                                5/20/2022
                                            </div>
                                            <div style="clear:both"></div>
                                            <div class="col-md-6">
                                                <label for="">UTR/reference No:</label>
                                                <?php echo rand(20,100) ."ab". "XY";?>
                                            </div>
                                            <div class="col-md-6">

                                                <label for="">Mode of Payment:</label>
                                                Online



                                            </div>
                                        </div>
                                    </td>

                                </tr>

                                <tr>
                                    <th>2.0</th>
                                    <th colspan="2">
                                        Co-ALMM
                                    </th>
                                </tr>
                                <tr>
                                    <th>2.1</th>
                                    <td width="30%"> <strong>Name of company with whom Co-ALMM is applied</strong> <br>
                                    </td>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-12">
                                                National Institute of Science Education and Research
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>2.2</th>
                                    <td width="30%"> <strong>Brand Name with Logo</strong> <br></td>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="">NISER</label>
                                            </div>
                                            <div class="col-md-8">
                                                <a href="/wiki/File:National_Institute_of_Science_Education_and_Research.svg"
                                                    class="image"><img
                                                        alt="National Institute of Science Education and Research.svg"
                                                        src="//upload.wikimedia.org/wikipedia/en/thumb/5/54/National_Institute_of_Science_Education_and_Research.svg/220px-National_Institute_of_Science_Education_and_Research.svg.png"
                                                        decoding="async" width="220" height="226"
                                                        srcset="//upload.wikimedia.org/wikipedia/en/thumb/5/54/National_Institute_of_Science_Education_and_Research.svg/330px-National_Institute_of_Science_Education_and_Research.svg.png 1.5x, //upload.wikimedia.org/wikipedia/en/thumb/5/54/National_Institute_of_Science_Education_and_Research.svg/440px-National_Institute_of_Science_Education_and_Research.svg.png 2x"
                                                        data-file-width="311" data-file-height="320"></a>
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>2.3</th>
                                    <td width="30%"> <strong>Registered Office Address of company with whom Co-ALMM is
                                            applied</strong> <br>
                                    </td>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-12">
                                                Tehsildar Office, Khurda, Pipli, Near, Jatni, Odisha 752050
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>2.5</th>
                                    <td width="30%"> <strong>Communication Address of company with whom Co-ALMM is
                                            applied</strong> <br>
                                    </td>
                                    <th>
                                        <div class="row">
                                            <div class="col-md-12">
                                                Tehsildar Office, Khurda, Pipli, Near, Jatni, Odisha 752050
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>2.6</th>
                                    <td width="30%"> <strong>Contact Person of the company with whom Co-ALMM is applied
                                            with contact details</strong> <br>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">Name:</label>
                                                Rajesh Verma
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Designation:</label>
                                                DIVISION DIRECTOR
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Phone No:</label>
                                                7778595645
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">E-mail:</label>
                                                raj@gmail.com
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th>2.7</th>
                                    <td width="30%"> <strong>No. of Main PV Models Applied</strong> <br>

                                        <small> <i>
                                                <label for="">Note:</label> All models should be should be
                                                registered with BIS</i> </small>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for=""><strong>Total No. of Main PV Models
                                                        Applied: </strong></label>
                                            </div>
                                            <div class="col-md-12">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Technology</th>
                                                        <th>No. of Main PV Models Applied</th>
                                                        <th>Highest Pmax (in Wp)</th>

                                                    </tr>
                                                    <?php
                                                         for($i=1; $i<=3; ++$i){ ?>

                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td>ABC</td>
                                                        <td><?php echo rand(15,100) ; ?></td>
                                                        <td><?php echo rand(1.5,10.0) ."". "bar g"; ?></td>
                                                    </tr>
                                                    <?php  } ?>
                                                </table>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <th>2.8</th>
                                <td width="30%"> <strong>PV Manufacturing Capacity under Co-ALMM agreement (in
                                        MW/Year)</strong> <br>
                                </td>
                                <th>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <?php echo rand(20,50) ; ?>
                                        </div>
                                    </div>
                                </th>
                                </tr>
                                <tr>
                                    <th>2.9</th>
                                    <td width="30%"> <strong>Duration of Agreement with company with whom Co-ALMM is
                                            applied</strong> <br><br>
                                        <strong>(Agreement copy to be enclosed with the application)</strong>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="">Date of Agreement:</label>
                                                05/20/2022
                                            </div>
                                            <div class="col-md-4">
                                                <label for="">Agreement Expiry Date:</label>
                                                08/28/2022
                                            </div>

                                            <div class="col-md-4">
                                                <label for="">Duration of Agreement:</label>
                                                02/08/2023
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td colspan="3"><br><br><br><br></td>
                                </tr>

                            </table>




                            <!-- second table -->

                            <table class="table table-bordered">
                                <tr>
                                    <th width="6%">6.0</th>
                                    <th colspan="6">Module Production, Sale and Purchase Data
                                        <h3 style="float: right;">(Annexure 5)</h3>
                                    </th>
                                </tr>
                                <tr>
                                    <th width="6%">6.1</th>
                                    <th colspan="6">PV Module Production Data in MW for last 3 financial year</th>
                                </tr>

                                <tr>
                                    <th colspan="7">
                                        <center>Actual PV Module Production Data (in MW) </center>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Month</th>
                                    <th>Current Financial Year (20__-__)</th>
                                    <th colspan="3">Last Financial Year (20__-__)</th>
                                    <th>Last to Last Financial Year (20__-__)</th>

                                </tr>

                                <?php
                                    for($m=1; $m<=12; ++$m){ ?>
                                <!-- //echo date('F', mktime(0, 0, 0, $m, 1)).'<br>'; -->
                                <tr>
                                    <td><?php echo $m; ?></td>
                                    <td><?php echo date('F', mktime(0, 0, 0, $m, 1)); ?></td>
                                    <td><?php echo rand(25,256); ?></td>
                                    <td colspan="3"><?php echo rand(456,8659); ?></td>
                                    <td><?php echo rand(985,10000); ?></td>
                                </tr>
                                <?php  }
                                ?>
                                <tr>
                                    <th colspan="2">Total( in MW)</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>

                                </tr>


                                <tr>
                                    <th width="6%">6.2</th>
                                    <th colspan="6">PV Module Sales Data for last 3 financial year</th>
                                </tr>
                                <tr>
                                    <th>Sr. No</th>
                                    <th>Month</th>
                                    <th>Total Module Sales (in MW)</th>
                                    <th>Module Sales Amount (in Rs)</th>
                                    <th colspan="2">EPC and Other Sales Amount (in Rs)</th>
                                    <th>Total Sales Amount (Rs)</th>
                                </tr>
                                <tr>
                                    <th colspan="7">Current Financial Year (20….. - ……)</th>
                                </tr>
                                <?php
                                    for($a=1; $a<=12; ++$a){ ?>

                                <tr>
                                    <td> <?php echo $a;?></td>
                                    <td> <?php echo date('F', mktime(0, 0, 0, $a, 1));?></td>
                                    <td><?php echo rand(60,900); ?></td>
                                    <td><?php echo rand(26,2568); ?></td>
                                    <td colspan="2"><?php echo rand(2025,7895); ?></td>
                                    <td><?php echo rand(4521,8574); ?></td>
                                </tr>
                                <?php }?>
                                <tr>
                                    <th colspan="2">Total</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>


                                </tr>
                                <tr>
                                    <th colspan="7">Last Financial Year (20….. - ……)</th>
                                </tr>

                                <?php
                                    for($b=1; $b<=12; ++$b){ ?>

                                <tr>
                                    <td> <?php echo $b;?></td>
                                    <td> <?php echo date('F', mktime(0, 0, 0, $b, 1));?></td>
                                    <td><?php echo rand(20,985); ?></td>
                                    <td><?php echo rand(95,895); ?></td>
                                    <td colspan="2"><?php echo rand(1000,5896); ?></td>
                                    <td><?php echo rand(6000,9999); ?></td>
                                </tr>
                                <?php }?>
                                <tr>
                                    <th colspan="2">Total</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>


                                </tr>

                                <tr>
                                    <th colspan="7">Last to Last Financial Year (20….. - ……)</th>
                                </tr>

                                <?php
                                    for($c=1; $c<=12; ++$c){ ?>

                                <tr>
                                    <td> <?php echo $c;?></td>
                                    <td> <?php echo date('F', mktime(0, 0, 0, $c, 1));?></td>
                                    <td><?php echo rand(256,256); ?></td>
                                    <td><?php echo rand(65,2568); ?></td>
                                    <td colspan="2"><?php echo rand(234,897); ?></td>
                                    <td><?php echo rand(1111,9999); ?></td>
                                </tr>
                                <?php }?>
                                <tr>
                                    <th colspan="2">Total</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>


                                </tr>

                                <tr>
                                    <th width="6%">6.3</th>
                                    <th colspan="6">Raw Material Purchase Data for last 3 financial year</th>
                                </tr>

                                <tr>
                                    <th>Sr.No</th>
                                    <th>Month</th>
                                    <th>Raw Material Purchase for Module Amount (Rs)</th>
                                    <th colspan="3">Other Raw Material Purchase Amount (Rs)</th>
                                    <th>Total Purchase Amount (Rs)</th>

                                </tr>

                                <?php
                                    for($d=1; $d<=12; ++$d){ ?>

                                <tr>
                                    <td><?php echo $d; ?></td>
                                    <td><?php echo date('F', mktime(0, 0, 0, $d, 1)); ?></td>
                                    <td><?php echo rand(134,265); ?></td>
                                    <td colspan="3"><?php echo rand(632,2765); ?></td>
                                    <td><?php echo rand(2547,8889); ?></td>
                                </tr>
                                <?php  }
                                ?>
                                <tr>
                                    <th colspan="2">Total( in MW)</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <th colspan="7">Last Financial Year (20….. - ……)</th>
                                </tr>
                                <?php
                                    for($e=1; $e<=12; ++$e){ ?>

                                <tr>
                                    <td><?php echo $e; ?></td>
                                    <td><?php echo date('F', mktime(0, 0, 0, $e, 1)); ?></td>
                                    <td><?php echo rand(37,865); ?></td>
                                    <td colspan="3"><?php echo rand(1134,7865); ?></td>
                                    <td><?php echo rand(9994,9999); ?></td>
                                </tr>
                                <?php  }
                                ?>
                                <tr>
                                    <th colspan="2">Total( in MW)</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>

                                </tr>


                                <tr>
                                    <th colspan="7">Last to Last Financial Year (20….. - ……)</th>
                                </tr>
                                <?php
                                    for($f=1; $f<=12; ++$f){ ?>

                                <tr>
                                    <td><?php echo $f; ?></td>
                                    <td><?php echo date('F', mktime(0, 0, 0, $f, 1)); ?></td>
                                    <td><?php echo rand(34,765); ?></td>
                                    <td colspan="3"><?php echo rand(4534,7645); ?></td>
                                    <td><?php echo rand(6644,99999); ?></td>
                                </tr>
                                <?php  }
                                ?>
                                <tr>
                                    <th colspan="2">Total( in MW)</th>
                                    <td></td>
                                    <td colspan="3"></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th colspan="7">Details of all Manufacturing Plant under same Brand/Company name
                                        <h3 style="float: right;">(Annexure 6)</h3>
                                    </th>
                                </tr>
                                <tr class="bg-gray">
                                    <th>S.No</th>
                                    <th>Name of Company</th>
                                    <th>Country</th>
                                    <th>Address</th>
                                    <th>Whether Enlisted in ALMM (Yes/No)</th>
                                    <th>No. of PV Models Enlisted in ALMM</th>
                                    <th>Enlisted/Rated PV Modules Manufacturing Capacity</th>
                                </tr>
                                <?php
                                    for($g=1; $g<=4; ++$g){ ?>

                                <tr>
                                    <td><?php echo $g; ?></td>
                                    <td>Groupon</td>
                                    <td> India</td>
                                    <td>N 3, GK Part I, N Block, Main Market, New Delhi IN, 110048</td>
                                    <td> Yes</td>
                                    <td><?php echo rand(40,50); ?></td>
                                    <td><?php echo rand(50,2000); ?></td>
                                </tr>
                                <?php  }
                                ?>
                                <tr>
                                    <td colspan="6"><br><br><br><br><br><br><br><br></td>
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