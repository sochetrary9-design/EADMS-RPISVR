<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * DocumentCategory Model
 *
 * Classifies documents into types: e.g., Circular (លិខិតចេញ),
 * Incoming Letter (លិខិតចូល), Royal Decree (ព្រះរាជក្រឹត្យ), Report (របាយការណ៍).
 *
 * @property int $category_id
 * @property string $category_name
 * @property string|null $code
 * @property string|null $description
 * @property string|null $color
 * @property bool $is_active
 */
class DocumentCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
        'name_en',
        'code',
        'description',
        'color',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * One-to-Many: A category can classify many documents.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'category_id', 'category_id');
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Only active categories (for dropdown population).
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Get the badge color or fallback to a default slate color.
     */
    public function getBadgeColorAttribute(): string
    {
        return $this->color ?? '#64748B';
    }
}
