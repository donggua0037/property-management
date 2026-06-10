<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Repository;

use App\System\Domain\Model\User;
use App\System\Domain\Repository\UserRepositoryInterface;
use Hyperf\Database\Model\Builder;
use Hyperf\Database\Model\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?User
    {
        return User::query()->find($id);
    }

    public function findByUsername(string $username): ?User
    {
        return User::query()->where('username', $username)->first();
    }

    public function findByPhone(string $phone): ?User
    {
        return User::query()->where('phone', $phone)->first();
    }

    public function create(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return (bool) User::query()->where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        return (bool) User::query()->where('id', $id)->delete();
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
        return User::query()->orderBy('id', 'desc')->get();
    }

    public function findByIds(array $ids): Collection
    {
        return User::query()->whereIn('id', $ids)->get();
    }

    protected function applyConditions(array $conditions): Builder
    {
        $query = User::query();
        foreach ($conditions as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            switch ($key) {
                case 'username':
                case 'real_name':
                    $query->where($key, 'like', "%{$value}%");
                    break;
                case 'phone':
                    $query->where('phone', 'like', "%{$value}%");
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
