<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting Sections seeding...');

        $sections = [
            [
                'name' => 'AGRAVANTE',
                'code' => 'H',
                'batch' => 'BATCH 9',
            ],
            [
                'name' => 'AMPARADO',
                'code' => 'K',
                'batch' => 'BATCH 9',
            ],
        ];

        foreach ($sections as $sectionData) {
            // Use updateOrCreate to avoid duplicates
            $section = Section::updateOrCreate(
                [
                    'code' => $sectionData['code'],
                    'batch' => $sectionData['batch']
                ],
                $sectionData
            );

            if ($section->wasRecentlyCreated) {
                $this->command->info("✅ Created section: {$section->name} - {$section->code}");
            } else {
                $this->command->info("🔄 Updated section: {$section->name} - {$section->code}");
            }
        }

        $totalSections = Section::count();
        $this->command->info("🎉 Sections seeding completed! Total sections: {$totalSections}");
    }
}