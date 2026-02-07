<?php

namespace App\Console\Commands;

use App\Imports\StudentsImport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportStudentsFromCsv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:import-from-csv {file?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import students from a CSV file (default: C:/Users/Eli/Downloads/students_template (1).csv)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file') ?? 'test_students.csv';

        $this->info("Starting students import from: {$filePath}");

        if (!file_exists($filePath)) {
            $this->error("CSV file not found: {$filePath}");
            return 1;
        }

        // Switch to MySQL connection
        \Illuminate\Support\Facades\DB::setDefaultConnection('mysql');
        \Illuminate\Support\Facades\DB::reconnect();

        try {
            // Read CSV file manually
            $rows = [];
            if (($handle = fopen($filePath, "r")) !== FALSE) {
                $headers = fgetcsv($handle, 1000, ",");
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $row = array_combine($headers, $data);
                    $rows[] = $row;
                }
                fclose($handle);
            }

            $import = new StudentsImport;
            foreach ($rows as $row) {
                $import->model($row);
            }

            $results = $import->getResults();

            $this->info('Import completed!');
            $this->info("Successful imports: {$results['success']}");
            $this->info("Failed imports: {$results['failed']}");

            if ($results['failed'] > 0) {
                $this->warn('Some imports failed. Check the details below:');

                if (!empty($results['duplicates'])) {
                    $this->warn('Duplicates:');
                    $this->line("- {$results['duplicates']} duplicates found");
                }

                if (!empty($results['errors'])) {
                    $this->warn('Errors:');
                    foreach ($results['errors'] as $error) {
                        $this->line("- {$error}");
                    }
                }
            }

            if ($results['success'] > 0) {
                $this->info('Students have been imported successfully!');
                $this->info('Students can now log in using their full name and password (default: student_id).');
            }

        } catch (\Exception $e) {
            $this->error('Import failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
