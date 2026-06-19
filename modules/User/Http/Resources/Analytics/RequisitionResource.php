<?php

namespace Modules\User\Http\Resources\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;

class RequisitionResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'total' => $this->sumTotal(),
            'open' => $this->openStatus()->sumTotal(),
            'close' => $this->closeStatus()->sumTotal(),
            'items' => $this->resolveItems(),
        ];
    }

    private function resolveItems()
    {
        return $this->map(fn($simChargeReq) =>  [
            'status' => $simChargeReq->status,
            'count' => $simChargeReq->total,
        ]);
    }
}
