<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferingReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_type',
        'date',
        'file_url',
        'file_name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Accessors
     */
    public function getFormattedDateAttribute()
    {
        return $this->date->format('d F Y');
    }

    public function getReportTypeTextAttribute()
    {
        return ucfirst($this->report_type);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('report_type', $type);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('date', 'desc')->limit($limit);
    }
}