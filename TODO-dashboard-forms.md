# Dashboard Forms Integration Task

## Information Gathered
- Student dashboard already has a "Forms & Documents" section displaying forms
- Teacher dashboard currently lacks a forms section
- Sidebar has a "Forms" link for students that needs to be removed
- Teachers do not have a forms link in the sidebar

## Plan
1. Remove the "Forms" link from the sidebar for students
2. Add a "Forms & Documents" section to the teacher dashboard
3. Ensure forms are accessible only through the dashboard

## Dependent Files to be edited
- diploma-portal/resources/views/pages/admin/partials/sidebar.blade.php (remove student forms link)
- diploma-portal/resources/views/pages/teacher/dashboard/index.blade.php (add forms section)

## Followup steps
- Test that forms are accessible from dashboard only
- Verify no broken links or routes
