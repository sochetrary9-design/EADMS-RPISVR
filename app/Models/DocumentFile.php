<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * DocumentFile Model
 *
 * Represents a physical file (PDF, DOCX, XLSX, image) attached to a document.
 * Separates the original filename (display) from the stored filename (security).
 * Supports version tracking for document revisions.
 *
 * @property int $file_id
 * @property int $document_id
 * @property int $uploaded_by
 * @property string $original_name
 * @property string $file_name
 * @property string $file_path
 * @property string $file_extension
 * @property string|null $mime_type
 * @property int $file_size
 * @property int $version
 * @property bool $is_primary
 * @property string|null $remark
 */
class DocumentFile extends Model
{
    use HasFactory;

    protected $primaryKey = 'file_id';

    protected $fillable = [
        'document_id',
        'uploaded_by',
        'original_name',
        'file_name',
        'file_path',
        'file_extension',
        'mime_type',
        'file_size',
        'version',
        'is_primary',
        'remark',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'file_size'  => 'integer',
            'version'    => 'integer',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * Many-to-One: This file belongs to one document.
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id', 'document_id');
    }

    /**
     * Many-to-One: This file was uploaded by one user.
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'user_id');
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Get only primary files.
     */
    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    /**
     * Scope: Get files by extension type.
     */
    public function scopeOfType($query, string $extension)
    {
        return $query->where('file_extension', strtolower($extension));
    }

    // =========================================================
    // ACCESSORS & HELPERS
    // =========================================================

    /**
     * Get the authorized download URL via the protected document file route.
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('documents.files.download', [
            'document' => $this->document_id,
            'file'     => $this->file_id,
        ]);
    }

    /**
     * Get the authorized inline preview URL via the protected document file route.
     */
    public function getPreviewUrlAttribute(): string
    {
        return route('documents.files.preview', [
            'document' => $this->document_id,
            'file'     => $this->file_id,
        ]);
    }

    /**
     * Get human-readable file size (KB, MB).
     */
    public function getHumanFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024) {
            return "{$bytes} B";
        } elseif ($bytes < 1048576) {
            return round($bytes / 1024, 1) . ' KB';
        }
        return round($bytes / 1048576, 2) . ' MB';
    }

    /**
     * Get the appropriate icon name based on file type (for Lucide Icons).
     */
    public function getFileIconAttribute(): string
    {
        return match ($this->file_extension) {
            'pdf'             => 'file-text',
            'doc', 'docx'     => 'file-type',
            'xls', 'xlsx'     => 'table',
            'ppt', 'pptx'     => 'presentation',
            'jpg', 'jpeg',
            'png', 'gif', 'webp' => 'image',
            'zip', 'rar', '7z'   => 'archive',
            default              => 'file',
        };
    }

    /**
     * Resolve which disk ('local' private or legacy 'public') holds the physical file.
     */
    public function resolveDisk(): ?string
    {
        if (Storage::disk('local')->exists($this->file_path)) {
            return 'local';
        }
        if (Storage::disk('public')->exists($this->file_path)) {
            return 'public';
        }
        return null;
    }

    /**
     * Check if the physical file exists in storage.
     */
    public function existsOnDisk(): bool
    {
        return $this->resolveDisk() !== null;
    }
}