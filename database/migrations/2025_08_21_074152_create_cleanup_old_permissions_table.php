<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Clear all existing permissions and role-permission relationships
        // This will allow the new seeder to create fresh permissions
        
        // Remove all permissions from roles
        $roles = Role::all();
        foreach ($roles as $role) {
            $role->permissions()->detach();
        }
        
        // Remove all direct permissions from users
        \DB::table('model_has_permissions')->delete();
        
        // Delete all existing permissions
        Permission::query()->delete();
        
        // Clear the permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
  
};