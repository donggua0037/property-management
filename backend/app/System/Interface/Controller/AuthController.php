<?php

declare(strict_types=1);

namespace App\System\Interface\Controller;

use App\Common\Controller\AbstractController;
use App\System\Application\Service\AuthApplicationService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Annotation\GetMapping;

#[Controller(prefix: '/api/auth')]
class AuthController extends AbstractController
{
    #[Inject]
    protected AuthApplicationService $authService;

    #[PostMapping(path: 'login')]
    public function login()
    {
        $username = (string) $this->request->input('username');
        $password = (string) $this->request->input('password');

        if (empty($username) || empty($password)) {
            return $this->error('用户名和密码不能为空', 400);
        }

        $result = $this->authService->login($username, $password);
        return $this->success($result);
    }

    #[PostMapping(path: 'register')]
    public function register()
    {
        $data = [
            'username' => (string) $this->request->input('username'),
            'password' => (string) $this->request->input('password'),
            'real_name' => (string) $this->request->input('real_name', ''),
            'phone' => (string) $this->request->input('phone', ''),
            'email' => (string) $this->request->input('email', ''),
        ];

        if (empty($data['username']) || empty($data['password'])) {
            return $this->error('用户名和密码不能为空', 400);
        }

        $user = $this->authService->register($data);
        return $this->success([
            'id' => $user->id,
            'username' => $user->username,
            'real_name' => $user->real_name,
        ]);
    }

    #[PostMapping(path: 'logout')]
    public function logout()
    {
        $this->authService->logout();
        return $this->success();
    }

    #[GetMapping(path: 'me')]
    public function me()
    {
        $token = $this->request->getHeaderLine('Authorization');
        $token = str_replace('Bearer ', '', $token);
        if (empty($token)) {
            return $this->error('未登录', 401);
        }
        $user = $this->authService->getUserFromToken($token);
        if (! $user) {
            return $this->error('Token 无效或已过期', 401);
        }
        return $this->success([
            'id' => $user->id,
            'username' => $user->username,
            'real_name' => $user->real_name,
            'phone' => $user->phone,
            'email' => $user->email,
            'avatar' => $user->avatar,
        ]);
    }
}
