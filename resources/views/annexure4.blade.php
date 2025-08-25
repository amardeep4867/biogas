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
                        <h3 class="card-title text-center">Village, District and Year-wise and beneficiary-wise detail
                            of beneficiaries of the family type/ Small biogas plants to be displayed on the websites of
                            the respective PIAa and other concerned organizations and for putting on Notice Boards of
                            concerned Village Panchayat/Gram Panchayat.</h3>
                    </div>
                    <div class="card-body table-responsive" style="background-color:#ccc;">
                        <p>
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <table class="table table-bordered">


                                <tr>
                                    <th>1</th>
                                    <td width="30%"> <strong>Name of State/UT:</strong> </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Name of State/UT" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>2</th>
                                    <td width="30%"> <strong>Name of the SND/ KVIC of the State:</strong> </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="date" name="" placeholder=" Name of SND/ KVIC State" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>3</th>
                                    <td width="30%"> <strong>Block/Taluka:</strong> </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Block/Taluka" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>4</th>
                                    <td width="30%"> <strong>District:</strong>
                                    </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="date" name="" placeholder="District" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>5</th>
                                    <td width="30%"> <strong>Report on website for the year:</strong> </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Physical Achievement" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>6</th>
                                    <td width="30%"> <strong>Total nos. Biogas Plants reported as complete in all
                                            respect:</strong> </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Physical Achievement" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>7</th>
                                    <td width="30%"> <strong>Date of putting the list on web-site:</strong> </td>
                                    <th colspan="13">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input type="text" name="" placeholder="Physical Achievement" id=""
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <tr>
                                    <th width="6%">8</th>
                                    <th colspan="13">Particulars of the beneficiaries viz:</th>
                                </tr>
                                <tr class="bg-gray">
                                    <th>S.No</th>
                                    <th>Name/ Father’s name/ Husband’s name of beneficiary</th>
                                    <th>Full address (village, block, district and state and contact number of
                                        beneficiary)</th>
                                    <th>Category of the beneficiary, General/ SC/ST/ Others</th>
                                    <th>Nos. of family members</th>
                                    <th>Nos. of cattles owned</th>
                                    <th>Size and Model of biogas plant and unique identification mark/ code number of
                                        the biogas plant</th>
                                    <th rowspan="2">Date of commissioning of biogas plant</th>
                                    <th colspan="2">Amount of subsidy paid (in Rs.)</th>
                                    <th>Date and amount of subsidy disbursed through DBT </th>
                                    <th>name and address of registered Turn Key Agency/ Worker/ RET & mobile number</th>
                                    <th>Name of the Plant work supervising Officials of the SND/ SNA/ KVIC who also
                                        verified the completion of biogas plant for signing the Completion Certificate
                                    </th>
                                    <th>Whether ISI marked biogas stove provided. Yes/No</th>
                                    <th>Photograph of the real beneficiary with the commissioned biogas plant (three
                                        photos of three different stages of construction & commissioning to be kept in
                                        the record along with Geo-tagging of Biogas Plant </th>
                                </tr>


                                <tr>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>

                                    <td><input type="text"></td>

                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>
                                    <td><input type="text"></td>

                                </tr>


                                <!-- <tr>
                                    <td colspan="3"><br><br></td>
                                </tr> -->
                                <tr>
                                    <td colspan="15"><br><br><br><br><br></td>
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