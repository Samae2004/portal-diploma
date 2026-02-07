               <div class="topbar">
                  <nav class="navbar navbar-expand-lg navbar-light">
                     <div class="full">
                        <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                        <div class="logo_section">
                           <a href="/"><img class="img-responsive" src="/template-admin/images/logo/logo.png" alt="#" /></a>
                        </div>
                        <div class="right_topbar">
                           <div class="icon_info">
                              <ul>
                                 <li><a href="#" data-toggle="modal" data-target="#notificationModal"><i class="fa fa-bell-o"></i>@if(Auth::check() && Auth::user()->notifications()->whereNull('read_at')->count() > 0)<span class="badge">{{ Auth::user()->notifications()->whereNull('read_at')->count() }}</span>@endif</a></li>
                                 <li><a href="#"><i class="fa fa-question-circle"></i></a></li>
                                 <li><a href="#"><i class="fa fa-envelope-o"></i><span class="badge">3</span></a></li>
                              </ul>
                              <ul class="user_profile_dd">
                                 <li>
                                    <a class="dropdown-toggle" data-toggle="dropdown"><img class="img-responsive rounded-circle" src="/template-admin/images/layout_img/user_img.jpg" alt="#" /><span class="name_user">{{ Auth::user()->name }}</span></a>
                                    <div class="dropdown-menu">
                                       <a class="dropdown-item" href="{{ route('profile.edit') }}">My Profile</a>
                                       <a class="dropdown-item" href="settings.html">Settings</a>
                                       <a class="dropdown-item" href="help.html">Help</a>
                                       <a class="dropdown-item" href="{{ route('homepage') }}">Home</a>

                                       <a class="dropdown-item"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                          <span>Log Out</span> <i class="fa fa-sign-out"></i>
                                       </a>
                                       <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                       @csrf
                                       </form>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </nav>
               </div>

               {{-- AL's Notification Modal --}}
               <div class="modal fade" id="notificationModal" tabindex="-1" role="dialog">
                  <div class="modal-dialog modal-lg" role="document" style="height: 70vh;">
                     <div class="modal-content">
                        <div class="modal-header">
                        <h5 class="modal-title">Notifications</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                           <div id="loading-spinner" style="display:none; text-align:center; margin-bottom: 10px;">
                              <i class="fa fa-spinner fa-spin"></i> Refreshing...
                           </div>
                           <ul class="list-unstyled" id="notificationList">
                              <li><strong>New Announcement:</strong> Check the latest update. <small>2 hours ago</small></li>
                              <li><strong>Assignment Due:</strong> Submit your project soon. <small>1 day ago</small></li>
                           </ul>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-info" onclick="refreshNotifications()">Refresh</button>
                        <a href="#" class="btn btn-primary">View All</a>
                        </div>
                     </div>
                  </div>
                     <script>
                     $(document).ready(function() {
                        updateNotificationBadge();
                     });

                     function refreshNotifications() {
                        $.get('/notifications', function(data) {
                           var html = '';
                           data.notifications.forEach(function(n) {
                                 html += '<li><strong>' + n.title + ':</strong> ' + n.message + ' <small>' + n.time + '</small></li>';
                           });
                           $('#notificationModal .modal-body ul').html(html);
                        });
                     }

                     function refreshNotifications() {
                        $('#loading-spinner').show();
                        $.get('/notifications', function(data) {
                           var html = '';
                           data.notifications.forEach(function(n) {
                                 var badge = n.read ? '<span class="badge badge-success">Read</span>' : '<span class="badge badge-warning">New</span>';
                                 html += '<li><strong>' + n.title + ':</strong> ' + n.message + ' ' + badge + ' <small>' + n.time + '</small></li>';
                           });
                           $('#notificationModal .modal-body ul').html(html);
                           $('#loading-spinner').hide();
                           // Update the badge count
                           updateNotificationBadge();
                        }).fail(function() {
                           $('#loading-spinner').hide();
                           alert('Failed to load notifications.');
                        });
                     }

                     function updateNotificationBadge() {
                        $.get('/notifications/count', function(data) {
                           var badgeElement = $('.fa-bell-o').next('.badge');
                           if (data.count > 0) {
                              if (badgeElement.length === 0) {
                                 $('.fa-bell-o').after('<span class="badge">' + data.count + '</span>');
                              } else {
                                 badgeElement.text(data.count);
                              }
                           } else {
                              badgeElement.remove();
                           }
                        });
                     }
                     </script>


               </div>
               {{-- AL's Notification Modal end. --}}


