<?php

declare(strict_types=1);

namespace App\System\Interface\Controller;

use App\Common\Controller\AbstractController;
use App\System\Domain\Service\RoleDomainService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Annotation\PutMapping;
use Hyperf\HttpServer\Annotation\DeleteMapping;

#[Controller(prefix: '/api/roles')]
class RoleController extends AbstractController
{
    #[Inject]
    protected RoleDomainService $roleService;

    #[GetMapping(path: '')]
    public function index()
    {
        $page = (int) $this->request->input('page', 1);
        $pageSize = (int) $this->request->input('page_size', 20);
        $conditions = $this->request->inputs(['name', 'code', 'status']);
        $conditions = array_filter($conditions, fn ($v) => $v !== null && $v !== '');

        $result = $this->roleService->paginate($page, $pageSize, $conditions);
        return $this->paginate($result['items'], $result['total'], $page, $pageSize);
    }

    #[PostMapping(path: '')]
    public function store()
    {
        $data = [
            'name' => (string) $this->request->input('name'),
            'code' => (string) $this->request->input('code'),
            'description' => (string) $this->request->input('description', ''),
            'status' => (int) $this->request->input('status', 1),
        ];
        if (empty($data['name']) || empty($data['code'])) {
            return $this->error('角色名称和编码不能为空', 400);
        }
        $role = $this->roleService->create($data);
        return $this->success([
            'id' => $role->id,
            'name' => $role->name,
            'code' => $role->code,
        ]);
    }

    #[GetMapping(path: '{id:\d+}')]
    public function show(int $id)
    {
        $role = $this->roleService->findById($id);
        return $this->success($role);
    }

    #[PutMapping(path: '{id:\d+}')]
    public function update(int $id)
    {
        $data = $this->request->inputs(['name', 'description', 'status']);
        $this->roleService->update($id, $data);
        return $this->success();
    }

    #[DeleteMapping(path: '{id:\d+}')]
    public function destroy(int $id)
    {
        $this->roleService->delete($id);
        return $this->success();
    }

    #[PostMapping(path: '{id:\d+}/permissions')]
    public function assignPermissions(int $id)
    {
        $permissionIds = (array) $this->request->input('permission_ids', []);
        $this->roleService->assignPermissions($id, $permissionIds);
        return $this->success();
    }
}
