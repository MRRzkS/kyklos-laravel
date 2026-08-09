<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * A permission is seeded, never created through the interface: each name is
 * hard-wired to a route, so an invented one would guard nothing.
 */
class Permission extends Model
{
    protected $table = 'm_permission';

    protected $primaryKey = 'id_permission';

    protected $fillable = [
        'permission_name',
        'permission_group',
        'description',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_permission',
            'id_permission',
            'id_role'
        );
    }
}
