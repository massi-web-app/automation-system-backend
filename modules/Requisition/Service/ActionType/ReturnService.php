<?php

namespace Modules\Requisition\Service\ActionType;

use Modules\Requisition\DTOs\ApplyActionDTO;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class ReturnService implements ActionProcess
{

     public function __construct(
          protected RequisitionFlowService $flowService,
     ) {}

     public function validate(ApplyActionDTO $data): void {}

     public function execute(ApplyActionDTO $data): void
     {
          $this->requireFlowBack($data->inputData);

          $oldFlow = $this->flowService
               ->findFlowBack($data->inputData['flow_back']);

          $oldFlow->duplicate([
               'requisition_action_id' => null,
               'flow_back' => $data->flow->id
          ])->save();
     }

     private function requireFlowBack(array $input): void
     {
          if (isset($input['flow_back']) && !is_null($input['flow_back'])) return;

          throw ValidationException::withMessages([
               'flow_back' => ['مرحله بازگشت انتخاب نشده است'],
          ]);
     }
}
