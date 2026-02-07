# Fix Undefined Variable $announcements in Teacher Dashboard

## Completed Tasks
- [x] Add imports for Announcement and Event models in TeacherController.php
- [x] Retrieve latest 5 announcements and events in the index method
- [x] Pass $announcements and $events to the dashboard view

## Summary
The error was caused by the teacher dashboard view trying to loop over $announcements and $events variables that were not passed from the controller. Added the necessary model imports and data retrieval to fix the undefined variable error.
