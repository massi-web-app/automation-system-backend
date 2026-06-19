<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'user_id' => $this->id,
            'personal_code' => $this->personal_code,
            'colleague_id' => $this->colleague?->id,
            'first_name' => $this->colleague?->first_name,
            'last_name' => $this->colleague?->last_name,
            'national_code' => $this->colleague?->national_code,
            'phone' => $this->colleague?->phone,
            'email' => $this->colleague?->email,
        ];
    }
}
