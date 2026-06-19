<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\Resources\Colleague\ColleagueNameResource;

class UserManagerResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            $this->mergeWhen(
                $this->relationLoaded('colleague') && $this->colleague,
                new ColleagueNameResource($this->colleague)
            ),
        ];
    }
}
