<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class StaffDocument extends Model
{
    protected $primaryKey = 'document_id';

    public const DOC_TYPES = [
        'cv_sheet'          => 'សន្លឹកប្រវត្តិរូប (CV / Profile Sheet)',
        'national_id'       => 'អត្តសញ្ញាណប័ណ្ណ (National ID)',
        'diploma'           => 'សញ្ញាបត្រ (Diploma / Certificate)',
        'appointment_other' => 'ប្រកាសតែងតាំង / ឯកសារផ្សេងៗ (Appointment / Other)',
    ];

    protected $fillable = [
        'profile_id',
        'user_id',
        'doc_type',
        'title',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(UserProfile::class, 'profile_id', 'profile_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'user_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::DOC_TYPES[$this->doc_type] ?? self::DOC_TYPES['appointment_other'];
    }

    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->file_path, '/'));
    }

    public function fileExistsOnDisk(): bool
    {
        return $this->file_path && Storage::disk('public')->exists($this->file_path);
    }

    public function isImage(): bool
    {
        if ($this->mime_type && str_starts_with($this->mime_type, 'image/')) {
            return true;
        }

        $ext = strtolower(pathinfo((string) ($this->original_name ?: $this->file_path), PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png'], true);
    }

    public function isPdf(): bool
    {
        if ($this->mime_type === 'application/pdf') {
            return true;
        }

        $ext = strtolower(pathinfo((string) ($this->original_name ?: $this->file_path), PATHINFO_EXTENSION));
        return $ext === 'pdf';
    }
}
