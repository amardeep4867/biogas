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
                                                <input type="radio" name="radio" id="">New Application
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
                                                <input type="text" name="" placeholder="Name of Manufacturer" id=""
                                                    class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <div class="col-md-3">
                                                    <label for="">Upload Logo</label>

                                                </div>
                                                <div class="col-md-9">
                                                    <input class="form-control" type="file" id="formFile">
                                                    <!-- <input type="file" name="" id="" class="form-control"> -->
                                                </div>
                                            </div>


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
                                            <div class="col-md-6">
                                                <input type="text" name="" placeholder="Manufacturer Brand Name" id=""
                                                    class="form-control">

                                            </div>
                                            <div class="col-md-6">
                                                <div class="col-md-3">
                                                    <label for="">Upload Logo</label>

                                                </div>

                                                <div class="col-md-9">
                                                    <input type="file" name="" id="" class="form-control">
                                                </div>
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
                                        <textarea name="" id="" cols="30" rows="5" class="form-control"
                                            placeholder="Registered Office Address of the Manufacturer"></textarea>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="phone">Phone:</label>
                                                <input type="number" name="phone" id="phone"
                                                    placeholder="Contact Number" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="email">Email:</label>
                                                <input type="email" name="email" id="email" class="form-control">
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
                                        <textarea name="" id="" cols="30" rows="5" class="form-control"></textarea>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="phone">Phone:</label>
                                                <input type="number" name="phone" id="phone" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email">Email:</label>
                                                <input type="email" name="email" id="email" class="form-control">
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
                                        <textarea name="" id="" cols="30" rows="5" class="form-control"></textarea>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="phone">Phone:</label>
                                                <input type="number" name="phone" id="phone" class="form-control">
                                            </div>
                                            <div class="col-md-6"><label for="email">Email:</label>
                                                <input type="email" name="email" id="email" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Latitude:</label>
                                                <input type="text" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="Longitude">Longitude:</label>
                                                <input type="text" name="" id="" class="form-control">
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
                                                <input type="number" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">No. of Manufacturing plant out of India:</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>
                                        </div>
                                        <label for="phone">Provide details as per annexure 6 </label>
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
                                                <input type="text" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Designation:</label>
                                                <input type="text" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Phone No:</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">E-mail:</label>
                                                <input type="email" name="" id="" class="form-control">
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
                                                <input type="text" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Designation:</label>
                                                <input type="text" name="" id="" class="form-control">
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
                                                        <td> <input type="text"></td>
                                                        <td> <input type="text"></td>
                                                        <td> <input type="text"></td>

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
                                                <input type="text" name="" id="" class="form-control">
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
                                                <input type="radio" name="" id="">
                                                <label for="">No</label>
                                                <input type="radio" name="" id="">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="">If Yes,</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">No. of Main PV Model Enlisted:</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Total PV Module Manufacturing Capacity (MW/year):</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-12">
                                                <label for="">ALMM Enlistment Validity: </label>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">From</label>
                                                <input type="text" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">to</label>
                                                <input type="text" name="" id="" class="form-control">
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
                                                <input type="number" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Inspection Fees:</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Total Amount Paid:</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>


                                            <div class="col-md-6">
                                                <label for="">Payment Date:</label>
                                                <input type="date" name="" id="" class="form-control">
                                            </div>
                                            <div style="clear:both"></div>
                                            <div class="col-md-6">
                                                <label for="">UTR/reference No:</label>
                                                <input type="text" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">

                                                <label for="">Mode of Payment:</label>

                                                <select name="" class="form-control" id="">
                                                    <option value="">payment mode</option>
                                                    <option value="">Online</option>
                                                    <option value="">offline</option>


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
                                                <input type="text" name="" id="" class="form-control">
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
                                                <label for="">Upload Logo</label>

                                            </div>
                                            <div class="col-md-8">
                                                <input type="file" name="" id="" class="form-control">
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
                                                <input type="text" name="" id="" class="form-control">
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
                                                <input type="text" name="" id="" class="form-control">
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
                                                <input type="text" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Designation:</label>
                                                <input type="text" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">Phone No:</label>
                                                <input type="number" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="">E-mail:</label>
                                                <input type="email" name="" id="" class="form-control">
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
                                                        <td> <input type="text"></td>
                                                        <td> <input type="text"></td>
                                                        <td> <input type="text"></td>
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
                                            <input type="text" name="" id="" class="form-control">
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
                                                <input type="date" name="" id="" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="">Agreement Expiry Date:</label>
                                                <input type="date" name="" id="" class="form-control">
                                            </div>

                                            <div class="col-md-4">
                                                <label for="">Duration of Agreement:</label>
                                                <input type="date" name="" id="" class="form-control">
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
                                    <td> <input type="text"></td>
                                    <td colspan="3"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td colspan="2"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td colspan="2"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td colspan="2"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td colspan="3"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td colspan="3"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td colspan="3"> <input type="text"></td>
                                    <td> <input type="text"></td>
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
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
                                    <td> <input type="text"></td>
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