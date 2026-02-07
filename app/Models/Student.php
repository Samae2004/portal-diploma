<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_id',
        'last_name',
        'first_name',
        'middle_name',
        'extension_name',
        'contact_number',
        'email_address',
        'street_no',
        'street_address',
        'barangay',
        'municipality_city',
        'district_province',
        'sex',
        'date_of_birth',
        'age',
        'civil_status',
        'highest_grade_completed',
        'nationality',
        'section_id',
    ];

    /**
     * Boot method to auto-calculate age
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($student) {
            // Only calculate age if it's not already set or is null
            if (!$student->age) {
                $student->age = $student->calculateAge();
            }
        });
    }

    /**
     * Calculate age based on date of birth
     */
    public function calculateAge()
    {
        if ($this->date_of_birth) {
            return Carbon::parse($this->date_of_birth)->age;
        }
        return null;
    }

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Section
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
