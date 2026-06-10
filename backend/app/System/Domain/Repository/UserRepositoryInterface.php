<?php

declare(strict_types=1);

namespace App\System\Domain\Repository;

use App\System\Domain\Model\User;
use Hyperf\Database\Model\Collection;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findByUsername(string $username): ?User;

    public function findByPhone(string $phone): ?User;

    public function create(array $data): User;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function paginate(int $page = 1, int $pageSize = 20, array $conditions = []): Collection;

    public function count(array $conditions = []): int;

    public function all(): Collection;

    public function findByIds(array $ids): Collection;
}
