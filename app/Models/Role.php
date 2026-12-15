<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Role Model
 *
 * Defines a user role (e.g., Super Admin, Admin, Document Manager, Staff, Viewer).
 * Roles are linked to Permissions via the role_permissions pivot table (Many-to-Many).
 *
 * @property int $role_id
 * @property string $role_name
 * @property string|null $description
 * @property bool $is_system
 */
class Role extends Model
{
    use HasFactory;

    protected $primaryKey = 'role_id';

    protected $fillable = [
        'role_name',
        'description',
        'is_system',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * One-to-Many: A role can be assigned to many users.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }

    /**
     * Many-to-Many: A role has many permissions through role_permissions pivot.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'role_permissions',
            'role_id',
            'permission_id'
        )->withTimestamps();
    }

    // =========================================================
    // HELPERS
    // =========================================================

    /**
     * Check if this role has a specific permission by name slug.
     *
     * @param string $permissionName  e.g., 'document.create'
     */
    public function hasPermission(string $permissionName): bool
    {
        return $this->permissions->contains('permission_name', $permissionName);
    }

    /**
     * Localized human-readable display label for the role.
     */
    public function getDisplayLabelAttribute(): string
    {
        return match ($this->role_name) {
            'admin'           => __('System Administrator'),
            'director'        => __('Institute Director'),
            'deputy_director' => __('Deputy Director'),
            'head_dept'       => __('Head of Office / Dept'),
            'admin_staff'     => __('Administrative Staff'),
            'staff'           => __('Teacher / Staff'),
            default           => __(trim(collect(explode('/', (string) $this->description))->first() ?: (string) $this->role_name)),
        };
    }

    /**
     * Grant a permission to this role.
     */
    public function grantPermission(Permission $permission): void
    {
        $this->permissions()->syncWithoutDetaching([$permission->permission_id]);
    }

    /**
     * Revoke a permission from this role.
     */
    public function revokePermission(Permission $permission): void
    {
        $this->permissions()->detach($permission->permission_id);
    }
}