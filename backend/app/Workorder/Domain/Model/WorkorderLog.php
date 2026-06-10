<?php

declare(strict_types=1);

namespace App\Workorder\Domain\Model;

use Hyperf\Database\Model\Model;

/**
 * @property int $id
 * @property int $workorder_id
 * @property int $operator_id
 * @property string $action
 * @property string $remark
 * @property string $from_status
 * @property string $to_status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class WorkorderLog extends Model
{
    protected ?string $table = 'workorder_logs';

    protected array $fillable = [
        'workorder_id', 'operator_id', 'action', 'remark', 'from_status', 'to_status',
    ];

    protected array $casts = [
        'id' => 'integer',
        'workorder_id' => 'integer',
        'operator_id' => 'integer',
    ];

    public const ACTION_CREATED = 'created';
    public const ACTION_ASSIGNED = 'assigned';
    public const ACTION_GRABBED = 'grabbed';
    public const ACTION_PROCESSING = 'processing';
    public const ACTION_COMPLETED = 'completed';
    public const ACTION_CLOSED = 'closed';
    public const ACTION_CANCELLED = 'cancelled';
    public const ACTION_REMARK = 'remark';
}
