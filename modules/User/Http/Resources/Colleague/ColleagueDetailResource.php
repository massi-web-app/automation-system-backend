<?php

namespace Modules\User\Http\Resources\Colleague;

use Illuminate\Http\Resources\Json\JsonResource;

class ColleagueDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        return [

            $this->merge(new ColleagueBasicResource($this)),
            'created_at' => $this->timestamp_created_at,
            'updated_at' => $this->timestamp_updated_at,
        ];
    }
}
