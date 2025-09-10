<?php

// database/seeders/RolesAndPermissionsSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Essential Permissions (23 permissions)
        $permissions = [
            // Basic Access (2 permissions)
            'dashboard-access',
            'profile-manage',
            // User Management (3 permissions)
            'users-manage',
            'users-view-all', 
            'users-assign-roles',
            
            
            // Project Management (6 permissions)
            'projects-view-all',
            'projects-manage',
            'projects-approve', 
            'projects-grade',
            'project-files-manage',
            'project-files-view-all',
            
            // Academic Management (5 permissions)
            'classrooms',
            'subjects-manage',
            'sections-manage',
            'batch-upload-students',
            'students-manage',
            
            // Content Management (5 permissions)
            'announcements-manage',
            'events-manage',
            'forms-manage',
            'content-publish',
            'reactions-moderate',
            
            // System & Reports (4 permissions)
            'settings-manage',
            'reports-access',
            'analytics-view',
            'system-admin',
            
            
        ];

        // Create all permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        // ADMIN PERMISSIONS - Full system access (All 23 permissions)
        $adminPermissions = [
            'users-manage', 'users-view-all', 'users-assign-roles', 'students-manage',
            'projects-view-all', 'projects-manage', 'projects-approve', 'projects-grade', 
            'project-files-manage', 'project-files-view-all',
            'subjects-manage', 'sections-manage', 'batch-upload-students',
            'announcements-manage', 'events-manage', 'forms-manage', 'content-publish', 'reactions-moderate',
            'settings-manage', 'reports-access', 'analytics-view', 'system-admin',
            'dashboard-access', 'profile-manage','classrooms'
        ];

        // TEACHER PERMISSIONS - Academic focused (11 permissions)
        $teacherPermissions = [
            'students-manage','classrooms',
            'projects-view-all', 'projects-manage', 'projects-approve', 'projects-grade',
            'project-files-manage', 'project-files-view-all', 
            'sections-manage',
            'reactions-moderate',
            'dashboard-access', 'profile-manage'
        ];

        // STUDENT PERMISSIONS - Limited access (6 permissions)
        $studentPermissions = [
            'projects-manage', // Only their own projects
            'project-files-manage', // Only their own files
            'forms-manage', // Can fill forms
            'reactions-moderate', // Can react to content
            'dashboard-access',
            'profile-manage'
        ];

        // Assign permissions to roles
        $adminRole->syncPermissions($adminPermissions);
        $teacherRole->syncPermissions($teacherPermissions);
        $studentRole->syncPermissions($studentPermissions);

        $this->command->info('Roles and Permissions created successfully!');
        $this->command->info('Total permissions: ' . count($permissions));
        $this->command->info('Admin permissions: ' . count($adminPermissions));
        $this->command->info('Teacher permissions: ' . count($teacherPermissions));
        $this->command->info('Student permissions: ' . count($studentPermissions));
    }
}