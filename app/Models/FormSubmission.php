<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'form_type',
        'form_data',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'form_data' => 'array',
        ];
    }

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessors
     */
    public function getFormTypeTextAttribute()
    {
        $types = [
            'baptism' => 'Baptisan',
            'wedding' => 'Pernikahan',
            'child_dedication' => 'Penyerahan Anak',
            'counseling' => 'Konseling',
            'prayer_request' => 'Permintaan Doa',
            'discipleship' => 'Pemuridan',
        ];

        return $types[$this->form_type] ?? ucfirst($this->form_type);
    }

    public function getStatusTextAttribute()
    {
        $statuses = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        return $statuses[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
        ];

        return $colors[$this->status] ?? 'gray';
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('form_type', $type);
    }
}