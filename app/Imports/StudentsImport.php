<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Admin;
use App\Models\Section;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class StudentsImport
{
    private $role;
    private $results = [
        'success' => 0,
        'failed' => 0,
        'duplicates' => 0,
        'errors' => []
    ];

    public function __construct($role = 'student')
    {
        $this->role = $role;
    }

    public function model(array $row)
    {
        \Illuminate\Support\Facades\Log::info('Importing row: ' . json_encode($row));
        try {
            DB::beginTransaction();

            // Determine format: simple (id, name, email) or full format
            $isSimpleFormat = isset($row['id']) && isset($row['name']) && isset($row['email']);

            if ($isSimpleFormat) {
                // Simple format: id, name, email
                $email = $row['email'];
                $studentId = $row['id'];
                $fullName = $row['name'];

                // Parse name into first and last name (simple split)
                $nameParts = explode(' ', $fullName, 2);
                $firstName = $nameParts[0];
                $lastName = $nameParts[1] ?? '';

                // Use defaults for missing fields
                $row = [
                    'student_id' => $studentId,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email_address' => $email,
                    'contact_number' => '0000000000', // Default
                    'street_address' => 'Default Address', // Default
                    'barangay' => 'Default Barangay', // Default
                    'municipality_city' => 'Default City', // Default
                    'district_province' => 'Default Province', // Default
                    'sex' => 'Male', // Default
                    'date_of_birth' => '2000-01-01', // Default
                    'age' => 24, // Default
                    'civil_status' => 'Single', // Default
                    'highest_grade_completed' => 'High School', // Default
                    'section' => 'Default Section', // Default
                ];
            } else {
                // Full format: use existing logic
                $requiredFields = ['email_address', 'student_id', 'first_name', 'last_name', 'contact_number', 'street_address', 'barangay', 'municipality_city', 'district_province', 'sex', 'date_of_birth', 'age', 'civil_status', 'highest_grade_completed', 'section'];
                $missingFields = [];
                foreach ($requiredFields as $field) {
                    if (!isset($row[$field]) || $row[$field] === null || $row[$field] === '') {
                        $missingFields[] = $field;
                    }
                }
                if (!empty($missingFields)) {
                    $this->results['errors'][] = "Missing required fields: " . implode(', ', $missingFields);
                    DB::rollBack();
                    return null;
                }
                $email = $row['email_address'];
                $studentId = $row['student_id'];
            }

            // Check if user already exists
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $this->results['duplicates']++;
                $this->results['errors'][] = "Email {$email} already exists";
                DB::rollBack();
                return null;
            }

            // Build full name for user
            $fullNameParts = array_filter([
                $row['first_name'],
                $row['middle_name'] ?? null,
                $row['last_name'],
                $row['extension_name'] ?? null
            ]);
            $fullName = implode(' ', $fullNameParts);

            // Create user
            $user = User::create([
                'name' => $fullName,
                'email' => $email,
                'password' => Hash::make($studentId),
            ]);
            \Illuminate\Support\Facades\Log::info('User created: ' . $user->id . ' for email: ' . $email);

            // Ensure role exists
            Role::firstOrCreate(['name' => $this->role]);

            // Assign role
            $user->assignRole($this->role);
            \Illuminate\Support\Facades\Log::info('Role assigned to user: ' . $user->id);

            // Create role-specific records
            if ($this->role === 'student') {
                // Find or create section
                $sectionName = trim($row['section']);
                $section = Section::where('name', $sectionName)->first();
                if (!$section) {
                    // Generate deterministic code and batch based on section name
                    $hash = md5($sectionName);
                    $code = strtoupper(substr($hash, 0, 1)); // Single character code
                    $batch = 'BATCH ' . (intval(substr($hash, 1, 2), 16) % 20 + 1); // BATCH 1-20

                    // Check if this combination already exists
                    $existingSection = Section::where('code', $code)->where('batch', $batch)->first();
                    if ($existingSection) {
                        // Use the existing section if it has the same code-batch combination
                        $section = $existingSection;
                    } else {
                        // Create new section
                        $section = Section::create([
                            'name' => $sectionName,
                            'code' => $code,
                            'batch' => $batch,
                        ]);
                    }
                }

                $student = Student::create([
                    'user_id' => $user->id,
                    'student_id' => $studentId,
                    'last_name' => $row['last_name'],
                    'first_name' => $row['first_name'],
                    'middle_name' => $row['middle_name'] ?? null,
                    'extension_name' => $row['extension_name'] ?? null,
                    'contact_number' => $row['contact_number'],
                    'email_address' => $email,
                    'street_no' => $row['street_no'] ?? null,
                    'street_address' => $row['street_address'],
                    'barangay' => $row['barangay'],
                    'municipality_city' => $row['municipality_city'],
                    'district_province' => $row['district_province'],
                    'sex' => $row['sex'],
                    'date_of_birth' => $row['date_of_birth'],
                    'age' => $row['age'],
                    'civil_status' => $row['civil_status'],
                    'highest_grade_completed' => $row['highest_grade_completed'],
                    'nationality' => $row['nationality'] ?? 'Filipino',
                    'section_id' => $section->id,
                ]);
                \Illuminate\Support\Facades\Log::info('Student created: ' . $student->id . ' for user: ' . $user->id);
            } elseif ($this->role === 'teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                    'teacher_id' => $studentId, // Assuming same field for teacher
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'email_address' => $email,
                ]);
            } elseif ($this->role === 'admin') {
                Admin::create([
                    'user_id' => $user->id,
                    'admin_id' => $studentId,
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'middle_name' => $row['middle_name'] ?? null,
                    'extension_name' => $row['extension_name'] ?? null,
                    'email_address' => $email,
                    'contact_number' => $row['contact_number'] ?? '0000000000',
                ]);
            }

            DB::commit();
            $this->results['success']++;
            \Illuminate\Support\Facades\Log::info('Student and user created successfully: ' . $email);

            return $user;

        } catch (Throwable $e) {
            DB::rollBack();
            $this->results['failed']++;
            $this->results['errors'][] = "Error creating user {$email}: " . $e->getMessage();
            Log::error('Student import error: ' . $e->getMessage());
            return null;
        }
    }

    public function rules(): array
    {
        // For simple format (id, name, email), we only validate these fields
        // For full format, we validate all fields
        // Since validation happens before model(), we need to be flexible
        return [
            // Simple format fields
            'id' => 'sometimes|required|string|max:255',
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:users,email',
            // Full format fields
            'student_id' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'first_name' => 'sometimes|required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'extension_name' => 'nullable|string|max:255',
            'contact_number' => 'sometimes|required|string|max:255',
            'email_address' => 'sometimes|required|email|max:255|unique:users,email',
            'street_no' => 'nullable|string|max:255',
            'street_address' => 'sometimes|required|string|max:255',
            'barangay' => 'sometimes|required|string|max:255',
            'municipality_city' => 'sometimes|required|string|max:255',
            'district_province' => 'sometimes|required|string|max:255',
            'sex' => 'sometimes|required|in:Male,Female',
            'date_of_birth' => 'sometimes|required|date',
            'age' => 'sometimes|required|integer|min:0',
            'civil_status' => 'sometimes|required|in:Single,Married,Divorced,Widowed',
            'highest_grade_completed' => 'sometimes|required|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'section' => 'sometimes|required|string|max:255',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'student_id.required' => 'Student ID field is required',
            'last_name.required' => 'Last name field is required',
            'first_name.required' => 'First name field is required',
            'contact_number.required' => 'Contact number field is required',
            'email_address.required' => 'Email address field is required',
            'email_address.email' => 'Email address must be a valid email',
            'email_address.unique' => 'Email address already exists in the system',
            'street_address.required' => 'Street address field is required',
            'barangay.required' => 'Barangay field is required',
            'municipality_city.required' => 'Municipality/City field is required',
            'district_province.required' => 'District/Province field is required',
            'sex.required' => 'Sex field is required',
            'sex.in' => 'Sex must be either Male or Female',
            'date_of_birth.required' => 'Date of birth field is required',
            'date_of_birth.date' => 'Date of birth must be a valid date',
            'age.required' => 'Age field is required',
            'age.integer' => 'Age must be a number',
            'age.min' => 'Age must be at least 0',
            'civil_status.required' => 'Civil status field is required',
            'civil_status.in' => 'Civil status must be Single, Married, Divorced, or Widowed',
            'highest_grade_completed.required' => 'Highest grade completed field is required',
            'section.required' => 'Section field is required',
        ];
    }

    public function onError(Throwable $e)
    {
        $this->results['failed']++;
        $this->results['errors'][] = 'Import error: ' . $e->getMessage();
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->results['failed']++;
            $this->results['errors'][] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
        }
    }

    public function getResults()
    {
        return $this->results;
    }
}
