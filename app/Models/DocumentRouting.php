<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * DocumentRouting Model
 *
 * Tracks every workflow action on a document:
 * forwarding, approval, rejection, comments, archiving.
 * Append-only — records are never modified.
 *
 * @property int $routing_id
 * @property int $document_id
 * @property int $sender_id
 * @property int|null $receiver_user_id
 * @property int|null $receiver_dept_id
 * @property string $action
 * @property string|null $remarks
 * @property bool $is_read
 * @property \Carbon\Carbon $created_at
 */
class DocumentRouting extends Model
{
    const UPDATED_AT = null;

    protected $primaryKey = 'routing_id';

    protected $fillable = [
        'document_id',
        'sender_id',
        'receiver_user_id',
        'receiver_dept_id',
        'action',
        'remarks',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read'    => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id', 'document_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id', 'user_id');
    }

    public function receiverUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_user_id', 'user_id');
    }

    public function receiverDept(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'receiver_dept_id', 'department_id');
    }

    // ─── Accessors ──────────────────────────────────────────────

    /**
     * Khmer label for the action.
     */
    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'created'   => 'ចុះបញ្ជី',
            'forwarded' => 'បញ្ជូនបន្ត',
            'approved'  => 'ឯកភាព / អនុម័ត',
            'rejected'  => 'បដិសេធ',
            'commented' => 'ចំណារ / មតិ',
            'returned'  => 'ត្រឡប់ / កែសម្រួល',
            'archived'  => 'បណ្ណាសារ',
            default     => $this->action,
        };
    }

    /**
     * Hex color for the action badge.
     */
    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            'created'   => '#64748B',
            'forwarded' => '#3B82F6',
            'approved'  => '#10B981',
            'rejected'  => '#EF4444',
            'commented' => '#F59E0B',
            'returned'  => '#F97316',
            'archived'  => '#8B5CF6',
            default     => '#94A3B8',
        };
    }
}
