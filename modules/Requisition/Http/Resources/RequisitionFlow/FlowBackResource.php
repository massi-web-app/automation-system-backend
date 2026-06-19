<?php

namespace Modules\Requisition\Http\Resources\RequisitionFlow;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;

class FlowBackResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'flow_id' => $this->id,

            'decider_type' => $this->decider_type,
            'decider' => $this->whenLoaded('decider', function () {
                return $this->resolveDeciderResource($this->decider_type, $this->decider);
            }),

            'step' => new StepDetailResource($this->whenLoaded('step')),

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
