<?php

namespace Modules\User\Http\Resources\Colleague;

use Illuminate\Http\Resources\Json\JsonResource;

class ColleagueNameResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
        ];
    }
}
