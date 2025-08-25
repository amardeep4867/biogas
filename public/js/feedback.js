// jQuery.validator.addMethod("specialChrs", function (element, value) {
//             return new RegExp('^[a-zA-Z0-9 ]+$').test(value)
//         }, "Special Characters not permitted");

$("#feedbackForm").validate({    
     rules: {    
    name: {required: true},
    contact_no:{required:true,minlength:10, maxlength:10,digit: true},
    email:{required:true,email:true},
    type: {required: true},
    message: {required: true},
    },
    messages: {
    name: {required: "Please enter Name"}, 
    contact_no: {required: "Please enter contact number",digit:"only numeric digit is allow"},
    email: {required: "Please enter email id",email:"please enter correct email address"},
    type: {required: "Please select biogas plant type"},
    message: {required: "Please enter message"},
     },
    submitHandler: function(form) {
      submit();
    }
    });
