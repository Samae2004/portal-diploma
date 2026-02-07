<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignTeacherRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assign:teacher-role {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign teacher role to a user or create a teacher user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        if (!$email) {
            $this->info('No email provided. Creating default teacher user...');
            $email = 'teacher@example.com';
        }

        // Ensure teacher role exists
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);

        // Find or create user
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->info("Creating user: {$email}");
            $user = User::create([
                'name' => 'Teacher User',
                'email' => $email,
                'password' => bcrypt('password123'),
            ]);
        }

        // Assign role if not already assigned
        if (!$user->hasRole('teacher')) {
            $user->assignRole($teacherRole);
            $this->info("Assigned teacher role to: {$email}");
        } else {
            $this->info("User {$email} already has teacher role");
        }

        $this->info('Teacher role assignment completed!');
        $this->info("Login credentials: {$email} / password123");

        return Command::SUCCESS;
    }
}
