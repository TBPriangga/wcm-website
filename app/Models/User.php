<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'birth_date',
        'birth_month',
        'birth_day',
        'photo_url',
        'role',
        'is_baptized',
        'is_church_member',
        'origin_church',
        'fcm_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'fcm_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'is_baptized' => 'boolean',
            'is_church_member' => 'boolean',
        ];
    }

    /**
     * Relationships
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function formSubmissions()
    {
        return $this->hasMany(FormSubmission::class);
    }

    /**
     * Accessors
     */
    public function getFormattedBirthDateAttribute()
    {
        return $this->birth_date ? $this->birth_date->format('d F Y') : null;
    }

    public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    /**
     * Scopes
     */
    public function scopeMembers($query)
    {
        return $query->where('is_church_member', true);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeBirthdayThisWeek($query)
    {
        $today = now();
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();

        return $query->whereBetween('birth_date', [$weekStart, $weekEnd])
            ->orWhere(function ($q) use ($weekStart, $weekEnd) {
                $q->where('birth_month', $weekStart->month)
                  ->whereBetween('birth_day', [$weekStart->day, $weekEnd->day]);
            });
    }

    public function scopeBirthdayToday($query)
    {
        $today = now();
        return $query->where('birth_month', $today->month)
            ->where('birth_day', $today->day);
    }
}