<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscipleshipClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'mentor',
        'image_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Accessors
     */
    public function getCategoryTextAttribute()
    {
        $categories = [
            'anak' => 'Anak-anak',
            'remaja-pemuda' => 'Remaja & Pemuda',
            'dewasa-muda' => 'Dewasa Muda',
            'dewasa-senior' => 'Dewasa & Senior',
        ];

        return $categories[$this->category] ?? ucfirst($this->category);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}