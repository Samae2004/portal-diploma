<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_id',
        'first_name',
        'last_name',
        'middle_name',
        'extension_name',
        'email_address',
        'contact_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
