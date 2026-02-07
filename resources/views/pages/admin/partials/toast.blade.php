{{-- Toast Container for Real-time Notifications --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
   <div id="notificationToast" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
         <div class="toast-body">
            <i class="fa fa-bell mr-2"></i>
            <span id="toastMessage"></span>
         </div>
         <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
   </div>
</div>

{{-- Real-time Notification Polling Script --}}
<script>
$(document).ready(function() {
   // Initialize Bootstrap toast
   var toastEl = document.getElementById('notificationToast');
   var toast = new bootstrap.Toast(toastEl, {
      autohide: true,
      delay: 5000
   });

   var lastNotificationCount = 0;
   var lastNotificationId = null;

   // Function to check for new notifications
   function checkForNewNotifications() {
      $.get('/notifications/count', function(data) {
         var currentCount = data.count;

         // If count increased, fetch latest notification
         if (currentCount > lastNotificationCount && lastNotificationCount > 0) {
            fetchLatestNotification();
         }

         // Update badge
         updateNotificationBadge(currentCount);

         lastNotificationCount = currentCount;
      }).fail(function() {
         console.log('Failed to check notification count');
      });
   }

   // Function to fetch the latest notification
   function fetchLatestNotification() {
      $.get('/notifications', function(data) {
         if (data.notifications && data.notifications.length > 0) {
            var latestNotification = data.notifications[0];

            // Check if this is a new notification we haven't shown yet
            if (latestNotification.classroom_id && (!lastNotificationId || latestNotification.classroom_id != lastNotificationId)) {
               showNotificationToast(latestNotification);
               lastNotificationId = latestNotification.classroom_id;
            }
         }
      }).fail(function() {
         console.log('Failed to fetch latest notification');
      });
   }

   // Function to show toast notification
   function showNotificationToast(notification) {
      $('#toastMessage').text(notification.message);
      toast.show();
   }

   // Function to update notification badge
   function updateNotificationBadge(count) {
      var badgeElement = $('.fa-bell-o').next('.badge');
      if (count > 0) {
         if (badgeElement.length === 0) {
            $('.fa-bell-o').after('<span class="badge">' + count + '</span>');
         } else {
            badgeElement.text(count);
         }
      } else {
         badgeElement.remove();
      }
   }

   // Get initial notification count
   $.get('/notifications/count', function(data) {
      lastNotificationCount = data.count;
   });

   // Poll for new notifications every 10 seconds
   setInterval(checkForNewNotifications, 10000);

   // Also check when page becomes visible (user returns to tab)
   document.addEventListener('visibilitychange', function() {
      if (!document.hidden) {
         checkForNewNotifications();
      }
   });
});
</script>
