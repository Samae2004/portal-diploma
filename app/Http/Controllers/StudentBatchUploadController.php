<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;

class StudentBatchUploadController extends Controller
{
    public function index()
    {
        return view('pages.admin.student-manage.batch-upload');
    }

    public function downloadTemplate(Request $request)
    {
        $role = $request->query('role', 'student');

        $templatePath = public_path("templates/{$role}_template.csv");

        if (!file_exists($templatePath)) {
            abort(404, 'Template file not found');
        }

        return Response::download($templatePath, "{$role}_template.csv");
    }

    public function upload(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
            ]);

            $file = $request->file('file');

            // Determine role from the file name or use default
            $role = $request->input('role', 'student');

            // Simple CSV import without Excel package
            $import = new \App\Imports\StudentsImport($role);

            // Read CSV file manually
            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                throw new \Exception("Could not open uploaded file");
            }

            // Read header row
            $headers = fgetcsv($handle);
            if ($headers === false) {
                throw new \Exception("Could not read header row");
            }

            $rowCount = 0;
            while (($row = fgetcsv($handle)) !== false) {
                $rowCount++;
                // Convert CSV row to associative array using headers as keys
                $data = [];
                foreach ($headers as $index => $header) {
                    $data[$header] = $row[$index] ?? '';
                }

                // Import the row
                $import->model($data);
            }

            fclose($handle);

            $results = $import->getResults();

            // Determine if upload was successful
            $isSuccessful = $results['success'] > 0 && $results['failed'] == 0;

            if ($isSuccessful) {
                // Success: redirect to student list with success message
                return redirect()->route('student-manage.index')
                    ->with('success', 'Students uploaded successfully! ' . $results['success'] . ' student(s) added.');
            } else {
                // Error: redirect back with error details
                $errorMessage = 'Upload failed. ';
                if ($results['failed'] > 0) {
                    $errorMessage .= $results['failed'] . ' record(s) failed. ';
                }
                if ($results['duplicates'] > 0) {
                    $errorMessage .= $results['duplicates'] . ' duplicate(s) found. ';
                }
                if (!empty($results['errors'])) {
                    $errorMessage .= 'Errors: ' . implode(', ', $results['errors']);
                }

                return redirect()->back()
                    ->with('error', $errorMessage)
                    ->withInput();
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->with('error', 'Validation failed: ' . $e->getMessage())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Batch upload error: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'An error occurred while processing the file: ' . $e->getMessage())
                ->withInput();
        }
    }
}
