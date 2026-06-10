<?php

declare(strict_types=1);

namespace App\Common\Traits;

use Hyperf\Context\Context;
use Hyperf\Database\Model\Builder;

trait DataScopeTrait
{
    public static function bootDataScopeTrait(): void
    {
        $user = Context::get('current_user');
        if ($user === null) {
            return;
        }

        $dataScope = $user['data_scope'] ?? 'self';
        $userId = (int) ($user['id'] ?? 0);
        $projectId = (int) ($user['project_id'] ?? 0);

        static::addGlobalScope('data_scope', function (Builder $builder) use ($dataScope, $userId, $projectId) {
            switch ($dataScope) {
                case 'all':
                    break;
                case 'project':
                    if ($projectId > 0) {
                        $builder->where('project_id', $projectId);
                    }
                    break;
                case 'self':
                default:
                    if ($userId > 0) {
                        $builder->where('created_by', $userId);
                    }
                    break;
            }
        });
    }
}
