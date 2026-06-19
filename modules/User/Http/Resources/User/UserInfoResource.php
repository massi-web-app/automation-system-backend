<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserInfoResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'personal_code' => $this->personal_code,
            'first_name'=>$this->colleague->first_name,
            'last_name'=>$this->colleague->last_name,
            'status'=>$this->status


        ];

    }

}
