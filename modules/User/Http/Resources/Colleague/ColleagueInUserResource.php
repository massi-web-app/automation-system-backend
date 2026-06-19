<?php

namespace Modules\User\Http\Resources\Colleague;

use Illuminate\Http\Resources\Json\JsonResource;

class ColleagueInUserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'colleague_id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'notional_code' => $this->notional_code,
            'phone' => $this->phone,
        ];
    }
}
