<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'title',
        'file_url',
        'file_type',
        'file_size',
    ];

    /**
     * Relationships
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Accessors
     */
    public function getFormattedFileSizeAttribute()
    {
        if (empty($this->file_size)) {
            return 'Unknown';
        }

        $size = $this->file_size;

        if ($size < 1024) {
            return $size . ' KB';
        } elseif ($size < 1024 * 1024) {
            return round($size / 1024, 2) . ' MB';
        } else {
            return round($size / (1024 * 1024), 2) . ' GB';
        }
    }
}