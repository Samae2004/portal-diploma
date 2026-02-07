# TODO: Add Teacher Files List to Dashboard

## Completed Tasks
- [x] Analyze the FormsController and Form model to understand file upload structure
- [x] Read TeacherController to understand dashboard data fetching
- [x] Read teacher dashboard view to identify where to add the file list section
- [x] Add Form model import to TeacherController
- [x] Modify TeacherController::index() to fetch forms where name = 'teacher'
- [x] Add teacherForms to dashboard data array
- [x] Add Teacher Files section to teacher dashboard view with table display
- [x] Include View and Download buttons for each file using forms.view route

## Testing Steps
- [ ] Login as admin and upload a file with type 'teacher'
- [ ] Login as teacher and verify the file appears in the dashboard
- [ ] Test View and Download functionality
- [ ] Verify no files message when no teacher files exist

## Notes
- Files are displayed in a responsive table with file icon, name, size, upload date, and action buttons
- Uses existing forms.view route for viewing/downloading files
- Section appears between Announcements & Events and My Classrooms sections
