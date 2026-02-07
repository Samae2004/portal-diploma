<?php

namespace App\Console\Commands;

use App\Imports\StudentsImport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportSampleStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:import-sample';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import sample students from sample_students.csv file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting sample students import...');

        $filePath = base_path('sample_students.csv');

        if (!file_exists($filePath)) {
            $this->error('sample_students.csv file not found!');
            return 1;
        }

        try {
            $import = new StudentsImport;
            Excel::import($import, $filePath);

            $results = $import->getResults();

            $this->info('Import completed!');
            $this->info("Successful imports: {$results['success']}");
            $this->info("Failed imports: {$results['failed']}");

            if ($results['failed'] > 0) {
                $this->warn('Some imports failed. Check the details below:');

                if (!empty($results['duplicates'])) {
                    $this->warn('Duplicates:');
                    foreach ($results['duplicates'] as $duplicate) {
                        $this->line("- {$duplicate['error']}: " . ($duplicate['row']['student_id'] ?? 'Unknown'));
                    }
                }

                if (!empty($results['errors'])) {
                    $this->warn('Errors:');
                    foreach ($results['errors'] as $error) {
                        $this->line("- {$error['error']}: " . ($error['row']['student_id'] ?? 'Unknown'));
                    }
                }
            }

            if ($results['success'] > 0) {
                $this->info('Sample students have been imported successfully!');
                $this->info('Students can now log in using their email and password (default: student_id).');
            }

        } catch (\Exception $e) {
            $this->error('Import failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
