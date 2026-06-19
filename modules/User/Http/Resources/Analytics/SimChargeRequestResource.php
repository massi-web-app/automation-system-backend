<?php

namespace Modules\User\Http\Resources\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;

class SimChargeRequestResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'my_requests' => $this->resolveMyRequests(),
            'my_receive' => $this->resolveMyReceive(),
        ];
    }

    private function resolveMyRequests()
    {
        return $this->myRequests->map(fn($simChargeReq) =>  [
            'target_kind' => $simChargeReq->target_kind,
            'count' => $simChargeReq->total,
            'assigned_amount' => $simChargeReq->assigned_amount,
        ]);
    }

    private function resolveMyReceive()
    {

        return [
            'count' => $this->myReceive->total,
            'assigned_amount' => $this->myReceive->assigned_amount,
        ];
    }
}
