<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Http\Resources\Json\JsonResource;

class UserSummaryResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'personal_code' => $this->personal_code,
            'first_name' => $this->colleague?->first_name,
            'last_name' => $this->colleague?->last_name,
        ];
    }
}
