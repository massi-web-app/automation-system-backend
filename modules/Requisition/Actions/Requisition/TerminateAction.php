<?php

namespace Modules\Requisition\Actions\Requisition;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Enums\RequisitionStatusEnum;
use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Service\RequisitionAction\RequisitionActionService;

class TerminateAction
{

     public function __construct(
          private RequisitionActionService $actionService,
     ) {}

     public function execute(Requisition $requisition): void
     {
          $actionId  = $this->actionService->getTerminateId();

          if (is_null($actionId)) {
               throw ValidationException::withMessages([
                    "action" => "عملیات مختومه در سیستم میبایست یکبار ثبت شود"
               ]);
          }

          DB::beginTransaction();
          $requisition->status = RequisitionStatusEnum::Terminate;
          $flow = $requisition->latestFlow;
          $flow->decider_type = 'user';
          $flow->decider_id = Auth::id();
          $flow->requisition_action_id = $actionId;

          $requisition->save();
          $flow->save();

          DB::commit();
     }
}
