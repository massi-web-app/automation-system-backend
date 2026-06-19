<?php

namespace Modules\User\Http\Resources\Colleague;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ColleagueBasicResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'colleague_id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'national_code' => $this->national_code,
            'phone' => $this->phone,
        ];
    }
}
