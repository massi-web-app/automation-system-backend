<?php

namespace Modules\Requisition\Service\Requisition;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Enums\RequisitionStatusEnum;
use Modules\Requisition\Repositories\Requisition\RequisitionRepository;
use Modules\Requisition\Service\RequisitionFile\RequisitionFileService;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class MyRequisitionService
{
    public function __construct(
        private RequisitionRepository $repository,
        private RequisitionFileService $fileService,
        private RequisitionFlowService $flowService,
    ) {}

    public function getAll(array $filter): Collection
    {
        $relations = [
            'parent',
            'templateWithTrashed',
            'activeFlow.decider',
            'activeFlow.step.approver',
            'requesterFiles',
        ];


        return $this->repository
            ->with($relations)
            ->where('user_id', Auth::id())
            ->filter($filter)
            ->latest()
            ->get();
    }

    public function update(Model $requisition, array $data): void
    {
        DB::beginTransaction();

        $this->createFilesIfExists(
            $requisition->id,
            Arr::pull($data, 'files')
        );

        if ($requisition->isReturned()) {
            $requisition->status = RequisitionStatusEnum::Pending;
            $this->flowService->goBackToLastFlow($requisition);
        }

        $requisition->fill($data);

        $requisition->save();

        DB::commit();
    }

    public function create(array $data): Model
    {
        $data = array_merge($data, [
            'user_id' => Auth::id(),
            'status' => RequisitionStatusEnum::Draft,
        ]);

        $requisition = $this->repository->create($data);

        $this->createFilesIfExists(
            $requisition->id,
            Arr::pull($data, 'files')
        );

        return $requisition;
    }

    private function createFilesIfExists(int $requisitionId, ?array $files): void
    {
        if (is_null($files)) return;
        $this->fileService->createManyFile($requisitionId, $files);
    }
}
