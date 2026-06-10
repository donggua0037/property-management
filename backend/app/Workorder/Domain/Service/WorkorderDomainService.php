<?php

declare(strict_types=1);

namespace App\Workorder\Domain\Service;

use App\Common\ErrorCode;
use App\Common\Exception\BusinessException;
use App\Workorder\Domain\Event\WorkorderCreated;
use App\Workorder\Domain\Event\WorkorderGrabbed;
use App\Workorder\Domain\Model\Workorder;
use App\Workorder\Domain\Model\WorkorderLog;
use App\Workorder\Domain\Repository\WorkorderRepositoryInterface;
use Hyperf\DbConnection\Db;
use Hyperf\Di\Annotation\Inject;
use Hyperf\Redis\Redis;
use Psr\EventDispatcher\EventDispatcherInterface;

class WorkorderDomainService
{
    #[Inject]
    protected WorkorderRepositoryInterface $workorderRepository;

    #[Inject]
    protected EventDispatcherInterface $eventDispatcher;

    #[Inject]
    protected Redis $redis;

    public function create(int $submitterId, int $projectId, array $data): Workorder
    {
        $workorderNo = $this->generateWorkorderNo();

        $workorder = $this->workorderRepository->create([
            'workorder_no' => $workorderNo,
            'title' => $data['title'],
            'content' => $data['content'] ?? '',
            'type' => $data['type'] ?? Workorder::TYPE_REPORT,
            'priority' => $data['priority'] ?? Workorder::PRIORITY_NORMAL,
            'status' => Workorder::STATUS_PENDING,
            'submitter_id' => $submitterId,
            'project_id' => $projectId,
            'location' => $data['location'] ?? '',
            'version' => 1,
        ]);

        $this->addLog($workorder->id, $submitterId, WorkorderLog::ACTION_CREATED, '', Workorder::STATUS_PENDING, '创建工单');

        $this->eventDispatcher->dispatch(new WorkorderCreated($workorder));

        return $workorder;
    }

    public function assign(int $workorderId, int $assigneeId, int $operatorId, string $remark = ''): Workorder
    {
        $workorder = $this->getById($workorderId);

        if ($workorder->status !== Workorder::STATUS_PENDING) {
            throw new BusinessException('工单状态不允许派单', ErrorCode::WORKORDER_STATUS_INVALID);
        }

        $this->workorderRepository->update($workorderId, [
            'assignee_id' => $assigneeId,
            'status' => Workorder::STATUS_ASSIGNED,
        ]);

        $workorder->assignee_id = $assigneeId;
        $workorder->status = Workorder::STATUS_ASSIGNED;

        $this->addLog(
            $workorderId,
            $operatorId,
            WorkorderLog::ACTION_ASSIGNED,
            Workorder::STATUS_PENDING,
            Workorder::STATUS_ASSIGNED,
            $remark ?: '派单给处理人员'
        );

        return $workorder;
    }

    public function grab(int $workorderId, int $grabberId, int $projectId): Workorder
    {
        $lockKey = 'workorder:grab:lock:' . $workorderId;
        $locked = $this->redis->set($lockKey, (string) time(), ['NX', 'EX' => 5]);

        if (! $locked) {
            throw new BusinessException('抢单冲突，请重试', ErrorCode::GRAB_CONFLICT);
        }

        try {
            $workorder = $this->getById($workorderId);

            if ($workorder->status !== Workorder::STATUS_PENDING) {
                throw new BusinessException('工单状态不允许抢单', ErrorCode::WORKORDER_STATUS_INVALID);
            }

            if ($workorder->assignee_id !== null) {
                throw new BusinessException('工单已被抢', ErrorCode::WORKORDER_ALREADY_GRABBED);
            }

            $affectedRows = Db::table('workorders')
                ->where('id', $workorderId)
                ->where('version', $workorder->version)
                ->where('status', Workorder::STATUS_PENDING)
                ->whereNull('assignee_id')
                ->update([
                    'assignee_id' => $grabberId,
                    'status' => Workorder::STATUS_ASSIGNED,
                    'version' => Db::raw('version + 1'),
                ]);

            if ($affectedRows <= 0) {
                throw new BusinessException('乐观锁更新失败，请重试', ErrorCode::WORKORDER_OPTIMISTIC_LOCK_FAIL);
            }

            $workorder->assignee_id = $grabberId;
            $workorder->status = Workorder::STATUS_ASSIGNED;
            $workorder->version = $workorder->version + 1;

            $this->addLog(
                $workorderId,
                $grabberId,
                WorkorderLog::ACTION_GRABBED,
                Workorder::STATUS_PENDING,
                Workorder::STATUS_ASSIGNED,
                '抢单成功'
            );

            $this->eventDispatcher->dispatch(new WorkorderGrabbed($workorder, $grabberId));

            return $workorder;
        } finally {
            $this->redis->del($lockKey);
        }
    }

    public function startProcess(int $workorderId, int $operatorId, string $remark = ''): Workorder
    {
        $workorder = $this->getById($workorderId);

        if ($workorder->status !== Workorder::STATUS_ASSIGNED) {
            throw new BusinessException('工单状态不允许开始处理', ErrorCode::WORKORDER_STATUS_INVALID);
        }

        if ($workorder->assignee_id !== $operatorId) {
            throw new BusinessException('只有处理人可以开始处理', ErrorCode::PERMISSION_DENIED);
        }

        $this->workorderRepository->update($workorderId, [
            'status' => Workorder::STATUS_PROCESSING,
        ]);

        $workorder->status = Workorder::STATUS_PROCESSING;

        $this->addLog(
            $workorderId,
            $operatorId,
            WorkorderLog::ACTION_PROCESSING,
            Workorder::STATUS_ASSIGNED,
            Workorder::STATUS_PROCESSING,
            $remark ?: '开始处理工单'
        );

        return $workorder;
    }

    public function complete(int $workorderId, int $operatorId, string $content = ''): Workorder
    {
        $workorder = $this->getById($workorderId);

        if ($workorder->status !== Workorder::STATUS_PROCESSING) {
            throw new BusinessException('工单状态不允许完成', ErrorCode::WORKORDER_STATUS_INVALID);
        }

        if ($workorder->assignee_id !== $operatorId) {
            throw new BusinessException('只有处理人可以完成工单', ErrorCode::PERMISSION_DENIED);
        }

        $this->workorderRepository->update($workorderId, [
            'status' => Workorder::STATUS_COMPLETED,
            'completed_at' => date('Y-m-d H:i:s'),
        ]);

        $workorder->status = Workorder::STATUS_COMPLETED;
        $workorder->completed_at = date('Y-m-d H:i:s');

        $this->addLog(
            $workorderId,
            $operatorId,
            WorkorderLog::ACTION_COMPLETED,
            Workorder::STATUS_PROCESSING,
            Workorder::STATUS_COMPLETED,
            $content ?: '完成工单'
        );

        return $workorder;
    }

    public function close(int $workorderId, int $operatorId, string $reason = ''): Workorder
    {
        $workorder = $this->getById($workorderId);

        if (! in_array($workorder->status, [Workorder::STATUS_COMPLETED, Workorder::STATUS_PENDING], true)) {
            throw new BusinessException('工单状态不允许关闭', ErrorCode::WORKORDER_STATUS_INVALID);
        }

        $fromStatus = $workorder->status;

        $this->workorderRepository->update($workorderId, [
            'status' => Workorder::STATUS_CLOSED,
        ]);

        $workorder->status = Workorder::STATUS_CLOSED;

        $this->addLog(
            $workorderId,
            $operatorId,
            WorkorderLog::ACTION_CLOSED,
            $fromStatus,
            Workorder::STATUS_CLOSED,
            $reason ?: '关闭工单'
        );

        return $workorder;
    }

    public function cancelAssignment(int $workorderId, int $operatorId, string $reason = ''): Workorder
    {
        $workorder = $this->getById($workorderId);

        if ($workorder->status !== Workorder::STATUS_ASSIGNED) {
            throw new BusinessException('工单状态不允许取消分派', ErrorCode::WORKORDER_STATUS_INVALID);
        }

        $this->workorderRepository->update($workorderId, [
            'status' => Workorder::STATUS_PENDING,
            'assignee_id' => null,
        ]);

        $workorder->status = Workorder::STATUS_PENDING;
        $workorder->assignee_id = null;

        $this->addLog(
            $workorderId,
            $operatorId,
            WorkorderLog::ACTION_CANCELLED,
            Workorder::STATUS_ASSIGNED,
            Workorder::STATUS_PENDING,
            $reason ?: '取消分派'
        );

        return $workorder;
    }

    public function getById(int $id): Workorder
    {
        $workorder = $this->workorderRepository->findById($id);
        if ($workorder === null) {
            throw new BusinessException('工单不存在', ErrorCode::NOT_FOUND);
        }
        return $workorder;
    }

    public function list(int $projectId, array $filters = [], int $page = 1, int $pageSize = 20): array
    {
        $conditions = $filters;
        $conditions['project_id'] = $projectId;

        $items = $this->workorderRepository->paginate($page, $pageSize, $conditions);
        $total = $this->workorderRepository->count($conditions);

        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    public function getLogs(int $workorderId): array
    {
        return $this->workorderRepository->getLogs($workorderId)->toArray();
    }

    protected function generateWorkorderNo(): string
    {
        $date = date('Ymd');
        $key = 'workorder:no:' . $date;
        $seq = $this->redis->incr($key);
        if ($seq === 1) {
            $this->redis->expire($key, 86400);
        }
        return 'WO' . $date . str_pad((string) $seq, 6, '0', STR_PAD_LEFT);
    }

    protected function addLog(
        int $workorderId,
        int $operatorId,
        string $action,
        string $fromStatus,
        string $toStatus,
        string $remark = ''
    ): void {
        $this->workorderRepository->addLog($workorderId, [
            'operator_id' => $operatorId,
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'remark' => $remark,
        ]);
    }
}
