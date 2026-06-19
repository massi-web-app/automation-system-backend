<?php

namespace Modules\SimCharge\Http\Resources\Requisition;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsedByResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => $this->getUsedType(),
            'id' => $this->getUsedBy()?->id,
            'name' => $this->getUsedBy()?->full_name ?? $this->getUsedBy()?->title
        ];
    }
}
