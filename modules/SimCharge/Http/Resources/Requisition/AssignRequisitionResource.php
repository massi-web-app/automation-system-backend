<?php

namespace Modules\SimCharge\Http\Resources\Requisition;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\User\UserResource;
use Modules\SimCharge\Http\Resources\Operator\OperatorResource;

class AssignRequisitionResource extends JsonResource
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

            'requested_by' => $this->resolveRequestedBy(),

            'requested_amount' => $this->requested_amount,
            'assigned_amount' => $this->assigned_amount,

            'operator' => $this->resolveOperator(),

            'user_note' => $this->user_note,
            'created_at' => $this->created_at_timestamp_ms,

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
}
