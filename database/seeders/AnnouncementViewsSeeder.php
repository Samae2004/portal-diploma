<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnnouncementView;
use App\Models\Announcement;
use App\Models\Student;
use Carbon\Carbon;

class AnnouncementViewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate the table to remove existing seeded data
        AnnouncementView::truncate();

        // Get all announcements
        $announcements = Announcement::all();

        if ($announcements->isEmpty()) {
            $this->command->info('No announcements found. Skipping announcement views seeding.');
            return;
        }

        // Get specific students by name
        $eliza = Student::where('first_name', 'Eliza')->where('last_name', 'Econg')->first();
        $alFrancis = Student::where('first_name', 'AL FRANCIS')->where('last_name', 'BERT TINIO')->first();
        $patrick = Student::where('first_name', 'Patrick')->first(); // Assuming Patrick exists

        $students = collect([$eliza, $alFrancis, $patrick])->filter(); // Remove nulls

        if ($students->isEmpty()) {
            $this->command->info('Specified students not found. Skipping announcement views seeding.');
            return;
        }

        // Create views for each announcement by these students
        foreach ($announcements as $announcement) {
            foreach ($students as $student) {
                AnnouncementView::create([
                    'announcement_id' => $announcement->id,
                    'user_id' => $student->user_id,
                    'user_name' => $student->user->name,
                    'user_email' => $student->user->email,
                    'viewed_at' => Carbon::now()->subDays(rand(0, 30)),
                ]);
            }
        }

        $this->command->info('Announcement views seeded successfully with specific students.');
    }
}
