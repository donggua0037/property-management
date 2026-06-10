<?php

declare(strict_types=1);

namespace App\Project\Interface\Controller;

use App\Common\Annotation\Permission;
use App\Common\Controller\AbstractController;
use App\Project\Application\Service\ProjectApplicationService;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\DeleteMapping;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\PostMapping;
use Hyperf\HttpServer\Annotation\PutMapping;

#[Controller(prefix: '/api/project')]
class ProjectController extends AbstractController
{
    #[Inject]
    protected ProjectApplicationService $projectService;

    #[PostMapping(path: 'create')]
    #[Permission(code: 'project:create')]
    public function create()
    {
        $data = [
            'name' => (string) $this->request->input('name', ''),
            'code' => (string) $this->request->input('code', ''),
            'address' => (string) $this->request->input('address', ''),
            'city' => (string) $this->request->input('city', ''),
            'province' => (string) $this->request->input('province', ''),
            'contact_person' => (string) $this->request->input('contact_person', ''),
            'contact_phone' => (string) $this->request->input('contact_phone', ''),
            'description' => (string) $this->request->input('description', ''),
        ];

        $result = $this->projectService->create($data);

        return $this->success($result);
    }

    #[PutMapping(path: 'update')]
    #[Permission(code: 'project:update')]
    public function update()
    {
        $id = (int) $this->request->input('id', 0);
        $data = array_filter([
            'name' => $this->request->input('name'),
            'code' => $this->request->input('code'),
            'address' => $this->request->input('address'),
            'city' => $this->request->input('city'),
            'province' => $this->request->input('province'),
            'contact_person' => $this->request->input('contact_person'),
            'contact_phone' => $this->request->input('contact_phone'),
            'description' => $this->request->input('description'),
            'status' => $this->request->input('status'),
        ], fn ($v) => $v !== null);

        $result = $this->projectService->update($id, $data);

        return $this->success($result);
    }

    #[DeleteMapping(path: 'delete')]
    #[Permission(code: 'project:delete')]
    public function delete()
    {
        $id = (int) $this->request->input('id', 0);
        $this->projectService->delete($id);

        return $this->success(null, '删除成功');
    }

    #[GetMapping(path: 'detail')]
    #[Permission(code: 'project:view')]
    public function detail()
    {
        $id = (int) $this->request->input('id', 0);
        $result = $this->projectService->getById($id);

        return $this->success($result);
    }

    #[GetMapping(path: 'list')]
    #[Permission(code: 'project:view')]
    public function list()
    {
        $page = (int) $this->request->input('page', 1);
        $pageSize = (int) $this->request->input('page_size', 20);

        $filters = [];
        $name = $this->request->input('name');
        if (! empty($name)) {
            $filters['name'] = $name;
        }
        $code = $this->request->input('code');
        if (! empty($code)) {
            $filters['code'] = $code;
        }
        $status = $this->request->input('status');
        if ($status !== null && $status !== '') {
            $filters['status'] = $status;
        }

        $result = $this->projectService->list($filters, $page, $pageSize);

        return $this->success($result);
    }
}
