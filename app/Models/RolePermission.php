<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * RolePermission Pivot Model
 *
 * Explicit pivot model for the role_permissions junction table.
 * Allows direct querying and manipulation of role-permission assignments.
 *
 * @property int $role_permission_id
 * @property int $role_id
 * @property int $permission_id
 */
class RolePermission extends Pivot
{
    protected $table = 'role_permissions';
    protected $primaryKey = 'role_permission_id';

    /**
     * Enable timestamps on the pivot (for auditing when permission was granted).
     */
    public $timestamps = true;

    protected $fillable = [
        'role_id',
        'permission_id',
    ];

    // =========================================================
    // RELATIONSHIPS
    // =========================================================

    /**
     * This pivot belongs to a Role.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    /**
     * This pivot belongs to a Permission.
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class, 'permission_id', 'permission_id');
    }
}
