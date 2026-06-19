<?php

namespace Modules\User\Http\Resources\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;

class FlowResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'total' => $this->sumTotal(),
            'open' => $this->open()->sumTotal(),
            'close' => $this->close()->sumTotal(),
            'actions' => $this->resolveItems(),
        ];
    }

    private function resolveItems()
    {
        return $this->close()->map(fn($flow) =>  [
            'action_id' => $flow->requisition_action_id,
            'count' => $flow->total,
            'title' => $flow->title_action,
            'type' => $flow->code_action
        ]);
    }
}
