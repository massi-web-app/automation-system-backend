<?php

namespace Modules\SimCharge\Http\Resources\Requisition;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\User\UserResource;
use Modules\SimCharge\Http\Resources\Operator\OperatorResource;

class MyReqBaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'requested_amount' => $this->requested_amount,
            'assigned_amount' => $this->assigned_amount,

            'requested_by' => $this->resolveRequestedBy(),

            'operator' => $this->resolveOperator(),

            'target_kind' => $this->target_kind,
            'target' => $this->resolveTarget(),

            'user_note' => $this->user_note,
            'created_at' => $this->created_at_timestamp_ms,
            'is_assigned' => $this->isAssigned(),

        ];
    }

    private function resolveOperator()
    {
        return $this->whenLoaded(
            'operator',
            fn() => new OperatorResource($this->operator),
            $this->operator_id
        );
    }

    private function resolveRequestedBy()
    {
        return $this->whenLoaded(
            'requestedBy',
            fn() => new UserResource($this->requestedBy),
            $this->requested_by
        );
    }


    private function resolveTarget()
    {
        return $this->whenLoaded(
            'target',
            fn() => $this->resolveTargetRelationResource(),
            fn() => $this->resolveTargetBasicResource()
        );
    }

    private function resolveTargetBasicResource(): array
    {
        return [
            'id' => $this->target_id,
            'type' => $this->target_type,
        ];
    }

    private function resolveTargetRelationResource()
    {
        $resourceClass = $this->resolveResourceClass();

        return class_exists($resourceClass) ?
            new $resourceClass($this->target) :
            null;
    }

    private function resolveResourceClass(): string
    {
        $namespace = str(__NAMESPACE__)->append('\\');

        $resourceClass = str($this->target_type)
            ->studly()
            ->prepend($namespace)
            ->append('TargetResource');

        return $resourceClass;
    }
}
