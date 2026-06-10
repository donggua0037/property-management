<?php

declare(strict_types=1);

namespace App\System\Domain\Model;

use App\Common\Traits\DataScopeTrait;
use Hyperf\Database\Model\Model;
use Hyperf\Database\Model\Relations\BelongsToMany;
use Hyperf\Database\Model\SoftDeletes;

/**
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $real_name
 * @property string $phone
 * @property string $email
 * @property int $status
 * @property string $avatar
 * @property string $data_scope
 * @property int|null $project_id
 * @property int|null $created_by
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 * @property Role[]|\Hyperf\Database\Model\Collection $roles
 */
class User extends Model
{
    use SoftDeletes;
    use DataScopeTrait;

    protected ?string $table = 'users';

    protected array $fillable = [
        'username', 'password', 'real_name', 'phone', 'email', 'status', 'avatar',
    ];

    protected array $hidden = [
        'password', 'deleted_at',
    ];

    protected array $casts = [
        'id' => 'integer',
        'status' => 'integer',
    ];

    public const STATUS_ACTIVE = 1;
    public const STATUS_DISABLED = 0;

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    }

    public function getPermissions(): array
    {
        $permissions = [];
        foreach ($this->roles as $role) {
            foreach ($role->permissions as $permission) {
                $permissions[$permission->id] = $permission->code;
            }
        }
        return array_values($permissions);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function disable(): void
    {
        $this->status = self::STATUS_DISABLED;
    }

    public function enable(): void
    {
        $this->status = self::STATUS_ACTIVE;
    }
}
