<?php

namespace Modules\SimCharge\Http\Resources\Assign;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\SimCharge\SimChargeSummaryResource;

class SimChargeAssignResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'total_assign' => $this->total,
            'sim_charges' => SimChargeSummaryResource::collection($this->simCharges)
        ];
    }
}
