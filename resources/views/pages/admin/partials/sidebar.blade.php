{{-- Debug for sidebar rolename --}}
 @if(Auth::check())
    <!-- Temporary Debug Info -->
    <!-- <div style="background: yellow; padding: 10px; margin: 10px;">
        <strong>Debug:</strong><br>
        User: {{ Auth::user()->name }}<br>
        Roles: {{ Auth::user()->getRoleNames()->implode(', ') }}<br>
        Has Admin: {{ Auth::user()->hasRole('admin') ? 'YES' : 'NO' }}<br>
        Has Teacher: {{ Auth::user()->hasRole('teacher') ? 'YES' : 'NO' }}<br>
        Has Student: {{ Auth::user()->hasRole('student') ? 'YES' : 'NO' }}
    </div> -->
@endif 
{{-- Debug for sidebar rolename --}}



<nav id="sidebar">

    <div class="sidebar_blog_1">
        <div class="sidebar-header">
            <div class="logo_section">
                <a href="index.html"><img class="logo_icon img-responsive" src="/template-admin/images/logo/logo_icon.png" alt="#" /></a>
            </div>
        </div>
        <div class="sidebar_user_info">
            <div class="icon_setting"></div>
            <div class="user_profle_side">
                <div class="user_img"><img class="img-responsive" src="/template-admin/images/layout_img/user_img.jpg" alt="#" /></div>
                <div class="user_info">
                    <h6>{{ Auth::user()->name ?? 'John David' }}</h6>
                    <p><span class="online_animation"></span> Online</p>
                </div>
            </div>
        </div>
    </div>


    <div class="sidebar_blog_2">
        <!-- Role Display -->
        @if(Auth::check())
            @php
                $user = Auth::user();
                $displayRole = 'No Role';
                
                try {
                    if (method_exists($user, 'getRoleNames')) {
                        $roles = $user->getRoleNames();
                        if ($roles->count() > 0) {
                            $displayRole = ucfirst($roles->first());
                        }
                    }
                } catch (Exception $e) {
                    $displayRole = 'Role Error';
                }
            @endphp
            <h4>{{ $displayRole }}</h4>
        @else
            <h4>Guest</h4>
        @endif

        <ul class="list-unstyled components">
            @if(Auth::check())
                @php $user = Auth::user(); @endphp

                {{-- Admin Default permissions Sidebar--}}

               
                <!-- Admin Dashboard -->
                @if(Auth::user()->hasRole('admin'))
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fa fa-home yellow_color"></i> <span>Admin Dashboard</span>
                        </a>
                    </li>
                @endif

             



            



                {{-- Teacher Default permissions Sidebar--}}
                <!-- Teacher Dashboard -->
                @can('dashboard-access')
                    @if(Auth::user()->hasRole('teacher'))
                        <li class="{{ request()->routeIs('teacher*') ? 'active' : '' }}">
                            <a href="{{ route('teacher') }}">
                                <i class="fa fa-home yellow_color"></i> <span>Dashboard</span>
                            </a>
                        </li>
                    @endif
                @endcan

                <!-- Teacher Classroom Management -->
                @if(Auth::user()->hasRole('teacher'))
                    <li class="{{ request()->routeIs('teacher.teacher_subjects.*') || request()->routeIs('teacher.*classroom*') ? 'active' : '' }}">
                        <a href="{{ route('teacher.teacher_subjects.index') }}">
                            <i class="fa fa-building yellow_color"></i> <span>My Classrooms</span>
                        </a>
                    </li>
                @endif

                {{-- end of Teacher Default permissions Sidebar--}}






            
                   <!-- Content Management - Main Category -->
                @if(auth()->user()->can('announcements-manage') || auth()->user()->can('events-manage') || auth()->user()->can('forms-manage'))
                    <li class="{{ request()->routeIs(['announcements.*', 'events.*', 'forms.*']) ? 'active' : '' }}">
                        <a href="#contentManagement" data-toggle="collapse" aria-expanded="{{ request()->routeIs(['announcements.*', 'events.*', 'forms.*']) ? 'true' : 'false' }}">
                            <i class="fa fa-folder yellow_color"></i> <span>Content Management</span>
                        </a>
                        <ul class="collapse {{ request()->routeIs(['announcements.*', 'events.*', 'forms.*']) ? 'show' : '' }}" id="contentManagement">
                            <!-- Announcements -->
                            @can('announcements-manage')
                                <li class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.announcements') }}">
                                        <i class="fa fa-bullhorn"></i> <span>Announcements</span>
                                    </a>
                                </li>
                            @endcan
    
                            <!-- Events -->
                             
                            @can('events-manage')
                                <li class="{{ request()->routeIs('events.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.events') }}">
                                        <i class="fa fa-calendar"></i> <span>Events</span>
                                    </a>
                                </li>
                            @endcan

                            <!-- Forms -->
                            @can('forms-manage')
                                <li class="{{ request()->routeIs('forms.*') ? 'active' : '' }}">
                                    <a href="{{ route('admin.forms') }}">
                                        <i class="fa fa-file"></i> <span>Forms</span>
                                    </a>
                                </li>
                            @endcan
                             
                        </ul>
                    </li>
                @endif



                
<!-- Students Management -->
                @can('students-manage')
                    <li class="{{ request()->routeIs('student-manage.*') ? 'active' : '' }}">
                        <a href="{{ route('student-manage.index') }}">
                            <i class="fa fa-graduation-cap yellow_color"></i> <span>Students Management</span>
                        </a>
                    </li>
                @endcan  

                   




                   <!-- User Management - Admin Only -->
                @can('settings-manage')
                    @if(Auth::user()->hasRole('admin'))
                        <li class="{{ request()->routeIs('admin.usersmanage') || request()->routeIs('users.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.usersmanage') }}">
                                <i class="fa fa-users yellow_color"></i> <span>User Management</span>
                            </a>
                        </li>
                    @endif
                @endcan




                {{-- Student Default permissions Sidebar--}}
                <!-- Student Dashboard -->
                @if(Auth::user()->hasRole('student'))
                    <li class="{{ request()->routeIs('student.*') ? 'active' : '' }}">
                        <a href="{{ route('student.dashboard.index') }}">
                            <i class="fa fa-graduation-cap yellow_color"></i> <span>Dashboard</span>
                        </a>
                    </li>
                @endif
                {{-- end of Student Default permissions Sidebar--}}

            @endif
        </ul>
    </div>
</nav>  