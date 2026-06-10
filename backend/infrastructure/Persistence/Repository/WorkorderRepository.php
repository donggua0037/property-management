<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Repository;

use App\Workorder\Domain\Model\Workorder;
use App\Workorder\Domain\Model\WorkorderLog;
use App\Workorder\Domain\Repository\WorkorderRepositoryInterface;
use Hyperf\Database\Model\Builder;
use Hyperf\Database\Model\Collection;

class WorkorderRepository implements WorkorderRepositoryInterface
{
    public function findById(int $id): ?Workorder
    {
        return Workorder::query()->find($id);
    }

    public function create(array $data): Workorder
    {
        return Workorder::query()->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return (bool) Workorder::query()->where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        return (bool) Workorder::query()->where('id', $id)->delete();
    }

    public function paginate(int $page = 1, int $pageSize = 20, array $conditions = []): Collection
    {
        return $this->applyConditions($conditions)
            ->orderBy('id', 'desc')
            ->offset(($page - 1) * $pageSize)
            ->limit($pageSize)
            ->get();
    }

    public function count(array $conditions = []): int
    {
        return $this->applyConditions($conditions)->count();
    }

    public function addLog(int $workorderId, array $logData): void
    {
        $logData['workorder_id'] = $workorderId;
        WorkorderLog::query()->create($logData);
    }

    public function getLogs(int $workorderId): Collection
    {
        return WorkorderLog::query()
            ->where('workorder_id', $workorderId)
            ->orderBy('id', 'asc')
            ->get();
    }

    public function findPendingAndAssignable(): Collection
    {
        return Workorder::query()
            ->where('status', Workorder::STATUS_PENDING)
            ->whereNull('deleted_at')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
    }

    protected function applyConditions(array $conditions): Builder
    {
        $query = Workorder::query();
        foreach ($conditions as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            switch ($key) {
                case 'title':
                    $query->where('title', 'like', "%{$value}%");
                    break;
                case 'type':
                case 'priority':
                case 'status':
                case 'project_id':
                    $query->where($key, $value);
                    break;
                case 'submitter_id':
                case 'assignee_id':
                    $query->where($key, (int) $value);
                    break;
                default:
                    $query->where($key, $value);
                    break;
            }
        }
        return $query;
    }
}
