<?php

namespace Modules\Requisition\Http\Resources\Inbox\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionWithCodeResource;

class ForActionResource extends JsonResource
{


    public function toArray($request): array
    {
        return [
            'actioned' => $this->resolveActioned(),
            'waiting' => $this->resolveWaiting(),
            'items' => $this->resolveItems(),
        ];
    }

    private function resolveItems()
    {
        return $this->map(fn($flow) =>  [
            'action_id' => $flow->requisition_action_id,
            'count' => $flow->total,            
            'action' => $this->when(
                $flow->requisition_action_id,
                new ActionWithCodeResource($flow->action),
                null
            ),
        ]);
    }

    private function resolveActioned()
    {
        return $this->whereActionNotNull()->sum('total');
    }

    private function resolveWaiting()
    {
        return $this->whereActionNull()->sum('total');
    }
}
