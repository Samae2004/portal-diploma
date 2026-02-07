<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'teacher_id',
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
        'department',
        'position',
        'employment_status',
        'educational_attainment',
        'specialization',
        'years_of_experience',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'years_of_experience' => 'integer',
    ];

    /**
     * Get the user that owns the teacher profile
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all teacher subjects assigned to this teacher
     */
    public function teacherSubjects(): HasMany
    {
        return $this->hasMany(TeacherSubject::class);
    }

    /**
     * Get all projects supervised by this teacher
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Get teacher's full name with extension
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->extension_name
        ]);

        return implode(' ', $parts);
    }

    /**
     * Get teacher's complete address
     */
    public function getCompleteAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street_no,
            $this->street_address,
            $this->barangay,
            $this->municipality_city,
            $this->district_province
        ]);

        return implode(', ', $parts);
    }

    /**
     * Calculate age based on date of birth
     */
    public function calculateAge(): int
    {
        return Carbon::parse($this->date_of_birth)->age;
    }

    /**
     * Boot method to auto-calculate age
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($teacher) {
            $teacher->age = $teacher->calculateAge();
        });
    }

    /**
     * Scope to get teachers by department
     */
    public function scopeInDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope to get teachers by sex
     */
    public function scopeBySex($query, $sex)
    {
        return $query->where('sex', $sex);
    }

    /**
     * Scope to get teachers by employment status
     */
    public function scopeByEmploymentStatus($query, $status)
    {
        return $query->where('employment_status', $status);
    }
}
