<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use App\Http\Controllers\UsersmanageController;
use App\Models\Section;

class UsersmanageController extends Controller
{
    
       public function index()
    {
      
        return redirect()->route('admin.usersmanage');
        
        
    }

    
   
    // User management page - separate from dashboard
    public function usersManage(Request $request)
    {
        $totalUsers = User::count();
        
        // Count users by role - compatible with your seeder
        $adminCount = User::whereHas('roles', function($q) {
            $q->where('name', 'admin');
        })->count();
        
        $teacherCount = User::whereHas('roles', function($q) {
            $q->where('name', 'teacher');
        })->count();
        
        $studentCount = User::whereHas('roles', function($q) {
            $q->where('name', 'student');
        })->count();
        
        $recentUsers = User::with('roles')->latest()->take(10)->get();
        $allUsers = User::with('roles')->paginate(15); // For full user list if needed
        
        // SIDEBAR DON'T TOUCH
        $sidebarData = $this->getSidebarData();
        
        // Check if we need to load a user for editing
        $user = null;
        $roles = null;
        $permissions = null;
        $createRole = null;

        if ($request->has('edit_user')) {
            $userId = $request->get('edit_user');
            $user = User::with(['roles', 'permissions'])->find($userId);

            if ($user) {
                $roles = Role::all();
                $permissions = Permission::all();
            }
        }

        // Check if we need to show create form
        if ($request->has('role')) {
            $createRole = $request->get('role');
            if (in_array($createRole, ['admin', 'teacher', 'student'])) {
                $roles = Role::all();
                $permissions = Permission::all();
            } else {
                $createRole = null;
            }
        }

        // Load sections for student creation
        $sections = null;
        if ($createRole === 'student') {
            $sections = Section::all();
        }

        // Always load roles and permissions for create form
        if (!$roles) {
            $roles = Role::all();
        }
        if (!$permissions) {
            $permissions = Permission::all();
        }
        
        return view('pages.admin.usersmanage', compact(
            'totalUsers', 
            'adminCount', 
            'teacherCount', 
            'studentCount', 
            'recentUsers',
            'allUsers',
            'sidebarData',
              'user',        
            'roles',   
            'permissions'  

        ));
    }

    // Edit user - supports both AJAX and regular requests
    public function editUser($id)
    {
        try {
            $user = User::with(['roles', 'permissions'])->findOrFail($id);
            $roles = Role::all();
            $permissions = Permission::all();
            
            // If it's an AJAX request, return JSON with HTML content
            if (request()->ajax()) {
                // Create the form HTML (you can extract this to a partial view later)
                $html = view('pages.admin.usersmanage', compact('user', 'roles', 'permissions'))->render();
                
                return response()->json([
                    'success' => true,
                    'html' => $html,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->roles->first()->name ?? 'No Role'
                    ]
                ]);
            }
            
            // For non-AJAX requests, redirect with edit_user parameter
            return redirect()->route('admin.usersmanage', ['edit_user' => $id]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching user for edit: ' . $e->getMessage());
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error loading user data: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'User not found.');
        }
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|string|exists:roles,name',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        try {
            DB::beginTransaction();

            $user = User::findOrFail($id);
            
            // Update basic user info
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Clear cache before role assignment
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            // Remove all existing roles and assign new role
            $user->syncRoles([]); // Clear all roles first
            $user->assignRole($request->role);

            // Handle custom permissions
            if ($request->has('permissions') && !empty($request->permissions)) {
                $user->syncPermissions($request->permissions);
            } else {
                // If no custom permissions selected, clear them to use role defaults
                $user->syncPermissions([]);
            }

            DB::commit();
            
            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true, 
                    'message' => 'User updated successfully!',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->roles->first()->name ?? 'No Role'
                    ]
                ]);
            }
            
            return redirect()->back()->with('success', 'User updated successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating user: ' . $e->getMessage());
            
            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating user: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error updating user: ' . $e->getMessage())->withInput();
        }
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'sometimes|string|min:6',
            'role' => 'required|string|exists:roles,name',
            'section_id' => 'required_if:role,student|exists:sections,id',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        try {
            DB::beginTransaction();

            // Set default password if not provided (for manual user creation)
            $password = $request->password ?? 'password123';

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($password), // Temporary password, will be updated
            ]);

            // Create role-specific record with ID
            $roleId = null;
            if ($request->role === 'student') {
                $student = Student::create([
                    'user_id' => $user->id,
                    'student_id' => $request->student_id ?? strtoupper(substr(md5(uniqid()), 0, 8)),
                    'first_name' => $request->first_name ?? $request->name,
                    'last_name' => $request->last_name ?? '',
                    'email_address' => $request->email,
                    'contact_number' => $request->contact_number ?? '0000000000',
                    'street_address' => $request->street_address ?? 'Default Address',
                    'barangay' => $request->barangay ?? 'Default Barangay',
                    'municipality_city' => $request->municipality_city ?? 'Default City',
                    'district_province' => $request->district_province ?? 'Default Province',
                    'sex' => $request->sex ?? 'Male',
                    'date_of_birth' => $request->date_of_birth ?? '2000-01-01',
                    'age' => $request->age ?? 24,
                    'civil_status' => $request->civil_status ?? 'Single',
                    'highest_grade_completed' => $request->highest_grade_completed ?? 'High School',
                    'nationality' => $request->nationality ?? 'Filipino',
                    'section_id' => $request->section_id ?? 1,
                ]);
                $roleId = $student->student_id;
            } elseif ($request->role === 'teacher') {
                $teacher = Teacher::create([
                    'user_id' => $user->id,
                    'teacher_id' => $request->teacher_id ?? strtoupper(substr(md5(uniqid()), 0, 8)),
                    'first_name' => $request->first_name ?? $request->name,
                    'last_name' => $request->last_name ?? '',
                    'email_address' => $request->email,
                    'contact_number' => $request->contact_number ?? '0000000000',
                    'department' => $request->department ?? 'Default Department',
                    'position' => $request->position ?? 'Default Position',
                    'employment_status' => $request->employment_status ?? 'Active',
                    'educational_attainment' => $request->educational_attainment ?? 'Bachelor\'s Degree',
                    'specialization' => $request->specialization ?? 'General',
                    'years_of_experience' => $request->years_of_experience ?? 0,
                    'street_address' => $request->street_address ?? 'Default Address',
                    'barangay' => $request->barangay ?? 'Default Barangay',
                    'municipality_city' => $request->municipality_city ?? 'Default City',
                    'district_province' => $request->district_province ?? 'Default Province',
                    'sex' => $request->sex ?? 'Male',
                    'date_of_birth' => $request->date_of_birth ?? '1980-01-01',
                    'age' => $request->age ?? 44,
                    'civil_status' => $request->civil_status ?? 'Married',
                ]);
                $roleId = $teacher->teacher_id;
            } elseif ($request->role === 'admin') {
                $admin = Admin::create([
                    'user_id' => $user->id,
                    'admin_id' => $request->admin_id ?? strtoupper(substr(md5(uniqid()), 0, 8)),
                    'first_name' => $request->first_name ?? $request->name,
                    'last_name' => $request->last_name ?? '',
                    'email_address' => $request->email,
                    'contact_number' => $request->contact_number ?? '0000000000',
                ]);
                $roleId = $admin->admin_id;
            }

            // Update user password to use the role-specific ID
            if ($roleId) {
                $user->update([
                    'password' => Hash::make($roleId)
                ]);
            }

            // Clear cache before role assignment
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            // Assign role with error checking
            try {
                $user->assignRole($request->role);
                \Log::info("Role '{$request->role}' assigned to user {$user->id} ({$user->name})");
            } catch (\Exception $e) {
                \Log::error("Failed to assign role '{$request->role}' to user {$user->id}: " . $e->getMessage());
                throw $e;
            }

            // Verify role was assigned
            if (!$user->hasRole($request->role)) {
                \Log::error("Role verification failed for user {$user->id} - role '{$request->role}' not assigned");
                throw new \Exception("Failed to assign role '{$request->role}' to user");
            }

            // Assign custom permissions if provided
            if ($request->has('permissions') && !empty($request->permissions)) {
                $user->givePermissionTo($request->permissions);
            }

            DB::commit();

            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User created successfully!',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->roles->first()->name ?? 'No Role'
                    ]
                ]);
            }

            return redirect()->route('admin.usersmanage')->with('success', 'User created successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating user: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating user: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error creating user: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Don't allow deleting yourself
            if ($user->id === auth()->id()) {
                if (request()->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You cannot delete your own account.'
                    ], 400);
                }
                return redirect()->back()->with('error', 'You cannot delete your own account.');
            }

            // Clear permissions and roles before deleting
            $user->syncRoles([]);
            $user->syncPermissions([]);
            
            $user->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User deleted successfully!'
                ]);
            }

            return redirect()->route('admin.usersmanage')->with('success', 'User deleted successfully!');
            
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting user: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error deleting user: ' . $e->getMessage());
        }
    }

    public function usersList()
    {
        $users = User::with('roles')->paginate(15);
        return view('admin.usersmanage', compact('users'));
    }

    public function batchUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
            'role' => 'required|string|exists:roles,name'
        ]);

        try {
            // Handle batch upload logic here
            // This is a placeholder - you'll need to implement Excel reading
            
            return redirect()->route('admin.usersmanage')->with('success', 'Batch upload completed successfully!');
            
        } catch (\Exception $e) {
            Log::error('Error in batch upload: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error in batch upload: ' . $e->getMessage());
        }
    }

    // Additional method for getting users data (used in view)
    public function getUsersData()
    {
        return [
            'totalUsers' => User::count(),
            'adminCount' => User::role('admin')->count(),
            'teacherCount' => User::role('teacher')->count(), 
            'studentCount' => User::role('student')->count()
        ];
    }

    // Method to handle AJAX user creation modal
    public function createUserModal()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        
        if (request()->ajax()) {
            $html = view('pages.admin.partials.create-user-form', compact('roles', 'permissions'))->render();
            return response()->json(['success' => true, 'html' => $html]);
        }
        
        return redirect()->route('admin.usersmanage');
    }

 //END OF USERMANAGEMENT


  // SIDEBAR DON'T TOUCH
    public function getSidebarData()
    {
        $user = Auth::user();
        $sidebarData = [
            'userName' => $user->name ?? 'Guest',
            'userRole' => 'No Role',
            'menuItems' => []
        ];

        if ($user) {
            // Check for role
            if (method_exists($user, 'getRoleNames') && $user->getRoleNames()->count() > 0) {
                $sidebarData['userRole'] = ucfirst($user->getRoleNames()->first());
            } elseif (method_exists($user, 'hasRole')) {
                if ($user->hasRole('admin')) {
                    $sidebarData['userRole'] = 'Admin';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-dashboard'],
                        ['name' => 'User Management', 'route' => 'admin.usersmanage', 'icon' => 'fa-users']
                    ];
                } elseif ($user->hasRole('teacher')) {
                    $sidebarData['userRole'] = 'Teacher';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'teacher', 'icon' => 'fa-dashboard']
                    ];
                } elseif ($user->hasRole('student')) {
                    $sidebarData['userRole'] = 'Student';
                    $sidebarData['menuItems'] = [
                        ['name' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'fa-dashboard']
                    ];
                }
            }
        }

        return $sidebarData;
    }
    // End of SIDEBAR DON'T TOUCH


}
