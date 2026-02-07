<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\Announcement;
use App\Models\AnnouncementEventClick;
use Illuminate\Support\Facades\Auth;

class AnnouncementClickTrackingTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function student_can_track_click_on_announcement()
    {
        // Create a student user
        $user = User::factory()->create();
        $student = Student::factory()->create(['user_id' => $user->id]);
        $user->assignRole('student');

        // Create an announcement
        $announcement = Announcement::factory()->create();

        // Authenticate the user
        $this->actingAs($user);

        // Make a POST request to track the click
        $response = $this->postJson(route('student.track.click'), [
            'type' => 'announcement',
            'id' => $announcement->id,
        ]);

        // Assert the response
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Click tracked successfully'
                ]);

        // Assert that the click was recorded in the database
        $this->assertDatabaseHas('announcement_event_clicks', [
            'user_id' => $user->id,
            'clickable_type' => \App\Models\Announcement::class,
            'clickable_id' => $announcement->id,
        ]);
    }

    /** @test */
    public function admin_can_see_click_count_in_calendar()
    {
        // Create an admin user
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        // Create a student and announcement
        $student = User::factory()->create();
        $studentModel = Student::factory()->create(['user_id' => $student->id]);
        $student->assignRole('student');

        $announcement = Announcement::factory()->create([
            'start_date' => now(),
            'end_date' => now()->addDays(1),
        ]);

        // Simulate a click
        AnnouncementEventClick::create([
            'user_id' => $student->id,
            'clickable_type' => \App\Models\Announcement::class,
            'clickable_id' => $announcement->id,
            'clicked_at' => now(),
        ]);

        // Authenticate as admin
        $this->actingAs($admin);

        // Visit the admin dashboard
        $response = $this->get(route('admin.admin'));

        // Assert the response is successful
        $response->assertStatus(200);

        // Check that the announcement with clicks is loaded
        $response->assertViewHas('announcements', function ($announcements) use ($announcement) {
            $announcementWithClicks = $announcements->find($announcement->id);
            return $announcementWithClicks && $announcementWithClicks->clicks->count() > 0;
        });
    }

    /** @test */
    public function unauthorized_user_cannot_track_click()
    {
        // Create an announcement
        $announcement = Announcement::factory()->create();

        // Make a POST request without authentication
        $response = $this->postJson(route('student.track.click'), [
            'type' => 'announcement',
            'id' => $announcement->id,
        ]);

        // Assert unauthorized response
        $response->assertStatus(403);
    }

    /** @test */
    public function non_student_cannot_track_click()
    {
        // Create a teacher user (not a student)
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        // Create an announcement
        $announcement = Announcement::factory()->create();

        // Authenticate as teacher
        $this->actingAs($teacher);

        // Make a POST request to track the click
        $response = $this->postJson(route('student.track.click'), [
            'type' => 'announcement',
            'id' => $announcement->id,
        ]);

        // Assert forbidden response
        $response->assertStatus(403);
    }
}
