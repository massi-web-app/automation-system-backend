<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\Receipt;

class ShowReceiptItemsResource extends JsonResource
{


    public function toArray($request): array
    {

        return [
        ];

    }


}
