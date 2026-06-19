<?php

namespace Modules\User\Http\Resources\User;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\Resources\Colleague\ColleagueAdminResource;


class UserOnlySystemResource extends JsonResource
{

    public function toArray($request): array
    {

        return [

            $this->merge(new UserBasicResource($this)),

            $this->mergeWhen(
                $this->relationLoaded('colleague') && $this->colleague,
                new ColleagueAdminResource($this->colleague)
            ),
        ];
    }
}
