<?php

namespace Modules\Requisition\Http\Resources\RequisitionFlow;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionDetailResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;

class FlowDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'requisition_id' => $this->requisition_id,

            'requisition_action_id' => $this->requisition_action_id,
            'action' => new ActionDetailResource($this->whenLoaded('action')),

            'decider_id' => $this->decider_id,
            'decider_type' => $this->decider_type,
            'decider' => $this->whenLoaded('decider', function () {
                return $this->resolveDeciderResource($this->decider_type, $this->decider);
            }),

            'template_step_id' => $this->template_step_id,
            
            'step' => new StepDetailResource($this->whenLoaded('step')),

            'note' => $this->note,
        ];
    }

    protected function resolveDeciderResource($type, $model)
    {
        $resourceClass = $this->resolveResourceClass($type);

        return class_exists($resourceClass) ?
            new $resourceClass($model) :
            null;
    }

    protected function resolveResourceClass($type): string
    {
        $namespace = str(__NAMESPACE__)->append('\\');

        $resourceClass = str($type)
            ->studly()
            ->prepend($namespace)
            ->append('DeciderResource');

        return $resourceClass;
    }
}
