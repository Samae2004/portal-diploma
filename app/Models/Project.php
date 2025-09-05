<?php
// AL's Project Model
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'teacher_subject_id',
        'student_id',
        'is_recorded',
    ];

    // A project belongs to a teacher_subject
    public function teacherSubject()
    {
        return $this->belongsTo(TeacherSubject::class);
    }

    // A project may belong to a student (submission side later)
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }

    
}
