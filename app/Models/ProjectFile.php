<?php

// AL's ProjectFile Model

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'file_path',
        'uploaded_by',
    ];

    // Relationship to Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    public function uploadedBy()
{
    return $this->belongsTo(User::class, 'uploaded_by');
}

}
