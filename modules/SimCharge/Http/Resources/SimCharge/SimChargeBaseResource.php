<?php

namespace Modules\SimCharge\Http\Resources\SimCharge;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\Operator\OperatorResource;

class SimChargeBaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            'code' => $this->code,
            'amount' => $this->amount,
            'operator' => $this->resolveOperator(),
            'usage_status' => $this->usage_status,
            'health_status' => $this->health_status,

            'user_serial' => $this->user_serial,
            'description' => $this->description,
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
}