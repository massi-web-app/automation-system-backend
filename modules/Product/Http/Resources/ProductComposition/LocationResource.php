<?php

namespace Modules\Product\Http\Resources\ProductComposition;

use Illuminate\Http\Resources\Json\JsonResource;

class LocationResource extends JsonResource
{
     public function toArray($request): array
     {
          return [

               $this->mergeWhen(
                    $request->filled('filter'),
                    ParentAttributeResource::collection($this)
               ),

               $this->mergeWhen(
                    $request->isNotFilled('filter'),
                    [
                         'present' => ParentAttributeResource::collection($this->whereNull('date_out')),
                         'history' => ParentAttributeResource::collection($this->whereNotNull('date_out')),
                    ]
               ),

          ];
     }
}
