<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserProfile extends Model
{
    protected $primaryKey = 'profile_id';
    
    protected $fillable = [
        'user_id',
        'employee_id',
        'full_name_en',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'highest_degree',
        'specialization',
        'rank_or_grade',
        'employment_type',
        'join_date',
        'avatar',
        'cv_file',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'join_date'     => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(StaffDocument::class, 'profile_id', 'profile_id')->latest('created_at');
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->user?->name ?? 'User') . '&background=0D8ABC&color=fff';
    }
    
    public function getCvUrlAttribute(): ?string
    {
        return $this->cv_file
            ? asset('storage/' . $this->cv_file)
            : null;
    }
}
