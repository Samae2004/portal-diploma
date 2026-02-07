<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\Content;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Carbon\Carbon;

class AdminController extends Controller
{      

    // Dashboard method - for admin dashboard
    public function index(Request $request)
    {
        $sidebarData = $this->getSidebarData();

        // Get user counts
        $totalUsers = User::count();
        $adminCount = User::role('admin')->count();
        $teacherCount = User::role('teacher')->count();
        $studentCount = User::role('student')->count();

        // Get current month and year from request or default to current
        $currentMonth = $request->get('month', Carbon::now()->month);
        $currentYear = $request->get('year', Carbon::now()->year);

        // Get events and announcements for the current month
        $startOfMonth = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $endOfMonth = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();

        $events = Event::with(['clicks.user'])->where(function ($query) use ($startOfMonth, $endOfMonth) {
            $query->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                  ->orWhereBetween('end_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                      $q->where('start_date', '<=', $startOfMonth)
                        ->where('end_date', '>=', $endOfMonth);
                  });
        })->get();

        $announcements = Announcement::with(['clicks.user'])->where(function ($query) use ($startOfMonth, $endOfMonth) {
            $query->whereBetween('start_date', [$startOfMonth, $endOfMonth])
                  ->orWhereBetween('end_date', [$startOfMonth, $endOfMonth])
                  ->orWhere(function ($q) use ($startOfMonth, $endOfMonth) {
                      $q->where('start_date', '<=', $startOfMonth)
                        ->where('end_date', '>=', $endOfMonth);
                  });
        })->get();

        // Get upcoming events and announcements (next 5 each)
        $upcomingEvents = Event::upcoming()->orderBy('start_date')->limit(5)->get();
        $upcomingAnnouncements = Announcement::upcoming()->orderBy('start_date')->limit(5)->get();

        // Return dashboard view with all data
        return view('pages.admin.dashboard', compact(
            'sidebarData',
            'totalUsers',
            'adminCount',
            'teacherCount',
            'studentCount',
            'events',
            'announcements',
            'upcomingEvents',
            'upcomingAnnouncements',
            'currentMonth',
            'currentYear'
        ));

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
                        ['name' => 'Dashboard', 'route' => 'admin.admin', 'icon' => 'fa-dashboard']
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

    /**
     * Get students who clicked on a specific event
     */
    public function getEventClicks($id)
    {
        $event = Event::with(['clicks.user'])->findOrFail($id);

        $students = $event->clicks->filter(function ($click) {
            return $click->user !== null;
        })->map(function ($click) {
            return [
                'name' => $click->user->name,
                'email' => $click->user->email,
                'clicked_at' => $click->clicked_at,
            ];
        });

        return response()->json(['students' => $students]);
    }

    /**
     * Get students who clicked on a specific announcement
     */
    public function getAnnouncementClicks($id)
    {
        $announcement = Announcement::with(['clicks.user'])->findOrFail($id);

        $students = $announcement->clicks->filter(function ($click) {
            return $click->user !== null;
        })->map(function ($click) {
            return [
                'name' => $click->user->name,
                'email' => $click->user->email,
                'clicked_at' => $click->clicked_at,
            ];
        });

        return response()->json(['students' => $students]);
    }
}
