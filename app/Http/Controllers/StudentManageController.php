<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Section;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

class StudentManageController extends Controller
{
    /**
     * Display a listing of students with filtering and search capabilities.
     */
    public function index(Request $request)
    {
        $query = Student::with(['section', 'user']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('first_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('middle_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('contact_number', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email_address', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Filter by batch
        if ($request->has('batch') && $request->batch) {
            $query->whereHas('section', function ($q) use ($request) {
                $q->where('batch', $request->batch);
            });
        }

        // Filter by section
        if ($request->has('section_id') && $request->section_id) {
            $query->where('section_id', $request->section_id);
        }

        // Order by last name, then first name
        $query->orderBy('last_name', 'asc')->orderBy('first_name', 'asc');

        // Paginate results
        $students = $query->paginate(15)->appends($request->query());

        // Get unique batches from sections
        $batches = Section::select('batch')->distinct()->whereNotNull('batch')->orderBy('batch')->get();
        $sections = Section::orderBy('name')->get();

        return view('pages.admin.student-manage.index', compact('students', 'batches', 'sections'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $sections = Section::orderBy('name')->get();
        return view('pages.admin.student-manage.create', compact('sections'));
    }

    /**
     * Store a newly created student and corresponding user.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'extension_name' => 'nullable|string|max:10',
            'contact_number' => 'required|string|max:20|unique:students,contact_number',
            'email_address' => 'required|email|max:255|unique:students,email_address|unique:users,email',
            'street_no' => 'nullable|string|max:10',
            'street_address' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'municipality_city' => 'required|string|max:255',
            'district_province' => 'required|string|max:255',
            'sex' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date|before:today',
            'age' => 'required|integer|min:1|max:150',
            'civil_status' => 'required|in:Single,Married,Divorced,Widowed',
            'highest_grade_completed' => 'required|string|max:255',
            'nationality' => 'required|string|max:255',
            'section_id' => 'required|exists:sections,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Create full name for user table
            $fullName = trim($request->first_name . ' ' . 
                           ($request->middle_name ? $request->middle_name . ' ' : '') . 
                           $request->last_name . 
                           ($request->extension_name ? ' ' . $request->extension_name : ''));

            // Create user record first
            $user = User::create([
                'name' => $fullName,
                'email' => $request->email_address,
                'password' => bcrypt($request->student_id), // Use student_id as password
                'role' => 'student'
            ]);

            // Create student record with user_id
            $studentData = $request->all();
            $studentData['user_id'] = $user->id;
            
            Student::create($studentData);

            DB::commit();
            
            return redirect()->route('student-manage.index')
                ->with('success', 'Student created successfully!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Failed to create student. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        $student->load(['section', 'user']);
        return view('pages.admin.student-manage.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        $sections = Section::orderBy('name')->get();
        return view('pages.admin.student-manage.edit', compact('student', 'sections'));
    }

    /**
     * Update the specified student and corresponding user.
     */
    /**
     * Update the specified student and corresponding user.
     */
    public function update(Request $request, $id)
    {
        // Find the student with user relationship
        $student = Student::with('user')->findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'extension_name' => 'nullable|string|max:10',
            'contact_number' => 'required|string|max:20|unique:students,contact_number,' . $student->id,
            'email_address' => 'required|email|max:255|unique:students,email_address,' . $student->id . '|unique:users,email,' . ($student->user_id ?? 0),
            'street_no' => 'nullable|string|max:10',
            'street_address' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'municipality_city' => 'required|string|max:255',
            'district_province' => 'required|string|max:255',
            'sex' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date|before:today',
            'age' => 'required|integer|min:1|max:150',
            'civil_status' => 'required|in:Single,Married,Divorced,Widowed',
            'highest_grade_completed' => 'required|string|max:255',
            'nationality' => 'required|string|max:255',
            'section_id' => 'required|exists:sections,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the validation errors.');
        }

        try {
            DB::beginTransaction();

            // Update student record with individual name fields
            $student->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->middle_name,
                'extension_name' => $request->extension_name,
                'contact_number' => $request->contact_number,
                'email_address' => $request->email_address,
                'street_no' => $request->street_no,
                'street_address' => $request->street_address,
                'barangay' => $request->barangay,
                'municipality_city' => $request->municipality_city,
                'district_province' => $request->district_province,
                'sex' => $request->sex,
                'date_of_birth' => $request->date_of_birth,
                'age' => $request->age,
                'civil_status' => $request->civil_status,
                'highest_grade_completed' => $request->highest_grade_completed,
                'nationality' => $request->nationality,
                'section_id' => $request->section_id
            ]);

            // IMPORTANT: Update the linked User record to keep data synchronized
            if ($student->user) {
                // Construct full name from individual components
                $fullName = trim($request->first_name . ' ' . 
                               ($request->middle_name ? $request->middle_name . ' ' : '') . 
                               $request->last_name . 
                               ($request->extension_name ? ' ' . $request->extension_name : ''));

                // Update user record with synchronized data
                $student->user->update([
                    'name' => $fullName,  // Combines first, middle, last, extension
                    'email' => $request->email_address  // Keep email synchronized
                ]);
            }

            DB::commit();

            return redirect()->route('student-manage.index')
                ->with('success', 'Student updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            \Log::error('Student update failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to update student. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified student and corresponding user.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $student = Student::with('user')->findOrFail($id);

            // Delete corresponding user if exists
            if ($student->user) {
                $student->user->delete();
            }

            // Delete student
            $student->delete();

            DB::commit();

            return redirect()->route('student-manage.index')
                ->with('success', 'Student deleted successfully!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->route('student-manage.index')
                ->with('error', 'Failed to delete student. Please try again.');
        }
    }

    /**
     * Get students by section (for AJAX requests).
     */
    public function getBySection($section_id)
    {
        $students = Student::where('section_id', $section_id)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'middle_name']);

        return response()->json($students);
    }

    /**
     * Bulk actions for students and their corresponding users.
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete,move_section',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'new_section_id' => 'required_if:action,move_section|exists:sections,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            DB::beginTransaction();

            $studentIds = $request->student_ids;
            $action = $request->action;

            switch ($action) {
                case 'delete':
                    // Get students with their user relationships
                    $students = Student::with('user')->whereIn('id', $studentIds)->get();

                    // Delete corresponding users
                    $userIds = $students->pluck('user.id')->filter();
                    if ($userIds->count() > 0) {
                        User::whereIn('id', $userIds)->delete();
                    }

                    // Delete students
                    $deletedCount = Student::whereIn('id', $studentIds)->delete();

                    DB::commit();

                    return redirect()->back()
                        ->with('success', "{$deletedCount} student(s) and their user accounts deleted successfully!");

                case 'move_section':
                    $updatedCount = Student::whereIn('id', $studentIds)
                        ->update(['section_id' => $request->new_section_id]);
                    $sectionName = Section::find($request->new_section_id)->name;

                    DB::commit();

                    return redirect()->back()
                        ->with('success', "{$updatedCount} student(s) moved to {$sectionName} successfully!");
            }

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Failed to perform bulk action. Please try again.');
        }
    }

    /**
     * Show the batch upload page.
     */
    public function showBatchUpload()
    {
        return view('pages.admin.students.batch-upload');
    }

    /**
     * Download CSV template with columns matching the students table.
     */
    public function downloadTemplate()
    {
        // Get the fillable columns from Student model, excluding user_id and section_id
        $fillableColumns = [
            'student_id',
            'last_name',
            'first_name',
            'middle_name',
            'extension_name',
            'contact_number',
            'email_address',
            'street_no',
            'street_address',
            'barangay',
            'municipality_city',
            'district_province',
            'sex',
            'date_of_birth',
            'age',
            'civil_status',
            'highest_grade_completed',
            'nationality',
            'section'
        ];

        // Create CSV content with headers
        $csvContent = implode(',', $fillableColumns) . "\n";

        // Add a sample row with example data
        $sampleData = [
            'STU001',
            'Dela Cruz',
            'Juan',
            '',
            'Jr.',
            '9123456789',
            'juan.delacruz@student.edu',
            '',
            'N/A',
            'N/A',
            'N/A',
            'N/A',
            'Male',
            '2006-01-01',
            '18',
            'Single',
            'Grade 12',
            'Filipino',
            'BSIT 3A'
        ];

        $csvContent .= implode(',', $sampleData) . "\n";

        // Return CSV response
        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students_template.csv"',
        ]);
    }

    /**
     * Handle batch upload of students from CSV file.
     */
    public function batchUpload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $file = $request->file('csv_file');
            \Illuminate\Support\Facades\Log::info('Starting batch upload with file: ' . $file->getClientOriginalName());

            // Import the CSV using Laravel Excel
            $import = new StudentsImport();
            Excel::import($import, $file);

            $results = $import->getResults();

            $message = "Import completed. ";
            $message .= "Successful: {$results['successful']}, ";
            $message .= "Duplicates: {$results['duplicates']}, ";
            $message .= "Errors: {$results['errors']}";

            if ($results['errors'] > 0) {
                $message .= "\n\nError details:\n" . implode("\n", $results['errors_list']);
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to import CSV file. Error: ' . $e->getMessage());
        }
    }
}
