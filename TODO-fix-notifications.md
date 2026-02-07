# Fix Notifications Issue

## Problem
- Notifications are sent when teachers create classrooms but not displayed in the header
- AJAX call to '/notifications' fails because route doesn't exist

## Steps
- [ ] Add GET '/notifications' route in routes/web.php
- [ ] Add getNotifications method in StudentsController to return JSON notifications
- [ ] Test the notifications endpoint
- [ ] Verify AJAX call works and notifications load in header
