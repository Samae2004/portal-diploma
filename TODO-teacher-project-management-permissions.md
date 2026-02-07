# Enable Teachers to Access All Project Management Buttons

## Task
Give teachers permission to access all buttons under project management.

## Analysis
- Teachers already had all project management permissions in the RolesAndPermissionsSeeder:
  - projects-view-all
  - projects-manage
  - projects-approve
  - projects-grade
  - project-files-manage
  - project-files-view-all
- However, project management routes were restricted to admin role only in web.php
- Sidebar shows Project Management menu and sub-items based on these permissions

## Implementation
- [x] Moved project management routes from admin-only middleware to new middleware group allowing both admin and teacher roles
- [x] Routes moved:
  - /admin/projects (CRUD operations)
  - /admin/project-files (CRUD operations)
  - /admin/projects/pending-approval
  - /admin/projects/grading
- [x] Ran RolesAndPermissionsSeeder to ensure permissions are applied

## Result
Teachers can now access all project management buttons:
- All Projects
- Create Project
- Pending Approvals
- Project Grading
- Project Files

## Testing
- Verify teacher login shows Project Management menu in sidebar
- Verify all sub-menu items are accessible
- Verify routes are accessible for teacher role
