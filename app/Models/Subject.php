<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // protected $table = 'subjects'; // optional if table name matches
    protected $fillable = ['name', 'code'];
}
