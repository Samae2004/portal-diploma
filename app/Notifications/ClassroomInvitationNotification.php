<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\TeacherSubject;

class ClassroomInvitationNotification extends Notification
{
    use Queueable;

    protected $classroom;

    public function __construct(TeacherSubject $classroom)
    {
        $this->classroom = $classroom;
    }

    public function via($notifiable)
    {
        return ['database']; // Store in database for in-app notifications
    }

    public function toMail($notifiable)
    {
        // Optional: Add email sending later
        return (new MailMessage)
                    ->line('You have been invited to a new classroom.')
                    ->action('View Classroom', url('/student'))
                    ->line('Thank you!');
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "You have been invited to the classroom: {$this->classroom->subject->name} in section {$this->classroom->section->name}.",
            'classroom_id' => $this->classroom->id,
            'subject' => $this->classroom->subject->name,
            'section' => $this->classroom->section->name,
        ];
    }
}
