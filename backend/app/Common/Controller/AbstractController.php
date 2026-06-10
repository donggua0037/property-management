<?php

declare(strict_types=1);

namespace App\Common\Controller;

use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Psr\Container\ContainerInterface;

abstract class AbstractController
{
    #[Inject]
    protected ContainerInterface $container;

    #[Inject]
    protected RequestInterface $request;

    #[Inject]
    protected ResponseInterface $response;

    public function success(mixed $data = null, string $message = 'success', int $code = 0): \Psr\Http\Message\ResponseInterface
    {
        return $this->response->json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }

    public function error(string $message = 'error', int $code = 1, mixed $data = null): \Psr\Http\Message\ResponseInterface
    {
        return $this->response->json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }

    public function paginate(mixed $items, int $total, int $page, int $pageSize): \Psr\Http\Message\ResponseInterface
    {
        return $this->success([
            'items' => $items,
            'page_info' => [
                'total' => $total,
                'page' => $page,
                'page_size' => $pageSize,
                'total_pages' => (int) ceil($total / max($pageSize, 1)),
            ],
        ]);
    }
}
