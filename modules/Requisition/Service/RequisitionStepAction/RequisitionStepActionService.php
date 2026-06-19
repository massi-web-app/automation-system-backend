<?php

namespace Modules\Requisition\Service\RequisitionStepAction;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Repositories\RequisitionStepAction\RequisitionStepActionRepository;


class RequisitionStepActionService
{
    public function __construct(
        protected RequisitionStepActionRepository $repository,
    ) {}

    public function create(array $data): Model
    {
        $stepAction = $this->repository->create($data);
        return $stepAction->load($this->getRelation());
    }

    public function getAll(): Collection
    {
        return $this->repository
            ->with(['actionType', 'requisitionStep'])
            ->get();
    }

    public function update(Model $stepAction, array $data): void
    {
        $stepAction->fill($data);

        if ($stepAction->isClean()) return;

        $stepAction->save();
    }

    public function getWithFilter(array $data): Collection
    {
        return $this->repository
            ->with($this->getRelation())
            ->filter($data)->get();
    }

    private function getRelation(): array
    {
        return [
            'requisitionAction',
            'requisitionStep',
            'requisitionTemplate'
        ];
    }


    public function syncFromStep(array $data, array $actionIds)
    {
        $actionIds = collect($actionIds);

        DB::beginTransaction();

        $stepActions = $this->repository->whereWithArray($data)->get();

        [$existItems, $deleteItems] = $stepActions->partition(function ($stepAction) use ($actionIds) {
            return $actionIds->contains($stepAction->requisition_action_id);
        });

        $insertItems = $actionIds->diff($existItems->pluck('requisition_action_id'));

        $this->repository->destroyFromIds($deleteItems->pluck('id'));

        $insertData = $insertItems->map(
            fn($action) => array_merge($data, [
                'requisition_action_id' => $action,
                'created_at' => now(),
                'updated_at' => now()
            ])
        );

        $this->repository->bulkInsert($insertData->toArray());

        DB::commit();
        return true;
    }
}
