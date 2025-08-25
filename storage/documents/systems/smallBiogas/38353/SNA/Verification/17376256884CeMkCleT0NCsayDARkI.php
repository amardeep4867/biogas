<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 contactus">
                <!-- <p class="pull-left" style=" font-family: 'Montserrat', sans-serif;">Get connected with us on social networks</p> -->
                <h2>Contact Us</h2>
                <h4> {{$Contact_us->heading}}</h4>
                <p> <i class="fa fa-phone"></i> Ph No: {{$Contact_us->phone}}</p>
                <p> <i class="far fa-envelope"></i> Email ID: {{$Contact_us->email}}</p>
            </div>
            <div class="col-md-4 ">

                <div class="socialicons">
                    <h2>Social Links</h2>
                    <ul class="list-unstyled">
                        <li class="facebook"><a href="{{$Contact_us->facebook_link}}"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="instagram"><a href="{{$Contact_us->twitter_link}}"><i class="fab fa-instagram"></i></a></li>
                        <li class="twitter"><a href="{{$Contact_us->instagram_link}}"><i class="fab fa-twitter"></i></a></li>

                    </ul>
                    <span>
                        <button class="btn-danger" data-toggle="modal" data-target=".GetCertificateDetails">
                            Get Certified School Details 
                        </button>
                    </span>
                </div>
            </div>
           <div class="col-md-4 contactus">
                <!-- <p class="pull-left" style=" font-family: 'Montserrat', sans-serif;">Get connected with us on social networks</p> -->
                <h2> Technical Assistance</h2>
                <h4>Contact_us</h4>
                <p> <i class="fa fa-phone"></i> <b>Ph No: 8825256365</b></p>
                <p> <i class="far fa-envelope"></i> Email ID: nupursharma.id@gmail.com</p>
            </div>
        </div>
    </div>
</footer>



<div class="modal fade GetCertificateDetails" id="" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title text-white" id="exampleModalLabel2">Certified School Details </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <!-- <form action="{{url('rejectSchoolFields')}}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>"> -->
                <div class="modal-body">
                    <div class="form-group">
                        <label for="message-text" class="col-form-label" id="rejectLabel">Enter School Certificate Number:</label>
                        <input type="text" class="form-control" name="fieldName" id="certificate_number" />
                        <label for="message-text" class="col-form-label" id="result"></label>
                        <label for="message-text" class="col-form-label" id="result_link"></label>
                    </div>
                </div>
                <div class="modal-footer" style="text-align: center;justify-content:center;">
                    <center>
                        <input type="button" name="submit" id="getSchoolDetails" value="Verify Certificate Number" class="btn btn-success">
                    </center> 
                </div>
            <!-- </form> -->
        </div>
    </div>
</div>
<script>
    $("#getSchoolDetails").click(function () {
        var certificate_number = $('#certificate_number').val();
        var encrypted_certificate_number = btoa(certificate_number);
        console.log(encrypted_certificate_number);

        $.ajax({
            url: 'get_certificate_details/' + encrypted_certificate_number,
            type: "GET",
            dataType: "json",
            success: function (data) {
                console.log('success ');
                console.log(data);
                console.log(data.length);
                if(data.length == 0){
                    $('#result').text('Invalid Certificate Number !!!');
                    $('#result').css('color','red');
                    $('#result_link').html(''); 
                }else{
                    var html = data.certificate_number;
                    $('#result').text('Yes, '+data[0].certificate_number+' Certificate Number Is Exist');
                    $('#result').css('color','green');
                    var a = document.createElement('a'); 
                    var link = document.createTextNode("Get Certificate Details");
                    a.appendChild(link); 
                    a.title = "Get Certificate Details"; 
                    a.href = "get_school_certificate_details/"+btoa(data[0].school_id); 
                    a.target = "_blank"; 
                    $('#result_link').html(a); 
                }
            }
        });
    });
</script>

<section class="copyright text-center" style=" background: #0f3752; color: white; padding: 10px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <p>Copyright © 2021. All Rights Reserved - Jharkhand Education Project Council | Developed By IT-Scient</p>
                
            </div>
        </div>
    </div>
</section>