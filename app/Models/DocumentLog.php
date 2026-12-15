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
     * Get the localized description for display in Dashboard and Audit Logs.
     */
    public function getLocalizedDescriptionAttribute(): string
    {
        $desc = (string) ($this->description ?? '');
        if ($desc === '') {
            return '';
        }

        $prefixMap = [
            'បានចូលមើលព័ត៌មានឯកសារ លេខ៖ '                    => 'Viewed document #',
            'បានចូលមើលព័ត៌មានឯកសារ៖ '                        => 'Viewed document: ',
            'បានចុះបញ្ជីឯកសារថ្មី លេខ៖ '                    => 'Registered new document #',
            'បានកែប្រែព័ត៌មានឯកសារ លេខ៖ '                  => 'Updated document #',
            'បានលុបឯកសារ លេខ៖ '                             => 'Deleted document #',
            'បានទាញយកឯកសារសម្ងាត់ លេខ៖ '                    => 'Downloaded confidential file for document #',
            'បានបើកមើលឯកសារសម្ងាត់ លេខ៖ '                   => 'Previewed confidential file for document #',
            'បានបញ្ជូនបន្តឯកសារ លេខ៖ '                      => 'Forwarded document #',
            'បានឯកភាព/អនុម័តឯកសារ លេខ៖ '                   => 'Approved document #',
            'បានបដិសេធឯកសារ លេខ៖ '                          => 'Rejected document #',
            'បានត្រឡប់ឯកសារត្រឡប់ដើម្បីកែសម្រួល លេខ៖ '      => 'Returned document for revision #',
            'បានបន្ថែមចំណារ/មតិយោបល់លើឯកសារ លេខ៖ '         => 'Commented on document #',
            'បានដាក់បណ្ណាសារឯកសារ លេខ៖ '                    => 'Archived document #',
            'បានបង្កើតប្រវត្តិរូបមន្ត្រី/គ្រូ អត្តលេខ៖ '    => 'Created staff/teacher profile #',
            'បានកែប្រែប្រវត្តិរូបមន្ត្រី/គ្រូ អត្តលេខ៖ '    => 'Updated staff/teacher profile #',
            'បានបើកដំណើរការគណនី៖ '                          => 'Activated user account: ',
            'បានបិទដំណើរការគណនី៖ '                          => 'Deactivated user account: ',
            'បាននាំចេញបញ្ជីឯកសារជា Excel/CSV '               => 'Exported documents list as Excel/CSV ',
            'បាននាំចេញបញ្ជីប្រវត្តិរូបមន្ត្រី និងគ្រូជា Excel/CSV ' => 'Exported staff profiles list as Excel/CSV ',
            'បាននាំចូលទិន្នន័យប្រវត្តិរូបមន្ត្រី និងគ្រូ '      => 'Imported staff profiles data ',
        ];

        $isEnglish = app()->getLocale() === 'en';
        $accountPrefixes = [
            'បានបើកដំណើរការគណនី៖ ',
            'បានបិទដំណើរការគណនី៖ ',
        ];

        foreach ($prefixMap as $kmPrefix => $enPrefix) {
            if (str_starts_with($desc, $kmPrefix)) {
                $suffix = trim(mb_substr($desc, mb_strlen($kmPrefix)));

                if (in_array($kmPrefix, $accountPrefixes, true) && $suffix === 'id') {
                    static $resolvedIdName = null;
                    static $idResolved = false;
                    if (!$idResolved) {
                        $idResolved = true;
                        try {
                            $resolvedIdName = User::withTrashed()->where('username', 'id')->value('name');
                        } catch (\Throwable) {
                            $resolvedIdName = null;
                        }
                    }

                    if (!empty($resolvedIdName)) {
                        $suffix = $resolvedIdName;
                    } else {
                        return $isEnglish ? rtrim($enPrefix, ': ') : rtrim($kmPrefix, '៖ ');
                    }
                }

                return $isEnglish ? ($enPrefix . $suffix) : ($kmPrefix . $suffix);
            }
        }

        // Fallback for legacy VIEW logs without a document reference in description
        if ($desc === 'បានចូលមើលព័ត៌មានឯកសារ' && $this->relationLoaded('document') && $this->document) {
            $ref = $this->document->document_no ?: $this->document->title;
            return $isEnglish
                ? 'Viewed document #' . $ref
                : 'បានចូលមើលព័ត៌មានឯកសារ លេខ៖ ' . $ref;
        }

        return __($desc);
    }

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
