<?php

namespace Modules\User\Http\Resources\Colleague;

use Illuminate\Http\Resources\Json\JsonResource;

class ColleagueAdminResource extends JsonResource
{
    public function toArray($request): array
    {
        return [

            $this->merge(new ColleagueBasicResource($this)),

            'signature_download_path' => $this->when(
                $this->signature_path,
                "colleague_v1/colleague/$this->id/signature",
                null
            ),
        ];
    }
}
