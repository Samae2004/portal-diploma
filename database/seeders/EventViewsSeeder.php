<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EventView;
use App\Models\Event;
use App\Models\Student;
use Carbon\Carbon;

class EventViewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate the table to remove existing seeded data
        EventView::truncate();

        // Get all events
        $events = Event::all();

        if ($events->isEmpty()) {
            $this->command->info('No events found. Skipping event views seeding.');
            return;
        }

        // Get specific students by name
        $eliza = Student::where('first_name', 'Eliza')->where('last_name', 'Econg')->first();
        $alFrancis = Student::where('first_name', 'AL FRANCIS')->where('last_name', 'BERT TINIO')->first();
        $patrick = Student::where('first_name', 'Patrick')->first(); // Assuming Patrick exists

        $students = collect([$eliza, $alFrancis, $patrick])->filter(); // Remove nulls

        if ($students->isEmpty()) {
            $this->command->info('Specified students not found. Skipping event views seeding.');
            return;
        }

        // Create views for each event by these students
        foreach ($events as $event) {
            foreach ($students as $student) {
                EventView::create([
                    'event_id' => $event->id,
                    'user_id' => $student->user_id,
                    'user_name' => $student->user->name,
                    'user_email' => $student->user->email,
                    'viewed_at' => Carbon::now()->subDays(rand(0, 30)),
                ]);
            }
        }

        $this->command->info('Event views seeded successfully with specific students.');
    }
}
