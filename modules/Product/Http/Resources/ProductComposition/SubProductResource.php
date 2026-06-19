<?php

namespace Modules\Product\Http\Resources\ProductComposition;

use Illuminate\Http\Resources\Json\JsonResource;

class SubProductResource extends JsonResource
{
     public function toArray($request): array
     {
          return [

               $this->mergeWhen(
                    $request->filled('filter'),
                    ChildAttributeResource::collection($this)
               ),

               $this->mergeWhen(
                    $request->isNotFilled('filter'),
                    [
                         'present' => ChildAttributeResource::collection($this->whereNull('date_out')),
                         'history' => ChildAttributeResource::collection($this->whereNotNull('date_out')),
                    ]
               ),

          ];
     }
}
