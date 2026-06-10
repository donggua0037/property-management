<?php

declare(strict_types=1);

namespace App\Project\Application\Service;

use App\Common\ErrorCode;
use App\Common\Exception\BusinessException;
use App\Project\Domain\Model\Project;
use Hyperf\DbConnection\Annotation\Transactional;
use Hyperf\Di\Annotation\Inject;

class ProjectApplicationService
{
    public function create(array $data): array
    {
        if (empty($data['name']) || empty($data['code'])) {
            throw new BusinessException('项目名称和编码不能为空', ErrorCode::PARAM_INVALID);
        }

        $exists = Project::query()->where('code', $data['code'])->exists();
        if ($exists) {
            throw new BusinessException('项目编码已存在', ErrorCode::PARAM_INVALID);
        }

        $project = Project::query()->create([
            'name' => $data['name'],
            'code' => $data['code'],
            'address' => $data['address'] ?? '',
            'city' => $data['city'] ?? '',
            'province' => $data['province'] ?? '',
            'contact_person' => $data['contact_person'] ?? '',
            'contact_phone' => $data['contact_phone'] ?? '',
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? Project::STATUS_ACTIVE,
        ]);

        return $this->toDto($project);
    }

    #[Transactional]
    public function update(int $id, array $data): array
    {
        $project = $this->getModelById($id);

        if (isset($data['code']) && $data['code'] !== $project->code) {
            $exists = Project::query()->where('code', $data['code'])->where('id', '<>', $id)->exists();
            if ($exists) {
                throw new BusinessException('项目编码已存在', ErrorCode::PARAM_INVALID);
            }
        }

        $project->update(array_filter($data, fn ($v) => $v !== null));

        return $this->toDto($project);
    }

    public function delete(int $id): void
    {
        $project = $this->getModelById($id);
        $project->delete();
    }

    public function getById(int $id): array
    {
        $project = $this->getModelById($id);
        return $this->toDto($project);
    }

    public function list(array $filters = [], int $page = 1, int $pageSize = 20): array
    {
        $query = Project::query();

        if (! empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }
        if (! empty($filters['code'])) {
            $query->where('code', 'like', '%' . $filters['code'] . '%');
        }
        if (! empty($filters['status'])) {
            $query->where('status', (int) $filters['status']);
        }
        if (! empty($filters['city'])) {
            $query->where('city', $filters['city']);
        }
        if (! empty($filters['province'])) {
            $query->where('province', $filters['province']);
        }

        $total = $query->count();
        $items = $query->orderBy('id', 'desc')
            ->offset(($page - 1) * $pageSize)
            ->limit($pageSize)
            ->get();

        return [
            'items' => array_map(fn (Project $p) => $this->toDto($p), $items->all()),
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
        ];
    }

    protected function getModelById(int $id): Project
    {
        if ($id <= 0) {
            throw new BusinessException('项目ID无效', ErrorCode::PARAM_INVALID);
        }
        $project = Project::query()->find($id);
        if ($project === null) {
            throw new BusinessException('项目不存在', ErrorCode::NOT_FOUND);
        }
        return $project;
    }

    protected function toDto(Project $project): array
    {
        return [
            'id' => $project->id,
            'name' => $project->name,
            'code' => $project->code,
            'address' => $project->address,
            'city' => $project->city,
            'province' => $project->province,
            'contact_person' => $project->contact_person,
            'contact_phone' => $project->contact_phone,
            'description' => $project->description,
            'status' => $project->status,
            'created_at' => $project->created_at,
            'updated_at' => $project->updated_at,
        ];
    }
}
