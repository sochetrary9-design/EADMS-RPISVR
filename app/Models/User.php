<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User Model
 *
 * Represents all system users of RPITSSVR (staff, managers, admins, super admin).
 * Extends Authenticatable for Laravel's built-in auth system.
 *
 * @property int $user_id
 * @property int $role_id
 * @property int|null $department_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string|null $avatar
 * @property string|null $position
 * @property string $status
 * @property \Carbon\Carbon|null $last_login_at
 * @property string|null $last_login_ip
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'role_id',
        'department_id',
        'name',
        'username',
        'email',
        'password',
        'phone',
        'avatar',
        'position',
        'status',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * Many-to-One: A user belongs to one role.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    /**
     * One-to-One: A user has one HR profile.
     */
    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'user_id');
    }

    /**
     * Alias for profile() supporting staffProfile convention.
     */
    public function staffProfile()
    {
        return $this->profile();
    }

    /**
     * Many-to-One: A user belongs to one department.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    /**
     * One-to-Many: A user can create/register many documents.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'created_by', 'user_id');
    }

    /**
     * One-to-Many: A user can upload many document files.
     */
    public function uploadedFiles(): HasMany
    {
        return $this->hasMany(DocumentFile::class, 'uploaded_by', 'user_id');
    }

    /**
     * One-to-Many: A user generates many reports.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'generated_by', 'user_id');
    }

    /**
     * One-to-Many: A user has many document activity log entries.
     */
    public function documentLogs(): HasMany
    {
        return $this->hasMany(DocumentLog::class, 'user_id', 'user_id');
    }

    /**
     * One-to-Many: A user has made many status changes.
     */
    public function statusChanges(): HasMany
    {
        return $this->hasMany(DocumentStatusHistory::class, 'changed_by', 'user_id');
    }

    // =========================================================
    // RBAC HELPERS
    // =========================================================

    /**
     * Check if user's role has a specific permission slug.
     * Uses eager-loaded relationship for performance.
     *
     * @param string $permission  e.g., 'document.approve'
     */
    public function hasPermission(string $permission): bool
    {
        // Super Admin always has all permissions
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->role?->permissions->contains('permission_name', $permission) ?? false;
    }

    /**
     * Check if the user holds a specific role by name.
     *
     * @param string|array $roles  Single role name or array of role names
     */
    public function hasRole(string|array $roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($this->role?->role_name, $roles, true);
    }

    /**
     * Determine if this user is a Super Administrator.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role?->role_name === 'Super Admin';
    }

    /**
     * Determine if this user holds an institute leadership or admin role.
     */
    public function isLeadership(): bool
    {
        return $this->hasRole(['admin', 'director', 'deputy_director']);
    }

    /**
     * Determine if the user account is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Only active users.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope: Filter users by role name.
     */
    public function scopeWithRole($query, string $roleName)
    {
        return $query->whereHas('role', fn ($q) => $q->where('role_name', $roleName));
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Get user's avatar URL or a default placeholder.
     */
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0D8ABC&color=fff&rounded=true&bold=true';
    }

    /**
     * Mask an email address for shoulder-surfing / privacy protection (e.g. pha*****39@gmail.com).
     */
    public static function maskEmail(?string $email): string
    {
        $email = trim((string) $email);
        if ($email === '') {
            return '—';
        }

        if (!str_contains($email, '@')) {
            return mb_substr($email, 0, 2, 'UTF-8') . '***';
        }

        [$local, $domain] = explode('@', $email, 2);
        $len = mb_strlen($local, 'UTF-8');

        if ($len <= 2) {
            return mb_substr($local, 0, 1, 'UTF-8') . '***@' . $domain;
        }

        if ($len <= 5) {
            $stars = str_repeat('*', max(3, $len - 3));
            return mb_substr($local, 0, 2, 'UTF-8') . $stars . mb_substr($local, -1, 1, 'UTF-8') . '@' . $domain;
        }

        $stars = str_repeat('*', min(6, max(3, $len - 5)));

        return mb_substr($local, 0, 3, 'UTF-8') . $stars . mb_substr($local, -2, 2, 'UTF-8') . '@' . $domain;
    }

    /**
     * Return the masked version of this user's email address.
     */
    public function maskedEmail(): string
    {
        return self::maskEmail($this->email);
    }

    /**
     * Accessor alias for $user->masked_email.
     */
    public function getMaskedEmailAttribute(): string
    {
        return $this->maskedEmail();
    }

    /**
     * Determine whether this user holds an institutional placeholder email rather than a personal one.
     */
    public function hasPlaceholderEmail(): bool
    {
        $email = mb_strtolower(trim((string) $this->email), 'UTF-8');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        }

        return str_ends_with($email, '@rpitssvr.edu.kh') || str_ends_with($email, '@example.com');
    }
}