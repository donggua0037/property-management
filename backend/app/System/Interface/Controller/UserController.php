<?php

declare(strict_types=1);

namespace App\System\Interface\Controller;

use App\Common\Controller\AbstractController;
use App\System\Application\Service\UserApplicationService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Annotation\PutMapping;
use Hyperf\HttpServer\Annotation\DeleteMapping;

#[Controller(prefix: '/api/users')]
class UserController extends AbstractController
{
    #[Inject]
    protected UserApplicationService $userService;

    #[GetMapping(path: '')]
    public function index()
    {
        $page = (int) $this->request->input('page', 1);
        $pageSize = (int) $this->request->input('page_size', 20);
        $conditions = $this->request->inputs(['username', 'real_name', 'phone', 'status']);
        $conditions = array_filter($conditions, fn ($v) => $v !== null && $v !== '');

        $result = $this->userService->listUsers($page, $pageSize, $conditions);
        return $this->paginate($result['items'], $result['total'], $page, $pageSize);
    }

    #[PostMapping(path: '')]
    public function store()
    {
        $data = $this->request->inputs(['username', 'password', 'real_name', 'phone', 'email', 'avatar']);
        if (empty($data['username']) || empty($data['password'])) {
            return $this->error('用户名和密码不能为空', 400);
        }
        $user = $this->userService->createUser($data);
        return $this->success([
            'id' => $user->id,
            'username' => $user->username,
        ]);
    }

    #[GetMapping(path: '{id:\d+}')]
    public function show(int $id)
    {
        $user = $this->userService->getById($id);
        return $this->success($user);
    }

    #[PutMapping(path: '{id:\d+}')]
    public function update(int $id)
    {
        $data = $this->request->inputs(['real_name', 'phone', 'email', 'avatar', 'status']);
        $this->userService->updateUser($id, $data);
        return $this->success();
    }

    #[DeleteMapping(path: '{id:\d+}')]
    public function destroy(int $id)
    {
        $this->userService->deleteUser($id);
        return $this->success();
    }

    #[PostMapping(path: '{id:\d+}/change-password')]
    public function changePassword(int $id)
    {
        $oldPassword = (string) $this->request->input('old_password');
        $newPassword = (string) $this->request->input('new_password');
        if (empty($oldPassword) || empty($newPassword)) {
            return $this->error('原密码和新密码不能为空', 400);
        }
        $this->userService->changePassword($id, $oldPassword, $newPassword);
        return $this->success();
    }
}
