# Enable Teachers to Create Projects in Their Classrooms

## Tasks
- [ ] Add teacher-specific routes for project creation in web.php
- [ ] Add teacherCreate and teacherStore methods to ProjectsController
- [ ] Uncomment and fix the create project button/modal in class.blade.php
- [ ] Test the functionality to ensure teachers can only create projects in their assigned classrooms

## Current Issue
- Project creation is admin-only (requires 'projects-manage' permission)
- Teacher classroom view has create project functionality commented out
- No teacher-specific routes for project creation exist

## Implementation Plan
1. Add routes under teacher middleware for project creation
2. Create teacher-specific controller methods that automatically assign projects to teacher's classroom
3. Enable the UI in teacher classroom view
4. Add proper validation and authorization checks
