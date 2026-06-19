<?php

namespace Modules\SimCharge\Http\Resources\SimCharge;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\Operator\OperatorResource;

class AnalyticsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'operator_id' => $this->operator_id,
            'amount' =>  $this->amount,
            'total' => (int) $this->total,
            'used_count' => (int) $this->used_count,
            'available_count' =>  $this->calcAvailable(),
            'invalid_count' => (int) $this->invalid_count,
            'reported_count' => (int) $this->reported_count,
            'valid_count' =>  $this->calcValid(),
            'operator' => new OperatorResource($this->whenLoaded('operator')),
        ];
    }

    private function calcAvailable(): int
    {
        return ($this->total) - ($this->used_count);
    }

    private function calcValid(): int
    {
        return ($this->total) - ($this->invalid_count + $this->reported_count);
    }
}
