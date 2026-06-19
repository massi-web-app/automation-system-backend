<?php

namespace Modules\Requisition\Actions\TemplateStep;

use Illuminate\Support\Facades\DB;
use Modules\Requisition\Models\RequisitionTemplateStep;
use Modules\Requisition\Repositories\RequisitionTemplateStep\RequisitionTemplateStepRepository;

class UpdateAction
{
     public function __construct(
          private RequisitionTemplateStepRepository $repository,
     ) {}

     public function execute(RequisitionTemplateStep $templateStep, array $data): void
     {

          $templateStep->fill($data);

          if ($templateStep->isClean()) return;

          DB::beginTransaction();

          if ($templateStep->isDirty('step_order')) {
               $this->updataOrder($templateStep);
          }

          $templateStep->save();
          DB::commit();
     }

     private function updataOrder(RequisitionTemplateStep $templateStep): void
     {
          $newOrder = $templateStep->step_order;
          $oldOrder = $templateStep->getOriginal('step_order');

          $baseRepo = $this->repository->whereTemplate($templateStep->requisition_template_id);

          (($newOrder < $oldOrder)) ?
               $baseRepo->whereOrderBetween($newOrder, $oldOrder - 1)->incrementOrder() :
               $baseRepo->whereOrderBetween($oldOrder + 1, $newOrder)->decrementOrder();
     }
}
