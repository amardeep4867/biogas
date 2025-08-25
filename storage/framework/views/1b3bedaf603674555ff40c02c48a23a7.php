<style>

  .notification_dropdown {
      width: 300px;
      right: -70px;
      top: 60px;
      padding: 20px;
      border-width: thick;
      border-color: #085170;
  }
  .notification_dropdown div.hdng {
      font-size: 12px;
      font-weight: 500 !important;
  }
  .view_details_btn {
      font-size: small;
      color: blue;
      text-decoration: underline;
  }
  </style>

<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="#" class="logo d-flex align-items-center">
            <img src="<?php echo e(asset('public/assets/img/logo.png')); ?>" alt="">
            <span class="d-none d-lg-block"></span>
        </a>
        <span class="togl_sidebr"><i class="fa-solid fa-chevron-right toggle-sidebar-btn"></i></span>
    </div>

    <ul class="gov-india">
        <li><span class="responsive_go_hindi" lang="hi">भारत सरकार</span><br><span
                class="li_eng responsive_go_eng">Government of India</span></li>
    </ul>
    <nav class="header-nav ms-auto">

          <!-- Notification Icon with AJAX Trigger -->
        <ul class="d-flex align-items-center ">
          <li class="nav-item dropdown">
              <a class="nav-link nav-icon" href="#" id="notification-icon">
                  <i class="fa-solid fa-bell"></i>
                  <span class="badge bg-primary badge-number"><?php echo e(App\Models\Notification::notificationCount()); ?></span>
              </a>

              <!-- Notifications Dropdown -->
              <ul id="notification-list" class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications notification_dropdown pt-3" style="display: none;">
                
                 

                  <!-- Notification Items -->
                  <div id="notifications-content" style="max-height: 300px; overflow-y: auto;">
                      <!-- AJAX will load notification previews here -->
                  </div>
                  <?php if(App\Models\Notification::notificationCount() >= 2 ): ?>
                  <li class="dropdown-header text-center">
                      <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/notifications')); ?>">
                          <span class="badge rounded-pill bg-primary p-2 ms-2">View all</span>
                      </a>
                  </li>
                <?php endif; ?>
              </ul><!-- End Notification Dropdown Items -->
          </li><!-- End Notification Nav -->
        

        

        </li>
        <!-- End Notification Nav -->
           
            <li class="nav-item dropdown pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="javascript:0;" data-bs-toggle="dropdown">
                    <!-- <img src="" alt="Profile" class="rounded-circle"> -->
                    <span class="d-none d-md-block dropdown-toggle ps-2"> <small> Welcome</small><br>
                        <?php echo e(Auth::user()->name); ?>

                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li>
                        <a class="dropdown-item d-flex align-items-center text-danger" href="javascript:;">
                            <i class="bi bi-person"></i>
                            <span id="datetime" style="font-size: 12px;line-height: 30px;"></span></a>
                    </li>
                  
                    <li>
                        <a class="dropdown-item d-flex align-items-center"
                            href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/edit-profile')); ?>">
                            <!-- <i class="fa fa-person"></i> -->
                            <i class="fa fa-edit"></i>
                            <span>Edit My Profile</span>
                        </a>
                    </li>
                    <?php if(Auth::getDefaultDriver()!='beneficiary'): ?>
                    <li><a class="dropdown-item d-flex align-items-center" href="
                            <?php echo e(URL::to('/'.Auth::getDefaultDriver().'/change-password')); ?>" class="">
                            <!-- <i class="bi bi-person"></i> -->
                            <i class="fa fa-key "></i>
                            Change Password
                            <!-- <i class="fa fa-undo fa-stack-2x"></i> -->
                        </a>
                    </li>
                    <?php endif; ?>
            </li>

            
        </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link nav-icon" href="javascript:;" onclick="$('#logoutForm').submit()">
                <i class="fa-solid fa-power-off"></i>
            </a>
            <form method="POST" id="logoutForm" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
            </form>
        </li>
        </ul>
    </nav>
</header>


<?php if(!empty(Auth::user())): ?>
{
     <?php if(Auth::getDefaultDriver()!='beneficiary'): ?>
    {
<div class="modal fade" id="alertModal234" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
             <div class="modal-header">
            <!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
            <h4 class="modal-title text-danger">Important Notice !!!</h4>
            </div> 
            <div class="modal-body">
                <p class="text-success">Kindly Change Your Password !!!</p>
            </div>
            <?php if(Auth::guard('mnre')->check()): ?>
             <?php  $authlink = 'mnre'; ?>
            <?php elseif(Auth::guard('state-implementing-agency')->check()): ?>
             <?php $authlink = 'state-implementing-agency'; ?>
            <?php endif; ?>          
             <div class="modal-footer">
             <div class="text-center">
             <a  href="<?php echo e(url($authlink.'/change-password')); ?>" class="btn btn-danger btn-sm"><strong>Click Here</strong></a></div>
            <!--<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal"><strong>Close</strong></button>-->
            </div> 
        </div>
    </div>
</div>

<?php
$user_type=Auth::getDefaultDriver();
 $user_id =  Auth::user()->id;

$data=\App\Models\PasswordHistoryLog::where('user_type',$user_type)->where('user_id',$user_id)->latest('created_date')->first();
if($data)
{
        $date1=$data->created_date;
        $date2 = date('Y-m-d H:i:s');
       $diff = abs(strtotime($date2)-strtotime($date1));
       $years = floor($diff / (365*60*60*24));
       $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
  $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
 
}else
{
  $days=91;
}
?>



 <?php if($days > 90 ): ?>
 <script>
    $(function(){
        var pathname = window.location.pathname;
        if(pathname.indexOf('change-password') == -1){
        $("#alertModal234").modal('show');
        }
});
</script>
 <?php endif; ?>
 <?php endif; ?>
 <?php endif; ?>

 <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS and dependencies -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    // Click event for notification icon
    $('#notification-icon').on('click', function(event) {
        event.preventDefault(); // Prevent default action

    const notificationList = $('#notification-list');
    const notificationsContent = $('#notifications-content');

      // Toggle the notification list
      if (notificationList.css('display') === 'none') {
            notificationList.show();

        $.ajax({
          url: '<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/notifications/unreadNotification')); ?>',
          method: 'Get',
          datatype: 'json',
          success : function(data){
            notificationsContent.empty();  // Clear existing notifications

            // If there are no notifications
            if (data.notifications.length === 0) {
                    notificationsContent.html('<p class="text-danger text-center">No new notifications</p>');
                  return;
            }

            // Loop through notifications and display them
            $.each(data.notifications, function(index,notification){
              notificationsContent.append(
                ` <li class="notification-item mb-2">
                    <div class="" >
                      <div class= "hdng">${notification.title}</div>
                      <a href="<?php echo e(URL::to('/' . Auth::getDefaultDriver() . '/notifications')); ?>/${notification.id}" class="view_details_btn">View Details</a>
                    </div>
                  </li>
                  <hr class="dropdown-divider">
              `);
            });
          }


        });
    } else {
            notificationList.hide();
        }
    
  });
  // Hide the notification list when clicking outside of it
    $(document).on('click', function(event){
      const notificationList = $('#notification-list');
          const notificationIcon = $('#notification-icon');

          // Check if the click is outside the notification icon or the notification list
          if (!notificationIcon.is(event.target) && notificationIcon.has(event.target).length === 0 &&
              !notificationList.is(event.target) && notificationList.has(event.target).length === 0) {
              notificationList.hide();
          }
    });

});
  
//   document.getElementById('notification-icon').addEventListener('click', function(event) {
//     event.preventDefault(); // Prevent the default action

//     const notificationList = document.getElementById('notification-list');
//     const notificationsContent = document.getElementById('notifications-content');
    
//     // console.log(Auth::getDefaultDriver());
//     if (notificationList.style.display === 'none') {
//         notificationList.style.display = 'block';
//         // Fetch notifications via AJAX
//         fetch('<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/notifications/unreadNotification')); ?>')
//             .then(response => response.json())
//             .then(data => {
//                 notificationsContent.innerHTML = ''; // Clear existing notifications

//                 // If there are no notifications
//                 if (data.notifications.length === 0) {
//                     notificationsContent.innerHTML = '<p class="text-danger text-center">No new notifications</p>';
//                     return;
//                 }

//                 // Loop through notifications and display them
//                 data.notifications.forEach(notification => {
//                     notificationsContent.innerHTML += `
//                         <li class="notification-item   mb-2">
//                             <div class="">
//                                 <div class="hdng">${notification.title}</div>
                      
//                                 <a href="<?php echo e(URL::to('/'.Auth::getDefaultDriver().'/notifications')); ?>/${notification.id}" class="view_details_btn">View Details</a>
//                             </div>
//                         </li>
//                         <hr class="dropdown-divider">
//                     `;
//                 });
//             });
//     } else {
//         notificationList.style.display = 'none';
//     }
// });



// document.addEventListener('click', function(event) {
//     const isClickInside = notificationList.contains(event.target) || notificationIcon.contains(event.target);
    
//     if (!isClickInside) {
//         notificationList.style.display = 'none'; // Hide the dropdown
//     }
// });

</script>

<?php /**PATH E:\wamp64\www\biogas_stage_15_07_2025\resources\views/layouts/partials/backend/_header.blade.php ENDPATH**/ ?>