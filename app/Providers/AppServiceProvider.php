<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share user data with sidebar across all views
        View::composer('pages.partials.sidebar', function ($view) {
            $userData = [
                'currentUserRole' => 'No Role',
                'userPermissions' => collect(),
                'userName' => 'Guest',
                // Permission flags for easy checking - using your seeder permissions
                'canManageUsers' => false,
                'canViewReports' => false,
                'canAccessSettings' => false,
                'canManageStudents' => false,
                'canManageProjects' => false,
                'canViewDashboard' => false,
                'canManageContent' => false,
                'canViewAnalytics' => false,
            ];
            
            if (Auth::check()) {
                $user = Auth::user();
                
                // Set user name
                $userData['userName'] = $user->name;
                
                // Set role name
                if ($user->getRoleNames()->count() > 0) {
                    $userData['currentUserRole'] = ucfirst($user->getRoleNames()->first());
                }
                
                // Get all permissions
                $userData['userPermissions'] = $user->getAllPermissions();
                
                // Set permission flags using your seeder permissions
                $userData['canManageUsers'] = $user->can('users-manage') || $user->can('users-view-all');
                $userData['canViewReports'] = $user->can('reports-access');
                $userData['canAccessSettings'] = $user->can('settings-manage') || $user->can('system-admin');
                $userData['canManageStudents'] = $user->can('students-manage');
                $userData['canManageProjects'] = $user->can('projects-manage') || $user->can('projects-view-all');
                $userData['canViewDashboard'] = $user->can('dashboard-access');
                $userData['canManageContent'] = $user->can('announcements-manage') || $user->can('events-manage');
                $userData['canViewAnalytics'] = $user->can('analytics-view');
            }
            
            $view->with($userData);
        });
    }
}