<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserBasicResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'user_id' => $this->id,
            'status' => $this->status,
            "personal_code" => $this->personal_code,
            'created_at' => $this->timestamp_created_at,
            'updated_at' => $this->timestamp_updated_at,
        ];
    }
}
