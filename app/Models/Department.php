<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Department Model
 * 
 * Represents an institutional department or faculty at RPITSSVR.
 * Each department can have many users and own many documents.
 *
 * @property int $department_id
 * @property string $department_name
 * @property string|null $code
 * @property string|null $description
 * @property string $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Department extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The primary key column name.
     */
    protected $primaryKey = 'department_id';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'department_name',
        'name_en',
        'code',
        'description',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * One-to-Many: A department has many users (staff).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'department_id', 'department_id');
    }

    /**
     * One-to-Many: A department owns many documents.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'department_id', 'department_id');
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Only active departments.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Get the Khmer name alias (`name_kh`).
     */
    public function getNameKhAttribute(): string
    {
        return (string) ($this->department_name ?? '');
    }

    /**
     * Get the localized department/office name for the active locale (`en` vs `km`).
     */
    public function getLocalizedNameAttribute(): string
    {
        if (app()->getLocale() === 'en') {
            $en = trim((string) ($this->name_en ?? ''));
            if ($en !== '') {
                return $en;
            }
            $translated = __((string) ($this->department_name ?? ''));
            if ($translated !== '' && $translated !== $this->department_name) {
                return $translated;
            }
            $desc = trim((string) ($this->description ?? ''));
            if ($desc !== '') {
                return $desc;
            }
        }

        return (string) ($this->department_name ?? '');
    }

    /**
     * Get a display-safe department label (name + code if available).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->code
            ? "[{$this->code}] {$this->localized_name}"
            : $this->localized_name;
    }
}