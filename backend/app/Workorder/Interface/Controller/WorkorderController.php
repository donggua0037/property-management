<?php

declare(strict_types=1);

namespace App\Workorder\Interface\Controller;

use App\Common\Annotation\Permission;
use App\Common\Controller\AbstractController;
use App\Workorder\Application\Service\WorkorderApplicationService;
use App\Workorder\Interface\Request\WorkorderAssignRequest;
use App\Workorder\Interface\Request\WorkorderCreateRequest;
use Hyperf\Context\Context;
use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Annotation\PostMapping;

#[Controller(prefix: '/api/workorder')]
class WorkorderController extends AbstractController
{
    #[Inject]
    protected WorkorderApplicationService $workorderService;

    #[PostMapping(path: 'create')]
    #[Permission(code: 'workorder:create')]
    public function create(WorkorderCreateRequest $request)
    {
        $currentUser = Context::get('current_user', []);
        $submitterId = (int) ($currentUser['id'] ?? 0);
        if ($submitterId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $validated = $request->validated();
        $projectId = (int) $validated['project_id'];

        $result = $this->workorderService->create($submitterId, $projectId, $validated);

        return $this->success($result);
    }

    #[PostMapping(path: 'assign')]
    #[Permission(code: 'workorder:assign')]
    public function assign(WorkorderAssignRequest $request)
    {
        $currentUser = Context::get('current_user', []);
        $operatorId = (int) ($currentUser['id'] ?? 0);
        if ($operatorId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $validated = $request->validated();
        $workorderId = (int) $validated['workorder_id'];
        $assigneeId = (int) $validated['assignee_id'];
        $remark = $validated['remark'] ?? '';

        $result = $this->workorderService->assign($workorderId, $assigneeId, $operatorId, $remark);

        return $this->success($result);
    }

    #[PostMapping(path: 'grab')]
    #[Permission(code: 'workorder:grab')]
    public function grab()
    {
        $currentUser = Context::get('current_user', []);
        $grabberId = (int) ($currentUser['id'] ?? 0);
        $projectId = (int) ($currentUser['project_id'] ?? 0);
        if ($grabberId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $workorderId = (int) $this->request->input('workorder_id', 0);
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->grab($workorderId, $grabberId, $projectId);

        return $this->success($result);
    }

    #[PostMapping(path: 'start')]
    #[Permission(code: 'workorder:start')]
    public function start()
    {
        $currentUser = Context::get('current_user', []);
        $operatorId = (int) ($currentUser['id'] ?? 0);
        if ($operatorId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $workorderId = (int) $this->request->input('workorder_id', 0);
        $remark = (string) $this->request->input('remark', '');
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->startProcess($workorderId, $operatorId, $remark);

        return $this->success($result);
    }

    #[PostMapping(path: 'complete')]
    #[Permission(code: 'workorder:complete')]
    public function complete()
    {
        $currentUser = Context::get('current_user', []);
        $operatorId = (int) ($currentUser['id'] ?? 0);
        if ($operatorId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $workorderId = (int) $this->request->input('workorder_id', 0);
        $content = (string) $this->request->input('content', '');
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->complete($workorderId, $operatorId, $content);

        return $this->success($result);
    }

    #[PostMapping(path: 'close')]
    #[Permission(code: 'workorder:close')]
    public function close()
    {
        $currentUser = Context::get('current_user', []);
        $operatorId = (int) ($currentUser['id'] ?? 0);
        if ($operatorId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $workorderId = (int) $this->request->input('workorder_id', 0);
        $reason = (string) $this->request->input('reason', '');
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->close($workorderId, $operatorId, $reason);

        return $this->success($result);
    }

    #[PostMapping(path: 'cancel-assign')]
    #[Permission(code: 'workorder:cancel-assign')]
    public function cancelAssign()
    {
        $currentUser = Context::get('current_user', []);
        $operatorId = (int) ($currentUser['id'] ?? 0);
        if ($operatorId <= 0) {
            return $this->error('无法获取当前用户信息', 4001);
        }

        $workorderId = (int) $this->request->input('workorder_id', 0);
        $reason = (string) $this->request->input('reason', '');
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->cancelAssignment($workorderId, $operatorId, $reason);

        return $this->success($result);
    }

    #[GetMapping(path: 'list')]
    #[Permission(code: 'workorder:view')]
    public function list()
    {
        $currentUser = Context::get('current_user', []);
        $projectId = (int) ($currentUser['project_id'] ?? 0);
        if ($projectId <= 0) {
            return $this->error('无法获取当前用户项目信息', 4001);
        }

        $page = (int) $this->request->input('page', 1);
        $pageSize = (int) $this->request->input('page_size', 20);

        $filters = [];
        $status = $this->request->input('status');
        if (! empty($status)) {
            $filters['status'] = $status;
        }
        $type = $this->request->input('type');
        if (! empty($type)) {
            $filters['type'] = $type;
        }
        $priority = $this->request->input('priority');
        if (! empty($priority)) {
            $filters['priority'] = $priority;
        }
        $assigneeId = (int) $this->request->input('assignee_id', 0);
        if ($assigneeId > 0) {
            $filters['assignee_id'] = $assigneeId;
        }
        $submitterId = (int) $this->request->input('submitter_id', 0);
        if ($submitterId > 0) {
            $filters['submitter_id'] = $submitterId;
        }

        $result = $this->workorderService->list($projectId, $filters, $page, $pageSize);

        return $this->success($result);
    }

    #[GetMapping(path: 'detail')]
    #[Permission(code: 'workorder:view')]
    public function detail()
    {
        $workorderId = (int) $this->request->input('workorder_id', 0);
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->getById($workorderId);

        return $this->success($result);
    }

    #[GetMapping(path: 'logs')]
    #[Permission(code: 'workorder:view')]
    public function logs()
    {
        $workorderId = (int) $this->request->input('workorder_id', 0);
        if ($workorderId <= 0) {
            return $this->error('工单ID无效', 4001);
        }

        $result = $this->workorderService->getLogs($workorderId);

        return $this->success($result);
    }
}
