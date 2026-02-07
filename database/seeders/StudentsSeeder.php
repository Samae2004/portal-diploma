<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting Students seeding...');

        // Check if sections exist
        $agravante = Section::where('name', 'AGRAVANTE')->first();
        $amparado = Section::where('name', 'AMPARADO')->first();

        if (!$agravante || !$amparado) {
            $this->command->error('❌ Sections not found. Please run SectionsSeeder first.');
            $this->command->info('Run: php artisan db:seed --class=SectionsSeeder');
            return;
        }

        // Ensure student role exists
        $studentRole = Role::firstOrCreate([
            'name' => 'student',
            'guard_name' => 'web'
        ]);
        $this->command->info("🔧 Student role ensured: {$studentRole->name}");

        // Sample students data
        $studentsData = [
            // AGRAVANTE Section Students
            [
                'user_data' => [
                    'name' => 'Eliza Mae G. Econg',
                    'email' => 'elizamae.econg@student.com',
                    'password' => Hash::make('password123'),
                ],
                'student_data' => [
                    'student_id' => 'STU001',
                    'last_name' => 'Econg',
                    'first_name' => 'Eliza Mae',
                    'middle_name' => 'Grancapal',
                    'extension_name' => null,
                    'contact_number' => '0993-933-9834',
                    'email_address' => 'elizamae.econg@student.com',
                    'street_no' => '123',
                    'street_address' => 'Rizal Street',
                    'barangay' => 'Poblacion',
                    'municipality_city' => 'Cebu City',
                    'district_province' => 'Cebu',
                    'sex' => 'Female',
                    'date_of_birth' => '2000-05-15',
                    'age' => 24,
                    'civil_status' => 'Single',
                    'highest_grade_completed' => 'Grade 12',
                    'nationality' => 'Filipino',
                    'section_id' => $agravante->id,
                ],
            ],
            [
                'user_data' => [
                    'name' => 'Al Frances Bert Tinio',
                    'email' => 'Al.tinio@student.com',
                    'password' => Hash::make('password123'),
                ],
                'student_data' => [
                    'student_id' => 'STU002',
                    'last_name' => 'TINIO',
                    'first_name' => 'AL FRANCIS BERT',
                    'middle_name' => 'TUBOG',
                    'extension_name' => '',
                    'contact_number' => '09987654321',
                    'email_address' => 'Al.tinio@student.com',
                    'street_no' => '456',
                    'street_address' => 'Mabolo Street',
                    'barangay' => 'Mabolo',
                    'municipality_city' => 'Cebu City',
                    'district_province' => 'Cebu',
                    'sex' => 'Male',
                    'date_of_birth' => '1999-12-08',
                    'age' => 25,
                    'civil_status' => 'Single',
                    'highest_grade_completed' => 'Grade 12',
                    'nationality' => 'Filipino',
                    'section_id' => $agravante->id,
                ],
            ],
            // AMPARADO Section Students
            [
                'user_data' => [
                    'name' => 'Ana Rose Garcia',
                    'email' => 'ana.garcia@student.com',
                    'password' => Hash::make('password123'),
                ],
                'student_data' => [
                    'student_id' => 'STU003',
                    'last_name' => 'Garcia',
                    'first_name' => 'Ana',
                    'middle_name' => 'Rose',
                    'extension_name' => null,
                    'contact_number' => '09111222333',
                    'email_address' => 'ana.garcia@student.com',
                    'street_no' => '789',
                    'street_address' => 'Colon Street',
                    'barangay' => 'Santo Niño',
                    'municipality_city' => 'Cebu City',
                    'district_province' => 'Cebu',
                    'sex' => 'Female',
                    'date_of_birth' => '2001-03-22',
                    'age' => 23,
                    'civil_status' => 'Single',
                    'highest_grade_completed' => 'Grade 12',
                    'nationality' => 'Filipino',
                    'section_id' => $amparado->id,
                ],
            ],
            [
                'user_data' => [
                    'name' => 'Carlos Eduardo Mendoza III',
                    'email' => 'carlos.mendoza@student.com',
                    'password' => Hash::make('password123'),
                ],
                'student_data' => [
                    'student_id' => 'STU004',
                    'last_name' => 'Mendoza',
                    'first_name' => 'Carlos',
                    'middle_name' => 'Eduardo',
                    'extension_name' => 'III',
                    'contact_number' => '09444555666',
                    'email_address' => 'carlos.mendoza@student.com',
                    'street_no' => '321',
                    'street_address' => 'IT Park',
                    'barangay' => 'Lahug',
                    'municipality_city' => 'Cebu City',
                    'district_province' => 'Cebu',
                    'sex' => 'Male',
                    'date_of_birth' => '2000-09-10',
                    'age' => 24,
                    'civil_status' => 'Single',
                    'highest_grade_completed' => 'Grade 12',
                    'nationality' => 'Filipino',
                    'section_id' => $amparado->id,
                ],
            ],
        ];

        $created = 0;
        $skipped = 0;

        foreach ($studentsData as $data) {
            try {
                // Check if user already exists
                $existingUser = User::where('email', $data['user_data']['email'])->first();

                if ($existingUser) {
                    // Check if student profile already exists
                    $existingStudent = Student::where('user_id', $existingUser->id)->first();
                    if ($existingStudent) {
                        $this->command->warn("⚠️  Student profile already exists: {$data['user_data']['email']} - Skipping");
                        $skipped++;
                        continue;
                    }

                    // Create student profile for existing user
                    $data['student_data']['user_id'] = $existingUser->id;
                    $student = Student::create($data['student_data']);

                    $this->command->info("✅ Created student profile for existing user: {$student->full_name} ({$existingUser->email})");
                    $created++;
                    continue;
                }

                // Create user
                $user = User::create($data['user_data']);

                // Assign student role
                $user->assignRole($studentRole);

                // Create student profile
                $data['student_data']['user_id'] = $user->id;
                $student = Student::create($data['student_data']);

                $this->command->info("✅ Created student: {$student->full_name} ({$user->email})");
                $created++;

            } catch (\Exception $e) {
                $this->command->error("❌ Failed to create student: {$data['user_data']['name']} - " . $e->getMessage());
            }
        }

        $totalStudents = Student::count();
        $totalStudentUsers = User::role('student')->count();
        
        $this->command->info("🎉 Students seeding completed!");
        $this->command->info("📊 Created: {$created} | Skipped: {$skipped} | Total students: {$totalStudents}");
        $this->command->info("👤 Total users with student role: {$totalStudentUsers}");
    }
}