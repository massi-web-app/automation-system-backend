<?php

namespace Modules\Requisition\Http\Resources\TemplateStep;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepBasicResource;

class TemplateStepResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'id' => $this->id,

            'skip_self_approval' => (bool) $this->skip_self_approval,

            'signature_required' => (bool) $this->signature_required,

            'receipt_required' => (bool) $this->receipt_required,

            'quote_form_required' => (bool) $this->quote_form_required,

            'step_order' => $this->step_order,

            'step' => $this->resolveStep()
        ];
    }

    private function resolveStep()
    {
        return $this->whenLoaded(
            'step',
            fn() => new StepBasicResource($this->step),
            fn() => ['id' => $this->requisition_step_id]
        );
    }
}
