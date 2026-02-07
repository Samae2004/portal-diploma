<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\User;

class CheckStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check students in database and their login credentials';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking students in database...');

        $students = Student::with('user')->get();

        if ($students->isEmpty()) {
            $this->warn('No students found in database.');
            return;
        }

        $this->table(
            ['ID', 'Student ID', 'Name Field', 'Email', 'Password Hint', 'Role', 'Type'],
            $students->map(function ($student) {
                $user = $student->user;
                $passwordHint = 'Check import logic';
                $type = 'Seeded';

                // For students with student_id, password is student_id
                if ($student->student_id) {
                    $passwordHint = $student->student_id;
                    $type = 'Batch Uploaded';
                } else {
                    // For seeded students, password is password123
                    $passwordHint = 'password123';
                    $type = 'Seeded';
                }

                return [
                    $student->id,
                    $student->student_id ?? 'N/A',
                    $user->name,
                    $user->email,
                    $passwordHint,
                    $user->getRoleNames()->implode(', '),
                    $type
                ];
            })
        );

        $batchUploaded = $students->filter(function ($student) {
            return $student->student_id !== null;
        });

        $seeded = $students->filter(function ($student) {
            return $student->student_id === null;
        });

        $this->info("Total students: {$students->count()}");
        $this->info("Seeded students: {$seeded->count()}");
        $this->info("Batch uploaded students: {$batchUploaded->count()}");
    }
}
