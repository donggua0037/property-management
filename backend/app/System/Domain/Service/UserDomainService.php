<?php

declare(strict_types=1);

namespace App\System\Domain\Service;

use App\Common\Exception\BusinessException;
use App\System\Domain\Model\User;
use App\System\Domain\Repository\UserRepositoryInterface;
use Hyperf\Di\Annotation\Inject;

class UserDomainService
{
    #[Inject]
    protected UserRepositoryInterface $userRepository;

    public function findById(int $id): ?User
    {
        $user = $this->userRepository->findById($id);
        if (! $user) {
            throw new BusinessException('用户不存在');
        }
        return $user;
    }

    public function findByUsername(string $username): ?User
    {
        return $this->userRepository->findByUsername($username);
    }

    public function create(array $data): User
    {
        if ($this->userRepository->findByUsername($data['username'])) {
            throw new BusinessException('用户名已存在');
        }
        if (! empty($data['phone']) && $this->userRepository->findByPhone($data['phone'])) {
            throw new BusinessException('手机号已被使用');
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['status'] = $data['status'] ?? User::STATUS_ACTIVE;

        return $this->userRepository->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $user = $this->findById($id);
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        return $this->userRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $this->findById($id);
        return $this->userRepository->delete($id);
    }

    public function paginate(int $page = 1, int $pageSize = 20, array $conditions = []): array
    {
        $items = $this->userRepository->paginate($page, $pageSize, $conditions);
        $total = $this->userRepository->count($conditions);
        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    public function verifyPassword(User $user, string $password): bool
    {
        return password_verify($password, $user->password);
    }

    public function changePassword(int $id, string $oldPassword, string $newPassword): bool
    {
        $user = $this->findById($id);
        if (! $this->verifyPassword($user, $oldPassword)) {
            throw new BusinessException('原密码错误');
        }
        return $this->userRepository->update($id, [
            'password' => password_hash($newPassword, PASSWORD_BCRYPT),
        ]);
    }
}
