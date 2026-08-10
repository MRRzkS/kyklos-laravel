<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasApiTokens;
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'm_user';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'id_role',
        'description',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** Resolved once per request; a single page renders many permission checks. */
    private ?Collection $grantedPermissions = null;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => 'integer',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function hasPermission(string $permissionName): bool
    {
        return $this->permissionNames()->contains($permissionName);
    }

    private function permissionNames(): Collection
    {
        return $this->grantedPermissions ??= $this->role
            ? $this->role->permissions->pluck('permission_name')
            : collect();
    }
}
