
<script src="<?php echo e(URL::asset('public/assets/js/jquery.min.js')); ?>"></script>
 <script src="<?php echo e(URL::asset('public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
 <script src="<?php echo e(URL::asset('public/assets/js/slick.js')); ?>"></script>
 <script>
window.onscroll = function() {
    myFunction()
};

var navbar = document.getElementById("stick_nav");
var sticky = navbar.offsetTop;

function myFunction() {
    if (window.pageYOffset >= sticky) {
        navbar.classList.add("sticky")
    } else {
        navbar.classList.remove("sticky");
    }
}

$(document).ready(function() {
    $('.customer-logos').slick({
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 1500,
        arrows: true,
        dots: false,
        pauseOnHover: true,
        responsive: [{
            breakpoint: 1024,
            settings: {
                slidesToShow: 4
            }
        }, {
            breakpoint: 760,
            settings: {
                slidesToShow: 2
            }
        }, {
            breakpoint: 520,
            settings: {
                slidesToShow: 1
            }
        }]
    });
});
 </script>
 <script type="text/javascript">
var baseUrl = '<?php echo e(URL::to("/")); ?>';
var validator = '';
<?php if(Session::has('msg')): ?>
$('#msgModal').modal('show');
<?php endif; ?>
 </script>
 <script src="<?php echo e(URL::asset('public/js/common.js')); ?>"></script>
 <script>
function openPage(pageName, elmnt, color) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablink");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].style.backgroundColor = "";
    }
    document.getElementById(pageName).style.display = "block";
    elmnt.style.backgroundColor = color;
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
 </script><?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/layouts/partials/frontend/_base.blade.php ENDPATH**/ ?>