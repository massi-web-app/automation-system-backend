<?php

namespace Modules\SimCharge\Http\Resources\SimCharge;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SimCharge\Http\Resources\Requisition\UsedByResource;
use Modules\SimCharge\Http\Resources\User\UserResource;

class SimChargeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,

            $this->merge(new SimChargeBaseResource($this)),

            'created_by' => $this->resolveCreatedBy(),

            'used_by' => $this->when(
                $this->isUsed(),
                fn() => new UsedByResource($this->chargeRequisition)
            )
        ];
    }

    private function resolveCreatedBy()
    {
        return $this->whenLoaded(
            'createdBy',
            fn() => new UserResource($this->createdBy),
            $this->created_by
        );
    }
}
