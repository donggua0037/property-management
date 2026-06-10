<?php

declare(strict_types=1);

namespace App\System\Domain\Repository;

use App\System\Domain\Model\Role;
use Hyperf\Database\Model\Collection;

interface RoleRepositoryInterface
{
    public function findById(int $id): ?Role;

    public function findByCode(string $code): ?Role;

    public function create(array $data): Role;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function paginate(int $page = 1, int $pageSize = 20, array $conditions = []): Collection;

    public function count(array $conditions = []): int;

    public function all(): Collection;
}
