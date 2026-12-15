<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Permission Model
 *
 * Granular system capability flags.
 * Permission names follow a dot-notation slug convention: {module}.{action}
 * Examples: document.create, document.approve, user.manage, report.generate
 *
 * @property int $permission_id
 * @property string $permission_name
 * @property string|null $group
 * @property string|null $description
 */
class Permission extends Model
{
    use HasFactory;

    protected $primaryKey = 'permission_id';

    protected $fillable = [
        'permission_name',
        'group',
        'description',
    ];

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * Many-to-Many: A permission belongs to many roles.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_permissions',
            'permission_id',
            'role_id'
        )->withTimestamps();
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope: Filter by permission group.
     */
    public function scopeInGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    // =========================================================
    // STATIC HELPERS
    // =========================================================

    /**
     * All canonical permission slugs used in this system.
     * Useful for seeding and middleware checks.
     */
    public static function allSlugs(): array
    {
        return [
            // --- Document Management ---
            'document.view',
            'document.create',
            'document.edit',
            'document.delete',
            'document.download',
            'document.approve',
            'document.reject',
            'document.archive',
            'document.restore',
            // --- User Management ---
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
            'user.manage_roles',
            // --- Department Management ---
            'department.view',
            'department.create',
            'department.edit',
            'department.delete',
            // --- Document Categories ---
            'category.view',
            'category.create',
            'category.edit',
            'category.delete',
            // --- Reports ---
            'report.view',
            'report.generate',
            'report.export',
            // --- Audit Logs ---
            'log.view',
            // --- System Settings ---
            'system.settings',
            'system.roles',
        ];
    }
}
