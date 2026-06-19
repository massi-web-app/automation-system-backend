<?php

namespace Modules\Requisition\Http\Resources\RequisitionFlow;

use Illuminate\Http\Resources\Json\JsonResource;

class FlowPreviousResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'decider_id' => $this->decider_id,
            'decider_type' => $this->decider_type,
            'decider' => $this->whenLoaded('decider', function () {
                return $this->resolveDeciderResource($this->decider_type, $this->decider);
            }),

            'is_signed' => (bool) $this->is_signed,

            'note' => $this->note_for_requester,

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
