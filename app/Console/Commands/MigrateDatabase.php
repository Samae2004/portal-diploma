<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data from SQLite to MySQL';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration from SQLite to MySQL...');

        // Temporarily connect to SQLite
        $sqliteConfig = config('database.connections.sqlite');
        $sqliteConfig['database'] = database_path('database.sqlite');
        config(['database.connections.temp_sqlite' => $sqliteConfig]);
        DB::setDefaultConnection('temp_sqlite');
        DB::reconnect();

        // Get all table names from SQLite
        $tableResults = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        $tables = array_column($tableResults, 'name');

        $this->info('Found tables: ' . implode(', ', $tables));

        $data = [];

        foreach ($tables as $table) {
            $this->info("Exporting data from table: $table");
            $data[$table] = DB::table($table)->get()->map(function ($item) {
                return (array) $item;
            })->toArray();
        }

        // Switch back to MySQL
        DB::setDefaultConnection('mysql');
        DB::reconnect();

        foreach ($tables as $table) {
            if (empty($data[$table])) {
                continue;
            }

            $this->info("Importing data into table: $table");

            // Truncate table to avoid duplicates
            DB::table($table)->truncate();

            // Insert data in chunks
            $chunks = array_chunk($data[$table], 100);
            foreach ($chunks as $chunk) {
                DB::table($table)->insert($chunk);
            }
        }

        $this->info('Migration completed successfully!');
    }
}
