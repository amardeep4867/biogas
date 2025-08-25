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
                                    <th width="30%">Name of PIA </th>
                                    <th colspan="5"></th>
                                </tr>
                                <tr>
                                    <th width="30%">Progress Report for the Month…</th>
                                    <th colspan="5"></th>
                                </tr>
                                <tr class="bg-gray">
                                    <th rowspan="2">Annual target allocated</th>
                                    <th>General</th>
                                    <th>SC</th>
                                    <th>ST</th>
                                    <th>Training</th>
                                    <th>Total</th>

                                </tr>
                                <tr class="bg-gray">

                                    <td>32</td>
                                    <td>45</td>
                                    <td>56</td>
                                    <td>56</td>
                                    <td>34</td>
                                </tr>
                                <tr>
                                    <td>No of Biogas plants installed</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>Cumulative biogas plant installed upto this month 2</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Nos. of Biogas plants connected with sanitary toilets</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>No of plant connected with biogas slurry filter unit</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Cumulative total Nos. of villages covered under the Scheme so far</td>
                                    <td colspan="4"></td>
                                    <td></td>
                                </tr>


                                <!-- <tr>
                                    <td colspan="3"><br><br></td>
                                </tr> -->
                                <tr>
                                    <td colspan="7"><br><br><br><br><br></td>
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