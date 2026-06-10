<?php

declare(strict_types=1);

namespace App\Workorder\Domain\Model;

use App\Common\Traits\DataScopeTrait;
use Hyperf\Database\Model\Model;
use Hyperf\Database\Model\Relations\HasMany;
use Hyperf\Database\Model\SoftDeletes;

/**
 * @property int $id
 * @property string $workorder_no
 * @property string $title
 * @property string $content
 * @property string $type
 * @property string $priority
 * @property string $status
 * @property int $submitter_id
 * @property int|null $assignee_id
 * @property int $project_id
 * @property string $location
 * @property int $version
 * @property \Carbon\Carbon|null $completed_at
 * @property \Carbon\Carbon|null $closed_at
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 * @property WorkorderLog[]|\Hyperf\Database\Model\Collection $logs
 */
class Workorder extends Model
{
    use SoftDeletes;
    use DataScopeTrait;

    protected ?string $table = 'workorders';

    protected array $fillable = [
        'workorder_no', 'title', 'content', 'type', 'priority', 'status',
        'submitter_id', 'assignee_id', 'project_id', 'location', 'version',
    ];

    protected array $casts = [
        'id' => 'integer',
        'submitter_id' => 'integer',
        'assignee_id' => 'integer',
        'project_id' => 'integer',
        'version' => 'integer',
    ];

    protected array $dates = [
        'completed_at', 'closed_at',
    ];

    public const STATUS_PENDING = 'PENDING';

    public const STATUS_ASSIGNED = 'ASSIGNED';

    public const STATUS_PROCESSING = 'PROCESSING';

    public const STATUS_COMPLETED = 'COMPLETED';

    public const STATUS_CLOSED = 'CLOSED';

    public const TYPE_REPAIR = 'repair';

    public const TYPE_REPORT = 'report';

    public const PRIORITY_LOW = 'LOW';

    public const PRIORITY_NORMAL = 'NORMAL';

    public const PRIORITY_HIGH = 'HIGH';

    public const PRIORITY_URGENT = 'URGENT';

    public function logs(): HasMany
    {
        return $this->hasMany(WorkorderLog::class, 'workorder_id', 'id');
    }
}
