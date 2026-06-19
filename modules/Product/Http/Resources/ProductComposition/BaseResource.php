<?php

namespace Modules\Product\Http\Resources\ProductComposition;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource
{
     public function toArray($request): array
     {
          return [
               'id' => $this->id,
               'parent_product_id' => $this->parent_product_id,
               'child_product_id' => $this->child_product_id,
               'parent_index_id' => $this->parent_index_id,
               'child_index_id' => $this->child_index_id,
               'date_in' => $this->date_in,
               'date_out' => $this->date_out,

          ];
     }
}
