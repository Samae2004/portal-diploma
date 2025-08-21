<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or get the 'teacher' role
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);

        // Create the teacher user
        $teacher = User::updateOrCreate(
            ['email' => 'teacher@example.com'], // Change this email as needed
            [
                'name' => 'Teacher User',
                'password' => Hash::make('password123'), // Change this password as needed
            ]
        );

        // Assign the teacher role
        if (!$teacher->hasRole('teacher')) {
            $teacher->assignRole($teacherRole);
        }

        $this->command->info('Teacher user created: teacher@example.com / password123');
    }
}