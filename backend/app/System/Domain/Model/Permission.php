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
 * @property string $type
 * @property string $route
 * @property int $parent_id
 * @property int $sort
 * @property int $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property Role[]|\Hyperf\Database\Model\Collection $roles
 */
class Permission extends Model
{
    use SoftDeletes;

    protected ?string $table = 'permissions';

    protected array $fillable = [
        'name', 'code', 'type', 'route', 'parent_id', 'sort', 'status',
    ];

    protected array $casts = [
        'id' => 'integer',
        'parent_id' => 'integer',
        'sort' => 'integer',
        'status' => 'integer',
    ];

    public const TYPE_MENU = 'menu';
    public const TYPE_BUTTON = 'button';
    public const TYPE_API = 'api';

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'permission_id', 'role_id');
    }
}
