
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
        <?php if(Auth::check()): ?>
            <?php 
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
            ?>
            <h4><?php echo $displayRole; ?></h4>
        <?php else: ?>
            <h4>Guest</h4>
        <?php endif; ?>

        <ul class="list-unstyled components">
            <?php if(Auth::check()): ?>
                <?php $user = Auth::user(); ?>
                



          

                <!-- Settings - Admin Only -->
                @can('settings-manage')
                    <li class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.usermanagement.index') }}">
                            <i class="fa fa-cog yellow_color"></i> <span>Settings</span>
                        </a>
                    </li>
                @endcan


{{-- Teacher Default permissions Sidebar--}}
                
                <!-- Teacher Dashboard -->
            @can('dashboard-access')
                @if(Auth::user()->hasRole('teacher'))
                    <li class="{{ request()->routeIs('teacher.*') ? 'active' : '' }}">
                        <a href="{{ route('teacher') }}">
                            <i class="fa fa-chalkboard-teacher yellow_color"></i> <span>Dashboard</span>
                        </a>
                    </li>
                @endif
            @endcan

 {{-- end of Teacher Default permissions Sidebar--}}

               

            <?php endif; ?>
        </ul>
    </div>
</nav>

