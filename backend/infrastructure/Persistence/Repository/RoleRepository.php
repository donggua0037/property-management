<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Repository;

use App\System\Domain\Model\Role;
use App\System\Domain\Repository\RoleRepositoryInterface;
use Hyperf\Database\Model\Builder;
use Hyperf\Database\Model\Collection;

class RoleRepository implements RoleRepositoryInterface
{
    public function findById(int $id): ?Role
    {
        return Role::query()->find($id);
    }

    public function findByCode(string $code): ?Role
    {
        return Role::query()->where('code', $code)->first();
    }

    public function create(array $data): Role
    {
        return Role::query()->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return (bool) Role::query()->where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        return (bool) Role::query()->where('id', $id)->delete();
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

    public function all(): Collection
    {
        return Role::query()->orderBy('id', 'desc')->get();
    }

    protected function applyConditions(array $conditions): Builder
    {
        $query = Role::query();
        foreach ($conditions as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            switch ($key) {
                case 'name':
                    $query->where('name', 'like', "%{$value}%");
                    break;
                case 'code':
                    $query->where('code', 'like', "%{$value}%");
                    break;
                case 'status':
                    $query->where('status', (int) $value);
                    break;
                default:
                    $query->where($key, $value);
                    break;
            }
        }
        return $query;
    }
}
