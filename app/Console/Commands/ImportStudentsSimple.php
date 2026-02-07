<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Student;
use App\Models\Section;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ImportStudentsSimple extends Command
{
    protected $signature = 'students:import-simple {file?}';
    protected $description = 'Simple CSV import for students';

    public function handle()
    {
        $filePath = $this->argument('file') ?? 'diploma-portal/test_students.csv';

        if (!file_exists($filePath)) {
            $this->error("File not found: $filePath");
            return 1;
        }

        $handle = fopen($filePath, 'r');
        $headers = fgetcsv($handle, 1000, ',');

        // Convert headers to lowercase for case-insensitive matching
        $headers = array_map('strtolower', array_map('trim', $headers));

        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        $count = 0;
        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            if (count($data) < count($headers)) continue;

            // Combine headers with data
            $row = array_combine($headers, $data);
            if (!$row) continue;

            $studentId = $row['student_id'] ?? '';
            $lastName = $row['last_name'] ?? '';
            $firstName = $row['first_name'] ?? '';
            $middleName = $row['middle_name'] ?? null;
            $extensionName = $row['extension_name'] ?? null;
            $email = $row['email_address'] ?? '';
            $contactNumber = $row['contact_number'] ?? 'N/A';
            $sectionName = $row['section'] ?? '';
            $sex = $row['sex'] ?? 'Male';
            $age = $row['age'] ?? 18;
            $civilStatus = $row['civil_status'] ?? 'Single';
            $dateOfBirth = $row['date_of_birth'] ?? now()->subYears(18)->format('Y-m-d');
            $highestGrade = $row['highest_grade_completed'] ?? 'Grade 12';
            $streetNo = $row['street_no'] ?? '';
            $streetAddress = $row['street_address'] ?? 'N/A';
            $barangay = $row['barangay'] ?? 'N/A';
            $municipalityCity = $row['municipality_city'] ?? 'N/A';
            $districtProvince = $row['district_province'] ?? 'N/A';

            $password = $studentId; // Use student_id as password

            // Construct full name
            $fullName = trim($firstName . ' ' . ($middleName ?? '') . ' ' . $lastName . ' ' . ($extensionName ?? ''));
            $fullName = preg_replace('/\s+/', ' ', $fullName); // Remove extra spaces

            if (empty($studentId) || empty($firstName) || empty($lastName) || empty($email)) continue;

            // Check duplicates
            if (User::where('email', $email)->exists() || Student::where('student_id', $studentId)->exists()) {
                continue;
            }

            // Find or create section
            $section = null;
            if (!empty($sectionName)) {
                $section = Section::firstOrCreate([
                    'name' => $sectionName
                ], [
                    'batch' => 'BATCH ' . date('Y'),
                    'code' => strtoupper(substr($sectionName, 0, 3))
                ]);
            }
            if (!$section) {
                $section = Section::first() ?? Section::create(['name' => 'Default Section', 'batch' => 'BATCH 2024', 'code' => 'DEF']);
            }

            $user = User::create([
                'name' => $fullName,
                'email' => $email,
                'password' => Hash::make($password),
            ]);
            $user->assignRole($studentRole);

            Student::create([
                'user_id' => $user->id,
                'student_id' => $studentId,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'middle_name' => $middleName,
                'extension_name' => $extensionName,
                'email_address' => $email,
                'contact_number' => $contactNumber,
                'section_id' => $section->id,
                'sex' => $sex,
                'date_of_birth' => $dateOfBirth,
                'age' => $age,
                'civil_status' => $civilStatus,
                'highest_grade_completed' => $highestGrade,
                'nationality' => 'Filipino',
                'street_no' => $streetNo,
                'street_address' => $streetAddress,
                'barangay' => $barangay,
                'municipality_city' => $municipalityCity,
                'district_province' => $districtProvince,
            ]);

            $count++;
        }

        fclose($handle);
        $this->info("Imported $count students");
        return 0;
    }
    
    private function parseName($name)
    {
        $parts = explode(' ', trim($name));
        return [
            'first' => $parts[0] ?? '',
            'middle' => count($parts) > 2 ? implode(' ', array_slice($parts, 1, -1)) : '',
            'last' => $parts[count($parts) - 1] ?? '',
        ];
    }
}
