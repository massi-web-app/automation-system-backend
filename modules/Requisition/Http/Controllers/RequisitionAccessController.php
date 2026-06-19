<?php

namespace Modules\Requisition\Http\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Requisition\Actions\RequisitionAccess\StoreAction;
use Modules\Requisition\Actions\RequisitionAccess\UpdateAction;
use Modules\Requisition\Http\Requests\RequisitionAccess\StoreRequest;
use Modules\Requisition\Http\Requests\RequisitionAccess\UpdateRequest;
use Modules\Requisition\Http\Resources\RequisitionAccess\GroupAccessResource;
use Modules\Requisition\Models\RequisitionAccess;
use Modules\Requisition\Repositories\RequisitionAccess\RequisitionAccessRepository;
use Modules\Requisition\Service\RequisitionAccess\AccessGrouperService;

class RequisitionAccessController extends BaseController
{

    public function index(RequisitionAccessRepository $repository, AccessGrouperService $groupService)
    {
        $accesses = $repository->getWithRelations();

        $grouped = $groupService->group($accesses);

        return $this->success(GroupAccessResource::collection($grouped));
    }


    public function store(StoreRequest $request, StoreAction $action)
    {
        $action->execute($request->validated());

        return $this->success(null, 'create access successful');
    }

    public function update(UpdateRequest $request, RequisitionAccess $access, UpdateAction $action)
    {
        $action->execute($access, $request->validated());

        return $this->success(null, 'update access successful');
    }

    public function destroy(RequisitionAccess $access)
    {
        $access->delete();
        return $this->success(null, 'delete successful');
    }
}
