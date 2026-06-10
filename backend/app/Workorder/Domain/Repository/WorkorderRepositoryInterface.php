<?php

declare(strict_types=1);

namespace App\Workorder\Domain\Repository;

use App\Workorder\Domain\Model\Workorder;
use Hyperf\Database\Model\Collection;

interface WorkorderRepositoryInterface
{
    public function findById(int $id): ?Workorder;

    public function create(array $data): Workorder;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function paginate(int $page = 1, int $pageSize = 20, array $conditions = []): Collection;

    public function count(array $conditions = []): int;

    public function addLog(int $workorderId, array $logData): void;

    public function getLogs(int $workorderId): Collection;

    public function findPendingAndAssignable(): Collection;
}
