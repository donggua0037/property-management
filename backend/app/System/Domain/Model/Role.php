<?php

declare(strict_types=1);

namespace App\System\Domain\Model;

use Hyperf\Database\Model\Model;
use Hyperf\Database\Model\Relations\BelongsToMany;
use Hyperf\Database\Model\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $description
 * @property int $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property Permission[]|\Hyperf\Database\Model\Collection $permissions
 * @property User[]|\Hyperf\Database\Model\Collection $users
 */
class Role extends Model
{
    use SoftDeletes;

    protected ?string $table = 'roles';

    protected array $fillable = [
        'name', 'code', 'description', 'status',
    ];

    protected array $casts = [
        'id' => 'integer',
        'status' => 'integer',
    ];

    public const STATUS_ACTIVE = 1;
    public const STATUS_DISABLED = 0;

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles', 'role_id', 'user_id');
    }

    public function assignPermissions(array $permissionIds): void
    {
        $this->permissions()->sync($permissionIds);
    }

    public function hasPermission(string $permissionCode): bool
    {
        return $this->permissions->contains('code', $permissionCode);
    }
}
