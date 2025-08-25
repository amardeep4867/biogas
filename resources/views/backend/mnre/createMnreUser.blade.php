 @extends('layouts.masters.backend')
@section('content')
@section('title', 'MNRE User')
<style type="text/css">.error{color: red;}</style>
<div class="col-md-12 main_table_form">
<div class="box box-primary">
    <div class="box-body">
         @include('layouts.partials.backend._flash')
        <form action="{{url('mnre/create-mnre-user')}}" id="userForm" method="POST">@csrf
            <div class="row">
                <div class="col-md-3">
                    <label>Name <span class="error">*</span></label>
                    <input type="text" class="form-control" required id="name"  name="name" value="{{old('name')??@$user['name']}}" placeholder="Please enter name" autocomplete="off" maxlength="100">
                    <div class="col-xl-12"><span class="text-danger">{{ $errors->first('name') }}</span></div>
                </div>
                <div class="col-md-3">
                    <label>Email <span class="error">*</span></label>
                    <input type="email" class="form-control email" required id="email" name="email" value="{{old('email')??@$user['email']}}" placeholder="Please enter email" autocomplete="off" maxlength="70">
                     <div class="col-xl-12"><span class="text-danger">{{ $errors->first('email') }}</span></div>
                </div>
                <div class="col-md-3">
                    <label>Password @if(!@$user['id'])<span class="error">*</span> @endif</label>
                    <input type="password" class="form-control passwordStrength" name="password" id="password" @if(!@$user['id']) required @endif value="" minlength="6" @if(@$user['id']) placeholder="Please enter password" @endif autocomplete="new-password" maxlength="70">
                     <div class="col-xl-12"><span class="text-danger">{{ $errors->first('password') }}</span></div>
                    <span style="color:red;font-style: italic;font-size:12px;">Password should be taken atleast 1 uppercase, atleast 1 lowercase, atleast 1 digit ,atleast 1 special characters</span>
                </div>
                <div class="col-md-3 pt-4">
                    <input type="hidden" name="id" value="{{@$user['id']}}">
                     <button type="submit" class="btn  btn-primary pull-right ml-5" id="submitBtn">Submit</button>
                   
                    <a href="{{url('mnre/mnre-user-list')}}" class="btn  btn-info pull-right">Back</a>
                </div>
            </div>
            
                
            
        </form>
    </div>
</div>
</div>
@php
Session::put('random_session_id1',time().rand('10000', '99999'));
Session::put('random_session_id2',rand());
@endphp
@endsection
@push('backend-js')

<script src="{{asset('public/js/crypto-js.min.js')}}"></script>
<script src="{{asset('public/js/aes.min.js')}}"></script>

<script>
$(document).ready(function(){
  $('#password').bind("cut copy paste",function(e) {
      e.preventDefault();
  });
});
</script>

<script>
  $(document).ready(function () {
    const maxLengths = {
        email: 100,
        name: 100,
        contact_person: 100,
        phone: 15,
        username: 30,
        website: 100,
        short_info: 150,
        address: 200 // Add your limit here
    };

    const patterns = {
        email: /^[a-zA-Z0-9._@-]+$/,
        name: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        contact_person: /^[a-zA-Z\s'-]*$/,                    // Letters, spaces, apostrophes, hyphens
        phone: /^[0-9+]*$/,                         // Digits and +
        username: /^[a-zA-Z0-9_-]*$/,               // Alphanumerics, underscores, hyphens
        website: /^[a-zA-Z0-9.:/?&=_-]*$/,          // Basic URL-safe characters
        short_info: /^[a-zA-Z0-9 .,;:()'"!?-]*$/,   // Common sentence punctuation
        address: /^[a-zA-Z0-9\s.,#:/()-]*$/         // Letters, digits, punctuation, space
    };

    const fields = ['email', 'name', 'contact_person', 'phone', 'username', 'website', 'short_info', 'address'];

    fields.forEach(function (field) {
        const $input = $('#' + field);
        const $errorEl = $('#' + field + '_error');

        // Keypress restriction
        $input.on('keypress', function (e) {
            const char = String.fromCharCode(e.which);
            if (!patterns[field].test(char)) {
                e.preventDefault();
            }
        });

        // Paste restriction
        $input.on('paste', function (e) {
            const pasteData = e.originalEvent.clipboardData.getData('text');
            if (!patterns[field].test(pasteData) || pasteData.length > maxLengths[field]) {
                e.preventDefault();
                if ($errorEl.length) {
                    $errorEl.text('Pasted content contains invalid characters or is too long.');
                }
            }
        });

        // Blur/change validation
        $input.on('blur change', function () {
            const val = $input.val().trim();
            if ($errorEl.length) $errorEl.text('');

            if (val.length > maxLengths[field]) {
                $errorEl.text('Input is too long.');
            } else if (!patterns[field].test(val)) {
                $errorEl.text('Invalid characters used.');
            }

            if (field === 'email') {
                const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!emailPattern.test(val)) {
                    $errorEl.text('Please enter a valid email address.');
                } else if (val.includes('..') || val.split('@').length !== 2) {
                    $errorEl.text('Invalid email format.');
                }
            }
        });
    });
});
</script>

<script type="text/javascript">
        document.querySelector('#userForm').addEventListener('submit', (e) => {
        e.preventDefault();
        var username= document.getElementById('name');
        var pwd = document.getElementById("password");
        var result = isValidPassword(username.value,pwd.value);
        if( result ){
        alert("Password should not contain the user name");
        $("#password").val('');      
        return false;
        }
        var pwd1 = {{Session::get('random_session_id2')}}+pwd.value+{{Session::get('random_session_id1')}};

        var key = CryptoJS.enc.Hex.parse("0123456789abcdef0123456789abcdef");
        var iv =  CryptoJS.enc.Hex.parse("abcdef9876543210abcdef9876543210");
     
        var encPwd = CryptoJS.AES.encrypt(pwd1, key, {iv,padding: CryptoJS.pad.ZeroPadding,});
   
        pwd.value = encPwd.toString();
        var loginForm = document.getElementById("userForm");
        loginForm.submit();

        // var key = CryptoJS.enc.Hex.parse("0123456789abcdef0123456789abcdef");
        // var iv =  CryptoJS.enc.Hex.parse("abcdef9876543210abcdef9876543210");
        // var encPwd = CryptoJS.AES.encrypt(pwd.value, key, {iv,padding: CryptoJS.pad.ZeroPadding,});
        // pwd.value = encPwd.toString();
        // var loginForm = document.getElementById("userForm");
        // loginForm.submit();
});
        
        

function isValidPassword(uname,pwd){
  var numConsecutiveChars = 2;
  var username = uname.trim().toLowerCase();
  var password = pwd.trim().toLowerCase();
  
  // first find all combinations that should not be found in password
  var invalidCombinations = [];
  for( var i = 0; i < username.length - numConsecutiveChars; i++ ){
    var curCombination = username[i] + username[i+1];
    invalidCombinations.push( curCombination );
  }//for
  
  // now check all invalidCombinations
  var invalid = false;
  for( var i = 0; i < invalidCombinations.length; i++ ){
    var curCombination = invalidCombinations[i];
    if( password.indexOf( curCombination ) !== -1 ){
      invalid = true;
      break;
    }
  }//for()

  return invalid;
  
  // if( invalid ){
  //   alert("Invalid password");
  // }else{
  //   alert("Valid password");
  // }
}
    </script>
@endpush
