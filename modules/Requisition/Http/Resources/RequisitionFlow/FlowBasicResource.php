<?php

namespace Modules\Requisition\Http\Resources\RequisitionFlow;

use Illuminate\Http\Resources\Json\JsonResource;

class FlowBasicResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'requisition_id' => $this->requisition_id,

            'requisition_action_id' => $this->requisition_action_id,

            'decider_id' => $this->decider_id,
            'decider_type' => $this->decider_type,

            'template_step_id' => $this->template_step_id,

            'note' => $this->note,
        ];
    }
}
