<?php

namespace Modules\Product\TransformerData\StepsData;

use Illuminate\Support\Arr;

class ProductUnitsStepData
{

    public function __construct(
        public array $product_units_list
    ) {}

    public static function formArray(array $data): self
    {
        return new self(
            product_units_list: $data['product_units'],
        );
    }

    public function toArray(): array
    {
        return [
            'product_units_list' => $this->product_units_list,
        ];
    }
}
