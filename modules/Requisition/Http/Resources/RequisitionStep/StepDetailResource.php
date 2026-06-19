<?php

namespace Modules\Requisition\Http\Resources\RequisitionStep;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\AssignmentStrategy\AssignmentDetailResource;
use Modules\Requisition\Http\Resources\TemplateStep\TemplateStepResource;

class StepDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'approver_type' => $this->approver_type,

            'assignment_strategy' => new AssignmentDetailResource($this->whenLoaded('strategy')),

            'approver' => $this->whenLoaded('approver', function () {
                return $this->resolveApproverResource($this->approver_type, $this->approver);
            }),

            $this->mergeWhen(
                !is_null($this->pivot),
                fn() => ["template_step" => new TemplateStepResource($this->pivot)]
            )

        ];
    }

    protected function resolveApproverResource($type, $model)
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
            ->append('ApproverResource');

        return $resourceClass;
    }
}
