<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['name' => 'Information Management .NET', 'code' => 'CCIM21', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Object Oriented Programming', 'code' => 'CPOP21', 'created_at' => now(), 'updated_at' => now()],
            ['name' => '3D Animation', 'code' => 'CCAN22', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('subjects')->insert($subjects);

        $this->command->info('Subjects seeded successfully.');
    }
}
