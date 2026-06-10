<?php

declare(strict_types=1);

namespace Infrastructure\Auth;

use App\Common\Exception\BusinessException;
use App\System\Domain\Model\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class JwtAuth
{
    protected string $secret;
    protected int $ttl;
    protected string $issuer;

    public function __construct()
    {
        $this->secret = (string) env('JWT_SECRET', 'change-me-to-your-jwt-secret');
        $this->ttl = (int) env('JWT_TTL', '7200');
        $this->issuer = (string) env('JWT_ISSUER', 'property-management');
    }

    public function generateToken(User $user): string
    {
        $now = time();
        $payload = [
            'iss' => $this->issuer,
            'aud' => $this->issuer,
            'iat' => $now,
            'exp' => $now + $this->ttl,
            'sub' => (string) $user->id,
            'username' => $user->username,
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    public function parseToken(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
            return (array) $decoded;
        } catch (ExpiredException) {
            return null;
        } catch (\Exception) {
            return null;
        }
    }

    public function getUserIdFromToken(string $token): ?int
    {
        $decoded = $this->parseToken($token);
        if (! $decoded || ! isset($decoded['sub'])) {
            return null;
        }
        return (int) $decoded['sub'];
    }

    public function verifyToken(string $token): bool
    {
        return $this->parseToken($token) !== null;
    }

    public function extractTokenFromHeader(string $header): ?string
    {
        if (empty($header)) {
            return null;
        }
        if (str_starts_with($header, 'Bearer ')) {
            return substr($header, 7);
        }
        return $header;
    }

    public function getTtl(): int
    {
        return $this->ttl;
    }
}
