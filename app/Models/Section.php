<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code', 
        'batch',
    ];
    
    /**
     * Get all students in this section
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the full section identifier
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->name} - {$this->code} ({$this->batch})";
    }

    /**
     * Scope to get sections by batch
     */
    public function scopeByBatch($query, $batch)
    {
        return $query->where('batch', $batch);
    }

    
}