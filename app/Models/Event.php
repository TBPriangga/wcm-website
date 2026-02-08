<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'date',
        'location',
        'image_url',
        'image_detail_url',
        'speaker_name',
        'speaker_role',
        'speaker_image_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relationships
     */
    public function materials()
    {
        return $this->hasMany(EventMaterial::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Accessors
     */
    public function getFormattedDateAttribute()
    {
        return $this->date->format('d F Y');
    }

    public function getFormattedTimeAttribute()
    {
        return $this->date->format('H:i');
    }

    public function getFormattedDateTimeAttribute()
    {
        return $this->date->format('d F Y, H:i') . ' WIB';
    }

    public function getIsUpcomingAttribute()
    {
        return $this->date->isFuture();
    }

    public function getIsPastAttribute()
    {
        return $this->date->isPast();
    }

    public function getHasSpeakerAttribute()
    {
        return !empty($this->speaker_name);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now())->orderBy('date', 'asc');
    }

    public function scopePast($query)
    {
        return $query->where('date', '<', now())->orderBy('date', 'desc');
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereYear('date', now()->year)
            ->whereMonth('date', now()->month);
    }
}