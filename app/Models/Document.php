<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Document Model
 *
 * The central entity of the EADMS system.
 * Represents a single administrative document registered in the system.
 * Documents move through a strict 5-stage lifecycle workflow.
 *
 * Status Workflow:
 *   draft → pending_review → approved → archived
 *                          ↘ rejected → (can be returned to draft)
 *
 * Security Levels:
 *   public → normal → confidential → secret
 *
 * @property int $document_id
 * @property string $document_no
 * @property string $title
 * @property int $category_id
 * @property int $department_id
 * @property int $created_by
 * @property string|null $description
 * @property string|null $reference_documents
 * @property \Carbon\Carbon|null $issue_date
 * @property \Carbon\Carbon|null $receive_date
 * @property string $status
 * @property string $security_level
 * @property int $files_count
 */
class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'document_id';

    /**
     * Valid status workflow values.
     */
    public const STATUSES = [
        'draft'          => 'Draft',
        'pending_review' => 'Pending Review',
        'approved'       => 'Approved',
        'rejected'       => 'Rejected',
        'archived'       => 'Archived',
    ];

    /**
     * Valid security level values.
     */
    public const SECURITY_LEVELS = [
        'public'       => 'Public',
        'normal'       => 'Normal',
        'confidential' => 'Confidential',
        'secret'       => 'Secret',
    ];

    /**
     * Security level access hierarchy (higher number = more restricted).
     */
    public const SECURITY_HIERARCHY = [
        'public'       => 0,
        'normal'       => 1,
        'confidential' => 2,
        'secret'       => 3,
    ];

    protected $fillable = [
        'document_no',
        'title',
        'category_id',
        'department_id',
        'created_by',
        'description',
        'reference_documents',
        'issue_date',
        'receive_date',
        'status',
        'security_level',
        'files_count',
    ];

    protected function casts(): array
    {
        return [
            'issue_date'   => 'date',
            'receive_date' => 'date',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * Many-to-One: Document belongs to one category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id', 'category_id');
    }

    /**
     * Many-to-One: Document belongs to one department.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    /**
     * Many-to-One: Document belongs to the user who created/registered it.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    /**
     * One-to-Many: A document can have many attached files.
     */
    public function files(): HasMany
    {
        return $this->hasMany(DocumentFile::class, 'document_id', 'document_id');
    }

    /**
     * Convenience: Get only the primary file attachment.
     */
    public function primaryFile()
    {
        return $this->hasOne(DocumentFile::class, 'document_id', 'document_id')
                    ->where('is_primary', true)
                    ->latestOfMany('created_at');
    }

    /**
     * One-to-Many: A document has a full status change history.
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(DocumentStatusHistory::class, 'document_id', 'document_id')
                    ->orderBy('created_at', 'asc');
    }

    /**
     * One-to-Many: A document has many audit log entries.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(DocumentLog::class, 'document_id', 'document_id')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * One-to-Many: A document has many workflow routing events.
     */
    public function routings(): HasMany
    {
        return $this->hasMany(DocumentRouting::class, 'document_id', 'document_id')
                    ->orderBy('created_at', 'asc');
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Filter by status.
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by security level.
     */
    public function scopeWithSecurityLevel($query, string $level)
    {
        return $query->where('security_level', $level);
    }

    /**
     * Scope: Filter by department.
     */
    public function scopeForDepartment($query, int $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope: Full-text search across title, description, and document_no.
     */
    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('document_no', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /**
     * Scope: Restrict documents to those accessible by the given user.
     */
    public function scopeAccessibleBy($query, User $user)
    {
        $role = $user->role?->role_name ?? '';

        if (in_array($role, ['admin', 'director', 'deputy_director'], true)) {
            return $query;
        }

        if (in_array($role, ['head_dept', 'admin_staff'], true)) {
            return $query->where(function ($q) use ($user) {
                $q->where('security_level', '!=', 'secret')
                  ->orWhere('created_by', $user->user_id);

                if ($user->department_id) {
                    $q->orWhere('department_id', $user->department_id);
                }
            });
        }

        if ($role === 'staff') {
            return $query->where(function ($q) use ($user) {
                $q->where('created_by', $user->user_id);

                if ($user->department_id) {
                    $q->orWhere(function ($sq) use ($user) {
                        $sq->where('department_id', $user->department_id)
                           ->whereIn('security_level', ['public', 'normal']);
                    });
                }
            });
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Scope: Filter documents by issue_date range.
     */
    public function scopeInDateRange($query, ?string $from, ?string $to)
    {
        if ($from) {
            $query->where('issue_date', '>=', $from);
        }
        if ($to) {
            $query->where('issue_date', '<=', $to);
        }
        return $query;
    }

    // =========================================================
    // HELPERS & ACCESSORS
    // =========================================================

    /**
     * Get a human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get a human-readable security level label.
     */
    public function getSecurityLevelLabelAttribute(): string
    {
        return self::SECURITY_LEVELS[$this->security_level] ?? ucfirst($this->security_level);
    }

    /**
     * Get the Tailwind CSS color class for the current status badge.
     */
    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'draft'          => 'bg-slate-100 text-slate-700',
            'pending_review' => 'bg-yellow-100 text-yellow-700',
            'approved'       => 'bg-green-100 text-green-700',
            'rejected'       => 'bg-red-100 text-red-700',
            'archived'       => 'bg-purple-100 text-purple-700',
            default          => 'bg-gray-100 text-gray-700',
        };
    }

    /**
     * Get the Tailwind CSS color class for the security level badge.
     */
    public function getSecurityBadgeColorAttribute(): string
    {
        return match ($this->security_level) {
            'public'       => 'bg-blue-100 text-blue-700',
            'normal'       => 'bg-green-100 text-green-700',
            'confidential' => 'bg-orange-100 text-orange-700',
            'secret'       => 'bg-red-100 text-red-700',
            default        => 'bg-gray-100 text-gray-700',
        };
    }

    /**
     * Determine if a user has access to this document based on role, department, and security level.
     */
    public function isAccessibleBy(User $user): bool
    {
        return (new \App\Policies\DocumentPolicy())->view($user, $this);
    }
}