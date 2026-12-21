<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'status',
        'start_date',
        'end_date',
        'deadline',
        'whatsapp_group_link',
        'community_name',
        'positions_info',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'deadline' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(UpcomingTask::class);
    }

    public function getDaysLeftAttribute(): int
    {
        $today = Carbon::today();
        if ($this->deadline->lt($today)) {
            return 0;
        }
        return (int) $today->diffInDays($this->deadline);
    }

    public function getDaysUntilStartAttribute(): int
    {
        $today = Carbon::today();
        if ($this->start_date->lte($today)) {
            return 0;
        }
        return (int) $today->diffInDays($this->start_date);
    }

    public function getDurationDaysAttribute(): int
    {
        return max(1, (int) $this->start_date->diffInDays($this->end_date));
    }

    public function getProgressPercentAttribute(): int
    {
        $today = Carbon::today();
        if ($today->lte($this->start_date)) {
            return 0;
        }
        if ($today->gte($this->end_date)) {
            return 100;
        }
        $elapsed = $this->start_date->diffInDays($today);
        return (int) min(100, max(5, round(($elapsed / $this->duration_days) * 100)));
    }
}
