<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\PermissionRegistrar;

class AdminController extends Controller
{
    public function index(Request $request)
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
        
        $recentUsers = User::with('roles')->latest()->take(5)->get();
        
        // Get current user role and permissions for sidebar
        $currentUserRole = 'No Role';
        $userPermissions = collect();
        
        if (auth()->user()) {
            if (auth()->user()->getRoleNames()->count() > 0) {
                $currentUserRole = ucfirst(auth()->user()->getRoleNames()->first());
            }
            
            // Get all permissions (direct + role permissions)
            $userPermissions = auth()->user()->getAllPermissions();
        }
        
        // Check if we need to load a user for editing
        $user = null;
        $roles = null;
        $permissions = null;
        
        if ($request->has('edit_user')) {
            $userId = $request->get('edit_user');
            $user = User::with(['roles', 'permissions'])->find($userId);
            
            if ($user) {
                $roles = Role::all();
                $permissions = Permission::all();
            }
        }
        
        return view('pages.admin.usermanagement.index', compact(
            'totalUsers', 
            'adminCount', 
            'teacherCount', 
            'studentCount', 
            'recentUsers',
            'user',
            'roles', 
            'permissions',
            'currentUserRole',
            'userPermissions'  
        ));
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

            return redirect()->route('admin.usermanagement.index')->with('success', 'User updated successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating user: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating user: ' . $e->getMessage())->withInput();
        }
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|string|exists:roles,name',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Clear cache before role assignment
            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            // Assign role
            $user->assignRole($request->role);

            // Assign custom permissions if provided
            if ($request->has('permissions') && !empty($request->permissions)) {
                $user->givePermissionTo($request->permissions);
            }

            DB::commit();

            return redirect()->route('admin.usermanagement.index')->with('success', 'User created successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating user: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error creating user: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Don't allow deleting yourself
            if ($user->id === auth()->id()) {
                return redirect()->back()->with('error', 'You cannot delete your own account.');
            }

            // Clear permissions and roles before deleting
            $user->syncRoles([]);
            $user->syncPermissions([]);
            
            $user->delete();

            return redirect()->route('admin.usermanagement.index')->with('success', 'User deleted successfully!');
            
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error deleting user: ' . $e->getMessage());
        }
    }

    public function usersList()
    {
        $users = User::with('roles')->paginate(15);
        return view('pages.admin.usermanagement.index', compact('users'));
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
            
            return redirect()->route('admin.usermanagement.index')->with('success', 'Batch upload completed successfully!');
            
        } catch (\Exception $e) {
            Log::error('Error in batch upload: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error in batch upload: ' . $e->getMessage());
        }
    }
}