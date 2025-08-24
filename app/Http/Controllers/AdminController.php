<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;

class AdminController extends Controller
{      

    // Dashboard method - for admin dashboard
    public function index(Request $request)
    {
       
        $sidebarData = $this->getSidebarData();
        
        // Return dashboard view with all data
        return view('pages.admin.dashboard');
        
    }

    // SIDEBAR DON'T TOUCH
    public function getSidebarData()
    {
        $user = Auth::user();
        $sidebarData = [
            'userName' => $user->name ?? 'Guest',
            'userRole' => 'No Role',
            'menuItems' => []
        ];

        if ($user) {
            // Check for role
            if (method_exists($user, 'getRoleNames') && $user->getRoleNames()->count() > 0) {
                $sidebarData['userRole'] = ucfirst($user->getRoleNames()->first());
            } elseif (method_exists($user, 'hasRole')) {
                if ($user->hasRole('admin')) {
                    $sidebarData['userRole'] = 'Admin';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'pages.admin.dashboard', 'icon' => 'fa-dashboard']
                    ];

                    // Add individual content management items based on permissions
                    if ($user->can('announcements-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Announcements', 'route' => 'admin.announcements', 'icon' => 'fa-bullhorn'];
                    }
                    
                    if ($user->can('events-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Events', 'route' => 'admin.events', 'icon' => 'fa-calendar'];
                    }
                    
                    if ($user->can('forms-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Forms', 'route' => 'admin.forms', 'icon' => 'fa-file'];
                    }
                    
                    if ($user->can('roles-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Roles', 'route' => 'admin.roles', 'icon' => 'fa-user-tag'];
                    }

                } elseif ($user->hasRole('teacher')) {
                    $sidebarData['userRole'] = 'Teacher';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'teacher', 'icon' => 'fa-dashboard']
                    ];

                    // Add content management items for teachers based on permissions
                    if ($user->can('announcements-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Announcements', 'route' => 'admin.announcements', 'icon' => 'fa-bullhorn'];
                    }
                    
                    if ($user->can('events-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Events', 'route' => 'admin.events', 'icon' => 'fa-calendar'];
                    }
                    
                    if ($user->can('forms-manage')) {
                        $sidebarData['menuItems'][] = ['name' => 'Forms', 'route' => 'admin.forms', 'icon' => 'fa-file'];
                    }

                } elseif ($user->hasRole('student')) {
                    $sidebarData['userRole'] = 'Student';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'fa-dashboard']
                    ];
                }
            }
        }

        return $sidebarData;
    }
    // End of SIDEBAR DON'T TOUCH
}