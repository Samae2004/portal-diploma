<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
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

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user that owns the student profile
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the section this student belongs to
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get all projects created by this student
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Get all reactions made by this student
     */
    public function projectReactions(): HasMany
    {
        return $this->hasMany(ProjectReaction::class);
    }

    /**
     * Get student's full name with extension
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
     * Get student's complete address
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
        
        static::saving(function ($student) {
            $student->age = $student->calculateAge();
        });
    }

    /**
     * Scope to get students from a specific section
     */
    public function scopeInSection($query, $sectionId)
    {
        return $query->where('section_id', $sectionId);
    }

    /**
     * Scope to get students by sex
     */
    public function scopeBySex($query, $sex)
    {
        return $query->where('sex', $sex);
    }
  
}