@extends('layouts.masters.home')
@section('content')
<section class="bio_login_section">
    <div class="container">
        <div class="row pt-5 pb-5">
            @include('layouts.partials.backend._flash')
            <div class="col-lg-1 col-md-1"></div>
            <div class="col-lg-10 col-md-10 biogas_login_form mt-5 mb-5">                
                <div class="row">
                    <div class="col-lg-7 col-md-6 left_blk">
                        <div class="user_pswrd_icn sandesh_app"><a href="{{url('sandeshapp')}}" target="_blank"><img src="{{ URL::asset('public/images/sandes_app_img.png') }}" class="img-fluid"></a></div>
                    </div>
                    <div class="col-lg-5 col-md-6 right_blk pt-4 pb-5">
                        
                        @if(session()->has('message'))
                        <div class="alert alert-danger">
                            {{ session()->get('message') }}
                        </div>
                        @endif
                        <h2 style="text-align: center;font-weight: 600;" class="login_rightsidespace">Beneficiary Login</h2>
                        <span id="msg" style="color:green"></span>
                      
                        <form id="formLogin" action="{{URL::to('/log-in')}}" method="POST" autocomplete="off">
                           
                            {{ csrf_field() }}
                            <div class="mb-4 mt-3">
                                <div class="input-group mb-3 input-group-lg">
                                    <input placeholder="Mobile number" type="number" id="number" name="contact_number"
                                        class="form-control" required autocomplete="off" min="0" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="10" value="{{old('contact_number')}}"  pattern="[1-9]{1}[0-9]{9}">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                </div>
                            </div>
                            
                            <div>
                @if(count($errors))
                <div class="alert alert-danger alert-validations text-center">
                    @foreach ($errors->all() as $error)
                    <span class="fs12">{{ $error }}</span><br>
                    @endforeach
                </div>
                @endif
            </div>

                   @if(!env('DEV_ENVIRONMENT'))
                            <div class="col-sm-12 p-0">
                                <div class="captcha login-captcha col-sm-12">
                                    <?php echo captcha_img('flat'); ?>
                                    <i id="refresh-captcha" class="fa fa-refresh pull-right captcha-refresh"
                                        aria-hidden="true"></i>
                                    <div class="clearfix"></div>
                                    <input type="text" id="captcha-input" class="form-control" name="captcha"
                                        placeholder="Captcha" required>
                                </div>
                            </div>
                            @else
                            <span class="req fs12 d-flex justify-content-center">Application is in DEV MODE, captcha disabled</span>
                            @endif          
                            <div class="d-grid">
                                <button type="submit" id="submitted"
                                    class="btn btn-success btn-lg">Send OTP</button>
                            </div>
                            <input type="hidden" name="user_type" value="BENEFICIARY">
                        </form>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-3"></div> -->
        </div>
    </div>
</section>
@endsection
@section('scripts')
<script src="{{asset('public/js/custom.js')}}"></script>
 <script type="text/javascript">
     $(function() {
    $('#refresh-captcha').click(function() {
      
        let captcha_array = $('.captcha > img').attr('src').split('?');
        let new_captcha = captcha_array[0] + '?' + makeid(8);
        $('.captcha > img').attr('src', new_captcha);
    });
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
 </script>
@endsection
@section('styles')
<style>
label.error {
    bottom: initial;
    right: 0px;
    top: 35px;
}
</style>
@endsection