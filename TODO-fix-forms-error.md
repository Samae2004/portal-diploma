# TODO: Fix Undefined Variable $forms Error

## Problem
- Error: "Undefined variable $forms" in `resources/views/pages/admin/forms.blade.php`
- Prevents student login functionality
- Error occurs when accessing the forms page

## Root Cause
- The FormsController was returning view('pages.admin.forms') but the correct view should be 'pages.admin.forms.index'
- Route names in the view were using 'forms.' prefix instead of 'pages.admin.forms.' prefix
- Student layout includes admin sidebar which may cause conflicts

## Solution Implemented
- Modified FormsController to use `compact('forms', 'search')` instead of chaining `->with()` methods
- Changed controller to return view('pages.admin.forms.index') instead of view('pages.admin.forms')
- Updated all route calls in forms/index.blade.php to use correct route names (pages.admin.forms.*)
- Added fallback in forms.blade.php view: `$forms = $forms ?? collect(); $search = $search ?? '';`

## Files Modified
- `app/Http/Controllers/FormsController.php`: Changed return statement in index method to use correct view
- `resources/views/pages/admin/forms.blade.php`: Added fallback PHP code at top of content section
- `resources/views/pages/admin/forms/index.blade.php`: Updated all route calls to use correct route names

## Testing
- Student should now be able to log in without encountering the $forms error
- Forms page should display correctly for authorized users

## Status
- [x] Identified error location and cause
- [x] Modified controller to ensure variables are passed
- [x] Added view fallbacks to prevent undefined variable errors
- [x] Fixed view routing to use correct forms.index view
- [x] Updated route names in view to match web.php definitions
- [ ] Test student login functionality
- [ ] Verify forms page works for admins
