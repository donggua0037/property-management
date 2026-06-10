<?php

declare(strict_types=1);

namespace App\Workorder\Application\Service;

use App\Common\ErrorCode;
use App\Common\Exception\BusinessException;
use App\Workorder\Domain\Model\Workorder;
use App\Workorder\Domain\Service\WorkorderDomainService;
use Hyperf\DbConnection\Annotation\Transactional;
use Hyperf\Di\Annotation\Inject;

class WorkorderApplicationService
{
    #[Inject]
    protected WorkorderDomainService $workorderDomainService;

    public function create(int $submitterId, int $projectId, array $data): array
    {
        if ($submitterId <= 0) {
            throw new BusinessException('提交人ID无效', ErrorCode::PARAM_INVALID);
        }
        if ($projectId <= 0) {
            throw new BusinessException('项目ID无效', ErrorCode::PARAM_INVALID);
        }
        if (empty($data['title'])) {
            throw new BusinessException('工单标题不能为空', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->create($submitterId, $projectId, $data);

        return $this->toDto($workorder);
    }

    #[Transactional]
    public function assign(int $workorderId, int $assigneeId, int $operatorId, string $remark = ''): array
    {
        if ($workorderId <= 0 || $assigneeId <= 0 || $operatorId <= 0) {
            throw new BusinessException('参数无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->assign($workorderId, $assigneeId, $operatorId, $remark);

        return $this->toDto($workorder);
    }

    #[Transactional]
    public function grab(int $workorderId, int $grabberId, int $projectId): array
    {
        if ($workorderId <= 0 || $grabberId <= 0 || $projectId <= 0) {
            throw new BusinessException('参数无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->grab($workorderId, $grabberId, $projectId);

        return $this->toDto($workorder);
    }

    #[Transactional]
    public function startProcess(int $workorderId, int $operatorId, string $remark = ''): array
    {
        if ($workorderId <= 0 || $operatorId <= 0) {
            throw new BusinessException('参数无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->startProcess($workorderId, $operatorId, $remark);

        return $this->toDto($workorder);
    }

    #[Transactional]
    public function complete(int $workorderId, int $operatorId, string $content = ''): array
    {
        if ($workorderId <= 0 || $operatorId <= 0) {
            throw new BusinessException('参数无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->complete($workorderId, $operatorId, $content);

        return $this->toDto($workorder);
    }

    #[Transactional]
    public function close(int $workorderId, int $operatorId, string $reason = ''): array
    {
        if ($workorderId <= 0 || $operatorId <= 0) {
            throw new BusinessException('参数无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->close($workorderId, $operatorId, $reason);

        return $this->toDto($workorder);
    }

    #[Transactional]
    public function cancelAssignment(int $workorderId, int $operatorId, string $reason = ''): array
    {
        if ($workorderId <= 0 || $operatorId <= 0) {
            throw new BusinessException('参数无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->cancelAssignment($workorderId, $operatorId, $reason);

        return $this->toDto($workorder);
    }

    public function getById(int $id): array
    {
        if ($id <= 0) {
            throw new BusinessException('工单ID无效', ErrorCode::PARAM_INVALID);
        }

        $workorder = $this->workorderDomainService->getById($id);

        return $this->toDto($workorder);
    }

    public function list(int $projectId, array $filters = [], int $page = 1, int $pageSize = 20): array
    {
        if ($projectId <= 0) {
            throw new BusinessException('项目ID无效', ErrorCode::PARAM_INVALID);
        }
        if ($page < 1) {
            $page = 1;
        }
        if ($pageSize < 1 || $pageSize > 100) {
            $pageSize = 20;
        }

        $result = $this->workorderDomainService->list($projectId, $filters, $page, $pageSize);

        $items = [];
        foreach ($result['items'] as $workorder) {
            if ($workorder instanceof Workorder) {
                $items[] = $this->toDto($workorder);
            }
        }

        return [
            'items' => $items,
            'total' => $result['total'],
            'page' => $page,
            'page_size' => $pageSize,
        ];
    }

    public function getLogs(int $workorderId): array
    {
        if ($workorderId <= 0) {
            throw new BusinessException('工单ID无效', ErrorCode::PARAM_INVALID);
        }

        return $this->workorderDomainService->getLogs($workorderId);
    }

    protected function toDto(Workorder $workorder): array
    {
        return [
            'id' => $workorder->id,
            'workorder_no' => $workorder->workorder_no,
            'title' => $workorder->title,
            'content' => $workorder->content,
            'type' => $workorder->type,
            'priority' => $workorder->priority,
            'status' => $workorder->status,
            'submitter_id' => $workorder->submitter_id,
            'assignee_id' => $workorder->assignee_id,
            'project_id' => $workorder->project_id,
            'location' => $workorder->location,
            'version' => $workorder->version,
            'completed_at' => $workorder->completed_at,
            'closed_at' => $workorder->closed_at,
            'created_at' => $workorder->created_at,
            'updated_at' => $workorder->updated_at,
        ];
    }
}
