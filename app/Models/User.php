<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the student profile associated with the user
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Check if user is a student
     */
    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    /**
     * Get student profile or null
     */
    public function getStudentProfileAttribute()
    {
        return $this->student;
    }

    /**
     * Check if user has complete student profile
     */
    public function hasCompleteStudentProfile(): bool
    {
        if (!$this->isStudent() || !$this->student) {
            return false;
        }

        // Check if required fields are filled (not placeholders)
        return $this->student->street_address !== 'To be updated' &&
               $this->student->contact_number !== '09000000000';
    }
    
    public function classrooms()
{
    return $this->belongsToMany(Classroom::class, 'classroom_student', 'student_id', 'classroom_id');
}

}