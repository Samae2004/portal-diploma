# Classroom Join Feature Implementation

## Overview
Implement a "Join" button for classroom invitations that changes to "Joined" after clicking, allowing students to explicitly join classrooms created by teachers.

## Tasks
- [x] Add AJAX route to mark classroom invitation notifications as read
- [x] Modify student dashboard view to show "Join" button for unread invitations
- [x] Add JavaScript to handle join button click and update UI
- [x] Refresh "My Classrooms" section after joining
- [x] Test the complete flow

## Files to Modify
- routes/web.php: Add AJAX route for joining classrooms
- app/Http/Controllers/StudentsController.php: Add join method
- resources/views/pages/student/dashboard/index.blade.php: Update notification display and add JavaScript
