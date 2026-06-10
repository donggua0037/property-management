<?php

declare(strict_types=1);

namespace App\Project\Domain\Model;

use App\Common\Traits\DataScopeTrait;
use Hyperf\Database\Model\Model;
use Hyperf\Database\Model\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $address
 * @property string $city
 * @property string $province
 * @property string $contact_person
 * @property string $contact_phone
 * @property string $description
 * @property int $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Project extends Model
{
    use SoftDeletes;
    use DataScopeTrait;

    protected ?string $table = 'projects';

    protected array $fillable = [
        'name', 'code', 'address', 'city', 'province', 'contact_person',
        'contact_phone', 'description', 'status',
    ];

    protected array $casts = [
        'id' => 'integer',
        'status' => 'integer',
    ];

    public const STATUS_ACTIVE = 1;

    public const STATUS_DISABLED = 0;
}
