<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Student;
use Spatie\Permission\Models\Role;

class AssignStudentRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assign:student-role {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign student role to users who have student profiles but no role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        // Ensure student role exists
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        if ($email) {
            // Assign role to specific user
            $user = User::where('email', $email)->first();

            if (!$user) {
                $this->error("User with email {$email} not found.");
                return Command::FAILURE;
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                $this->error("User {$email} does not have a student profile.");
                return Command::FAILURE;
            }

            if (!$user->hasRole('student')) {
                $user->assignRole($studentRole);
                $this->info("Assigned student role to: {$email}");
            } else {
                $this->info("User {$email} already has student role");
            }

        } else {
            // Assign role to all users with student profiles but no role
            $studentsWithoutRole = Student::whereDoesntHave('user.roles')->with('user')->get();

            if ($studentsWithoutRole->isEmpty()) {
                $this->info('No students found without roles.');
                return Command::SUCCESS;
            }

            $this->info("Found {$studentsWithoutRole->count()} students without roles. Assigning roles...");

            $bar = $this->output->createProgressBar($studentsWithoutRole->count());
            $bar->start();

            foreach ($studentsWithoutRole as $student) {
                $student->user->assignRole($studentRole);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info('All students have been assigned the student role!');
        }

        return Command::SUCCESS;
    }
}
