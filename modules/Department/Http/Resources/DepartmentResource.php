<?php

namespace Modules\Department\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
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
            'title' => $this->title,
            'parent' => $this->whenLoaded(
                'parent',
                fn() => new DepartmentResource($this->parent)
            ),
            'children' => DepartmentResource::collection($this->whenLoaded('children')),
            'users_count' => $this->user_departments_count
        ];
    }
}
