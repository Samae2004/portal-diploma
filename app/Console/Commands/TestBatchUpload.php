<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Imports\StudentsImport;

class TestBatchUpload extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:batch-upload {file?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the batch upload functionality with the sample CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file') ?: storage_path('app/sample_students.csv');

        if (!file_exists($filePath)) {
            $this->error("File {$filePath} does not exist.");
            return 1;
        }

        $this->info("Testing batch upload with file: {$filePath}");

        try {
            // Import students
            $import = new StudentsImport;
            $import->importFromFile($filePath);

            // Get results
            $results = $import->getResults();

            $this->info("Upload completed!");
            $this->info("Successful: {$results['success']}");
            $this->info("Failed: {$results['failed']}");

            if (!empty($results['errors'])) {
                $this->error("Errors:");
                foreach ($results['errors'] as $error) {
                    $this->error("- Row " . ($error['row'] ?? 'Unknown') . ": " . $error['error']);
                }
            }

            if (!empty($results['duplicates'])) {
                $this->warn("Duplicates:");
                foreach ($results['duplicates'] as $duplicate) {
                    $this->warn("- " . ($duplicate['student_id'] ?? $duplicate['email'] ?? 'Unknown') . ": " . $duplicate['error']);
                }
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("Error during batch upload: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
            return 1;
        }
    }
}
