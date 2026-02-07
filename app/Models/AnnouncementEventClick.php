<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AnnouncementEventClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'clickable_type',
        'clickable_id',
        'clicked_at',
    ];

    protected $casts = [
        'clicked_at' => 'datetime',
    ];

    /**
     * Get the user who clicked
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the clickable item (announcement or event)
     */
    public function clickable(): MorphTo
    {
        return $this->morphTo();
    }
}
