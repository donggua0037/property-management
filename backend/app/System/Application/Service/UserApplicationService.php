<?php

declare(strict_types=1);

namespace App\System\Application\Service;

use App\System\Domain\Model\User;
use App\System\Domain\Service\UserDomainService;
use Hyperf\Di\Annotation\Inject;

class UserApplicationService
{
    #[Inject]
    protected UserDomainService $userDomainService;

    public function getById(int $id): ?User
    {
        return $this->userDomainService->findById($id);
    }

    public function createUser(array $data): User
    {
        return $this->userDomainService->create($data);
    }

    public function updateUser(int $id, array $data): bool
    {
        return $this->userDomainService->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->userDomainService->delete($id);
    }

    public function listUsers(int $page = 1, int $pageSize = 20, array $conditions = []): array
    {
        return $this->userDomainService->paginate($page, $pageSize, $conditions);
    }

    public function changePassword(int $id, string $oldPassword, string $newPassword): bool
    {
        return $this->userDomainService->changePassword($id, $oldPassword, $newPassword);
    }
}
