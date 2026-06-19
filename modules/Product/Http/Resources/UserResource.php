<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'created_by' => $this->colleague?->first_name . ' ' . $this->colleague?->last_name
        ];
    }

}
