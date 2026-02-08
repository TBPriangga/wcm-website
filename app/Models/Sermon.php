<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sermon extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'series_id',
        'title',
        'preacher',
        'description',
        'date',
        'image_url',
        'youtube_url',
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
     * Relationships
     */
    public function series()
    {
        return $this->belongsTo(SermonSeries::class, 'series_id');
    }

    public function materials()
    {
        return $this->hasMany(SermonMaterial::class);
    }

    /**
     * Accessors
     */
    public function getFormattedDateAttribute()
    {
        return $this->date->format('d F Y');
    }

    public function getHasVideoAttribute()
    {
        return !empty($this->youtube_url);
    }

    public function getYoutubeVideoIdAttribute()
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        // Extract video ID from YouTube URL
        preg_match('/[\\?\\&]v=([^\\?\\&]+)/', $this->youtube_url, $matches);
        if (isset($matches[1])) {
            return $matches[1];
        }

        // For youtu.be short URLs
        preg_match('/youtu\\.be\\/([^\\?\\&]+)/', $this->youtube_url, $matches);
        if (isset($matches[1])) {
            return $matches[1];
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute()
    {
        $videoId = $this->youtube_video_id;
        return $videoId ? "https://www.youtube.com/embed/{$videoId}" : null;
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('date', 'desc')->limit($limit);
    }

    public function scopeByPreacher($query, $preacher)
    {
        return $query->where('preacher', 'like', "%{$preacher}%");
    }
}