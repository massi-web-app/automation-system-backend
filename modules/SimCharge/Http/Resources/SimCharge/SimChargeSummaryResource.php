<?php

namespace Modules\SimCharge\Http\Resources\SimCharge;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\Report\ReportResource;
use Modules\SimCharge\Http\Resources\Operator\OperatorResource;

class SimChargeSummaryResource extends JsonResource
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
            'code' => $this->code,
            'amount' => $this->amount,
            'operator' => $this->resolveOperator(),
            'health_status' => $this->health_status,
            'description' => $this->description,
            'reports' => ReportResource::collection($this->whenLoaded('reports'))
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
