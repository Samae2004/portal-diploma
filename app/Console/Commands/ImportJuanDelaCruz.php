<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Student;
use App\Models\Section;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ImportJuanDelaCruz extends Command
{
    protected $signature = 'students:import-juan';
    protected $description = 'Import Juan Dela Cruz as a student';

    public function handle()
    {
        $studentId = 'STU001';
        $fullName = 'Juan Dela Cruz';
        $email = 'juan.delacruz@student.edu';
        $password = 'STU001';
        $courseProgram = 'BSIT';
        $yearSection = '3A';
        $contactNumber = '09123456789';

        $this->info('Importing Juan Dela Cruz...');

        // Check if user already exists
        $existingUser = User::where('email', $email)->first();
        if ($existingUser) {
            $this->warn('User with email ' . $email . ' already exists.');
            // Check if already a student
            if ($existingUser->student) {
                $this->info('User is already a student.');
                return 0;
            } else {
                // Assign student role and create student profile
                $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
                $existingUser->assignRole($studentRole);
                $section = Section::firstOrCreate(['name' => $courseProgram . ' ' . $yearSection, 'batch' => 'BATCH ' . date('Y')], ['code' => 'B' . $yearSection]);
                Student::create([
                    'user_id' => $existingUser->id,
                    'first_name' => 'Juan',
                    'last_name' => 'Dela Cruz',
                    'middle_name' => null,
                    'email_address' => $email,
                    'contact_number' => $contactNumber,
                    'section_id' => $section->id,
                    'sex' => 'Male',
                    'date_of_birth' => now()->subYears(18)->format('Y-m-d'),
                    'age' => 18,
                    'civil_status' => 'Single',
                    'highest_grade_completed' => 'Grade 12',
                    'nationality' => 'Filipino',
                    'street_no' => '',
                    'street_address' => 'N/A',
                    'barangay' => 'N/A',
                    'municipality_city' => 'N/A',
                    'district_province' => 'N/A',
                ]);
                $this->info('Assigned student role and created student profile for existing user.');
                return 0;
            }
        }

        // Create new user
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $section = Section::firstOrCreate(['name' => $courseProgram . ' ' . $yearSection, 'batch' => 'BATCH ' . date('Y')], ['code' => 'B' . $yearSection]);

        $user = User::create([
            'name' => $studentId,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $user->assignRole($studentRole);

        Student::create([
            'user_id' => $user->id,
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'middle_name' => null,
            'email_address' => $email,
            'contact_number' => $contactNumber,
            'section_id' => $section->id,
            'sex' => 'Male',
            'date_of_birth' => now()->subYears(18)->format('Y-m-d'),
            'age' => 18,
            'civil_status' => 'Single',
            'highest_grade_completed' => 'Grade 12',
            'nationality' => 'Filipino',
            'street_no' => '',
            'street_address' => 'N/A',
            'barangay' => 'N/A',
            'municipality_city' => 'N/A',
            'district_province' => 'N/A',
        ]);

        $this->info('Juan Dela Cruz imported successfully.');
        return 0;
    }
}
