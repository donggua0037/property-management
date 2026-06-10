<?php

declare(strict_types=1);

namespace App\System\Application\Service;

use App\Common\Exception\BusinessException;
use App\System\Domain\Model\User;
use App\System\Domain\Service\UserDomainService;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Hyperf\Di\Annotation\Inject;

class AuthApplicationService
{
    #[Inject]
    protected UserDomainService $userDomainService;

    protected string $jwtSecret;
    protected int $jwtTtl;

    public function __construct()
    {
        $this->jwtSecret = (string) env('JWT_SECRET', 'change-me-to-your-jwt-secret');
        $this->jwtTtl = (int) env('JWT_TTL', '7200');
    }

    public function login(string $username, string $password): array
    {
        $user = $this->userDomainService->findByUsername($username);
        if (! $user) {
            throw new BusinessException('用户名或密码错误', 401);
        }

        if (! $user->isActive()) {
            throw new BusinessException('账号已被禁用', 403);
        }

        if (! $this->userDomainService->verifyPassword($user, $password)) {
            throw new BusinessException('用户名或密码错误', 401);
        }

        $token = $this->generateToken($user);

        return [
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'real_name' => $user->real_name,
                'phone' => $user->phone,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'roles' => $user->roles->pluck('code')->toArray(),
                'permissions' => $user->getPermissions(),
            ],
        ];
    }

    public function generateToken(User $user): string
    {
        $now = time();
        $payload = [
            'iss' => 'property-management',
            'aud' => 'property-management',
            'iat' => $now,
            'exp' => $now + $this->jwtTtl,
            'sub' => (string) $user->id,
            'username' => $user->username,
        ];

        return JWT::encode($payload, $this->jwtSecret, 'HS256');
    }

    public function parseToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
            return (array) $decoded;
        } catch (\Exception) {
            return null;
        }
    }

    public function getUserFromToken(string $token): ?User
    {
        $decoded = $this->parseToken($token);
        if (! $decoded || ! isset($decoded['sub'])) {
            return null;
        }
        try {
            return $this->userDomainService->findById((int) $decoded['sub']);
        } catch (BusinessException) {
            return null;
        }
    }

    public function register(array $data): User
    {
        return $this->userDomainService->create($data);
    }

    public function logout(): bool
    {
        return true;
    }
}
