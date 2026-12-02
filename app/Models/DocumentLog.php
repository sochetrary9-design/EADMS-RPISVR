<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * DocumentLog Model
 *
 * Comprehensive activity log for every action performed across the system.
 * Records who did what, when, from where, and what changed (JSON diff).
 * This table is APPEND-ONLY for tamper-evident compliance auditing.
 *
 * @property int $log_id
 * @property int|null $document_id
 * @property int $user_id
 * @property string $action
 * @property string $module
 * @property string|null $description
 * @property array|null $old_values
 * @property array|null $new_values
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property \Carbon\Carbon $created_at
 */
class DocumentLog extends Model
{
    /**
     * Disable updated_at — this is an append-only audit log.
     */
    const UPDATED_AT = null;

    protected $primaryKey = 'log_id';

    protected $fillable = [
        'document_id',
        'user_id',
        'action',
        'module',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * Many-to-One: Log entry is about one document (nullable for system-wide events).
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id', 'document_id');
    }

    /**
     * Many-to-One: Log entry was created by one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Logs for a specific document.
     */
    public function scopeForDocument($query, int $documentId)
    {
        return $query->where('document_id', $documentId);
    }

    /**
     * Scope: Logs by a specific user.
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Logs for a specific module.
     */
    public function scopeForModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope: Logs for a specific action verb.
     */
    public function scopeForAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    // =========================================================
    // STATIC FACTORY
    // =========================================================

    /**
     * Convenience method to write an audit log entry.
     * Automatically captures IP and User-Agent from the current HTTP request.
     */
    public static function record(
        int $userId,
        string $action,
        string $module = 'document',
        ?int $documentId = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): static {
        return static::create([
            'user_id'     => $userId,
            'action'      => $action,
            'module'      => $module,
            'document_id' => $documentId,
            'description' => $description,
            'old_values'  => $oldValues,
            'new_values'  => $newValues,
            'ip_address'  => request()?->ip(),
            'user_agent'  => request()?->userAgent(),
        ]);
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Get the Lucide icon name based on the action type.
     */
    public function getActionIconAttribute(): string
    {
        return match ($this->action) {
            'created'        => 'plus-circle',
            'updated'        => 'edit-3',
            'deleted'        => 'trash-2',
            'downloaded'     => 'download',
            'viewed'         => 'eye',
            'status_changed' => 'git-branch',
            'uploaded_file'  => 'upload-cloud',
            'login'          => 'log-in',
            'logout'         => 'log-out',
            default          => 'activity',
        };
    }

    /**
     * Get action color for UI display.
     */
    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            'created'        => 'text-green-600',
            'updated'        => 'text-blue-600',
            'deleted'        => 'text-red-600',
            'downloaded'     => 'text-indigo-600',
            'status_changed' => 'text-yellow-600',
            default          => 'text-gray-600',
        };
    }
}
