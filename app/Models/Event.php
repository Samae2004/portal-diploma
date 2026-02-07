<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'color',
        'user_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'color' => 'integer',
    ];

    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the user that created the event
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the clicks on this event
     */
    public function clicks()
    {
        return $this->morphMany(AnnouncementEventClick::class, 'clickable');
    }

    /**
     * Get students who clicked this event
     */
    public function clickedByStudents()
    {
        return $this->clicks()->with('user')->whereHas('user', function($query) {
            $query->whereHas('roles', function($roleQuery) {
                $roleQuery->where('name', 'student');
            });
        });
    }

    /**
     * Scope to get events for a specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->where(function ($q) use ($date) {
            $q->whereDate('start_date', '<=', $date)
              ->whereDate('end_date', '>=', $date);
        });
    }

    /**
     * Scope to get events for a specific date range
     */
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function ($subQuery) use ($startDate, $endDate) {
                  $subQuery->where('start_date', '<=', $startDate)
                           ->where('end_date', '>=', $endDate);
              });
        });
    }

    /**
     * Scope to get upcoming events
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', Carbon::today());
    }

    /**
     * Scope to get past events
     */
    public function scopePast($query)
    {
        return $query->where('end_date', '<', Carbon::today());
    }

    /**
     * Scope to get today's events
     */
    public function scopeToday($query)
    {
        $today = Carbon::today();
        return $query->forDate($today);
    }

    /**
     * Check if event is multi-day
     */
    public function getIsMultiDayAttribute(): bool
    {
        return $this->start_date->format('Y-m-d') !== $this->end_date->format('Y-m-d');
    }

    /**
     * Check if event has time information
     */
    public function getHasTimeAttribute(): bool
    {
        return !is_null($this->start_time) || !is_null($this->end_time);
    }

    /**
     * Get the duration of the event in days
     */
    public function getDurationInDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    /**
     * Check if event is happening today
     */
    public function getIsHappeningTodayAttribute(): bool
    {
        $today = Carbon::today();
        return $today->between($this->start_date, $this->end_date);
    }

    /**
     * Check if event is upcoming
     */
    public function getIsUpcomingAttribute(): bool
    {
        return $this->start_date->isFuture();
    }

    /**
     * Check if event is in the past
     */
    public function getIsPastAttribute(): bool
    {
        return $this->end_date->isPast();
    }

    /**
     * Get color name for display
     */
    public function getColorNameAttribute(): string
    {
        $colorNames = [
            1 => 'Green',
            2 => 'Blue',
            3 => 'Purple',
            4 => 'Red',
            5 => 'Yellow',
            6 => 'Gray'
        ];

        return $colorNames[$this->color] ?? 'Default';
    }

    /**
     * Get formatted date range
     */
    public function getFormattedDateRangeAttribute(): string
    {
        if ($this->is_multi_day) {
            return $this->start_date->format('M j, Y') . ' - ' . $this->end_date->format('M j, Y');
        }
        
        return $this->start_date->format('M j, Y');
    }

    /**
     * Get formatted time range
     */
    public function getFormattedTimeRangeAttribute(): ?string
    {
        if (!$this->has_time) {
            return null;
        }

        $startTime = $this->start_time ? Carbon::parse($this->start_time)->format('g:i A') : '';
        $endTime = $this->end_time ? Carbon::parse($this->end_time)->format('g:i A') : '';

        if ($startTime && $endTime) {
            return $startTime . ' - ' . $endTime;
        }

        return $startTime ?: $endTime;
    }

    /**
     * Get full formatted date and time
     */
    public function getFullFormattedDateTimeAttribute(): string
    {
        $dateRange = $this->formatted_date_range;
        $timeRange = $this->formatted_time_range;

        if ($timeRange) {
            return $dateRange . ' • ' . $timeRange;
        }

        return $dateRange;
    }
}