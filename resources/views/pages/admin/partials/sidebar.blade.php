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
                <a href="/"><img class="logo_icon img-responsive" src="/template-admin/images/logo/logo_icon.png" alt="#" /></a>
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

                {{-- Admin permissions Sidebar--}}

               
                <!-- Admin Dashboard -->
                @if(Auth::user()->hasRole('admin'))
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('pages.admin.dashboard') }}">
                            <i class="fa fa-home darkgreen_color"></i> <span>Admin Dashboard</span>
                        </a>
                    </li>
                @endif

             



            



            
                <!-- Teacher Dashboard -->
                @can('dashboard-access')
                    @if(Auth::user()->hasRole('teacher'))
                        <li class="{{ request()->routeIs('teacher*') ? 'active' : '' }}">
                            <a href="{{ route('teacher') }}">
                                <i class="fa fa-home darkgreen_color"></i> <span>Dashboard</span>
                            </a>
                        </li>
                    @endif
                @endcan



                <!-- Teacher Classroom Management --> 
                @if(Auth::user()->hasRole('teacher'))
                    <li class="{{ request()->routeIs('teacher.teacher_subjects.*') || request()->routeIs('teacher.*classroom*') ? 'active' : '' }}">
                        <a href="{{ route('teacher.teacher_subjects.index') }}">
                            <i class="fa fa-building darkgreen_color"></i> <span>My Classrooms</span>
                        </a>
                    </li>
                @endif
                {{-- end of Teacher Default permissions Sidebar--}}






            
                {{-- Content Management --}}
@if(auth()->user()->can('announcements-manage') || auth()->user()->can('events-manage') || auth()->user()->can('forms-manage'))
    <li class="{{ request()->routeIs(['pages.admin.announcements*', 'pages.admin.events*', 'pages.admin.forms*']) ? 'active' : '' }}">
        <a href="#contentManagement" data-toggle="collapse" aria-expanded="true">
            <i class="fa fa-folder darkgreen_color"></i> <span>Content Management</span>
        </a>
        <ul class="collapse show list-unstyled" id="contentManagement">
            <!-- Announcements -->
            @can('announcements-manage')
                <li class="{{ request()->routeIs('pages.admin.announcements*') ? 'active' : '' }}">
                    <a href="{{ route('pages.admin.announcements') }}">
                        <i class="fa fa-bullhorn"></i> <span>Announcements</span>
                    </a>
                </li>
            @endcan

            <!-- Events -->
            @can('events-manage')
                <li class="{{ request()->routeIs('pages.admin.events*') ? 'active' : '' }}">
                    <a href="{{ route('pages.admin.events') }}">
                        <i class="fa fa-calendar"></i> <span>Events</span>
                    </a>
                </li>
            @endcan

            <!-- Forms -->
            @can('forms-manage')
                <li class="{{ request()->routeIs('pages.admin.forms*') ? 'active' : '' }}">
                    <a href="{{ route('pages.admin.forms') }}">
                        <i class="fa fa-file"></i> <span>Forms</span>
                    </a>
                </li>
            @endcan
             
        </ul>
    </li>
@endif
{{--end of Content Management --}}




                
                {{--Students Management  --}}
                @can('students-manage')
                    <li class="{{ request()->routeIs(['students-manage.*', 'admin.students.batch-upload']) ? 'active' : '' }}">
                        <a href="#studentsManagement" data-toggle="collapse" aria-expanded="{{ request()->routeIs(['students-manage.*', 'admin.students.batch-upload']) ? 'true' : 'false' }}">
                            <i class="fa fa-graduation-cap darkgreen_color"></i> <span>Students Management</span>
                        </a>
                        <ul class="collapse {{ request()->routeIs(['students-manage.*', 'admin.students.batch-upload']) ? 'show' : '' }}" id="studentsManagement">
                            <!-- All Students -->
                            <li class="{{ request()->routeIs('students-manage.*') ? 'active' : '' }}">
                                <a href="{{ route('student-manage.index') }}">
                                    <i class="fa fa-list"></i> <span>All Students</span>
                                </a>
                            </li>

                            <!-- Batch Upload -->
                            <li class="{{ request()->routeIs('admin.students.batch-upload') ? 'active' : '' }}">
                                <a href="{{ route('admin.students.batch-upload') }}">
                                    <i class="fa fa-upload"></i> <span>Batch Upload</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan
                {{--end Students Management  --}}

                

             

                




                <!-- Project Management Menu -->
                @if(auth()->user()->can('projects-manage') || auth()->user()->can('projects-view-all') || auth()->user()->can('projects-approve') || auth()->user()->can('projects-grade') || auth()->user()->can('project-files-manage') || auth()->user()->can('project-files-view-all'))
                    <li class="{{ request()->routeIs(['pages.admin.projects.*', 'pages.admin.project-files.*']) ? 'active' : '' }}">
                        <a href="#projectManagement" data-toggle="collapse" aria-expanded="{{ request()->routeIs(['pages.admin.projects.*', 'pages.admin.project-files.*']) ? 'true' : 'false' }}">
                            <i class="fa fa-tasks darkgreen_color"></i> <span>Project Management</span>
                        </a>
                        <ul class="collapse {{ request()->routeIs(['pages.admin.projects.*', 'pages.admin.project-files.*']) ? 'show' : '' }}" id="projectManagement">

                            <!-- All Projects -->
                            @if(auth()->user()->can('projects-manage') || auth()->user()->can('projects-view-all'))
                                <li class="{{ request()->routeIs('pages.admin.projects.index') ? 'active' : '' }}">
                                    <a href="{{ route('pages.admin.projects.index') }}">
                                        <i class="fa fa-list"></i> <span>All Projects</span>
                                    </a>
                                </li>
                            @endif

                            <!-- Create Project -->
                            @can('projects-manage')
                                <li class="{{ request()->routeIs('pages.admin.projects.create') ? 'active' : '' }}">
                                    <a href="{{ route('pages.admin.projects.create') }}">
                                        <i class="fa fa-plus"></i> <span>Create Project</span>
                                    </a>
                                </li>
                            @endcan

                            <!-- Pending Approvals -->
                            @can('projects-approve')
                                <li class="{{ request()->routeIs('pages.admin.projects.pending-approval') ? 'active' : '' }}">
                                    <a href="{{ route('pages.admin.projects.pending-approval') }}">
                                        <i class="fa fa-clock-o"></i> <span>Pending Approvals</span>
                                    </a>
                                </li>
                            @endcan

                            <!-- Grading -->
                            @can('projects-grade')
                                <li class="{{ request()->routeIs('pages.admin.projects.grading') ? 'active' : '' }}">
                                    <a href="{{ route('pages.admin.projects.grading') }}">
                                        <i class="fa fa-star"></i> <span>Project Grading</span>
                                    </a>
                                </li>
                            @endcan

                            <!-- Project Files -->
                            @if(auth()->user()->can('project-files-manage') || auth()->user()->can('project-files-view-all'))
                                <li class="{{ request()->routeIs('pages.admin.projects.project-files') ? 'active' : '' }}">
                                    <a href="{{ route('pages.admin.projects.project-files') }}">
                                        <i class="fa fa-folder-open"></i> <span>Project Files</span>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif
                {{-- End of Project Management --}}

                   




                   <!-- User Management - Admin Only -->
                @can('settings-manage')
                    @if(Auth::user()->hasRole('admin'))
                        <li class="{{ request()->routeIs('admin.usersmanage') || request()->routeIs('users.*') ? 'active' : '' }}">
                            <a href="{{ route('pages.admin.usersmanage') }}">
                                <i class="fa fa-users darkgreen_color"></i> <span>User Management</span>
                            </a>
                        </li>
                    @endif
                @endcan




                {{-- Student Default permissions Sidebar--}}
                <!-- Student Dashboard -->
                @if(Auth::user()->hasRole('student'))
                    <li class="{{ request()->routeIs('student.*') ? 'active' : '' }}">
                        <a href="{{ route('student.dashboard') }}">
                            <i class="fa fa-graduation-cap darkgreen_color"></i> <span>Dashboard</span>
                        </a>
                    </li>
                @endif
                {{-- end of Student Default permissions Sidebar--}}




            @endif
        </ul>
    </div>
</nav>  