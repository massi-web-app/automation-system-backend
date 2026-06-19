<?php

namespace Modules\Requisition\Validation;

use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Validation\Validator;
use Modules\Requisition\Service\RequisitionFlow\RequisitionFlowService;

class ValidateFlowIsUser
{
    public function __construct(
        private int $flow,
        private RequisitionFlowService $flowService,
    ) {}

    public function __invoke(Validator $validator): void
    {
        if ($this->isValidFlow()) return;

        $validator->errors()->add('requisition_flow_id', $this->getMessage());
    }

    private function isValidFlow(): bool
    {
        $user = Auth::user();
        return $this->flowService->isFlowForUser($this->flow, $user->id, $user->role_ids);
    }

    private function getMessage()
    {
        return trans('The selected requisition flow is invalid.');
    }
}
