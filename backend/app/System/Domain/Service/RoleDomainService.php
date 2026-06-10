<?php

declare(strict_types=1);

namespace App\System\Domain\Service;

use App\Common\Exception\BusinessException;
use App\System\Domain\Model\Role;
use App\System\Domain\Repository\RoleRepositoryInterface;
use Hyperf\Di\Annotation\Inject;

class RoleDomainService
{
    #[Inject]
    protected RoleRepositoryInterface $roleRepository;

    public function findById(int $id): Role
    {
        $role = $this->roleRepository->findById($id);
        if (! $role) {
            throw new BusinessException('角色不存在');
        }
        return $role;
    }

    public function create(array $data): Role
    {
        if ($this->roleRepository->findByCode($data['code'])) {
            throw new BusinessException('角色编码已存在');
        }
        return $this->roleRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $this->findById($id);
        return $this->roleRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $this->findById($id);
        return $this->roleRepository->delete($id);
    }

    public function paginate(int $page = 1, int $pageSize = 20, array $conditions = []): array
    {
        $items = $this->roleRepository->paginate($page, $pageSize, $conditions);
        $total = $this->roleRepository->count($conditions);
        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    public function assignPermissions(int $roleId, array $permissionIds): void
    {
        $role = $this->findById($roleId);
        $role->assignPermissions($permissionIds);
    }
}
