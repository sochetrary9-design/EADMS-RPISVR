<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * DocumentStatusHistory Model
 *
 * Immutable audit record of every status transition on a document.
 * This table is APPEND-ONLY — records are never updated or deleted.
 * It provides a complete, tamper-evident workflow trail for compliance.
 *
 * @property int $status_id
 * @property int $document_id
 * @property int $changed_by
 * @property string|null $old_status
 * @property string $new_status
 * @property string|null $remark
 * @property \Carbon\Carbon $created_at
 */
class DocumentStatusHistory extends Model
{
    /**
     * Disable updated_at — this table is append-only.
     */
    const UPDATED_AT = null;

    protected $table = 'document_status_history';

    protected $primaryKey = 'status_id';

    protected $fillable = [
        'document_id',
        'changed_by',
        'old_status',
        'new_status',
        'remark',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * Many-to-One: Status history entry belongs to one document.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id', 'document_id');
    }

    /**
     * Many-to-One: Status change was performed by one user.
     */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by', 'user_id');
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Get a human-readable description of this status transition.
     */
    public function getTransitionLabelAttribute(): string
    {
        $from = $this->old_status
            ? (Document::STATUSES[$this->old_status] ?? $this->old_status)
            : 'Created';

        $to = Document::STATUSES[$this->new_status] ?? $this->new_status;

        return "{$from} → {$to}";
    }

    /**
     * Get arrow icon color class based on the new status.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->new_status) {
            'draft'          => 'text-slate-500',
            'pending_review' => 'text-yellow-500',
            'approved'       => 'text-green-500',
            'rejected'       => 'text-red-500',
            'archived'       => 'text-purple-500',
            default          => 'text-gray-500',
        };
    }
}
