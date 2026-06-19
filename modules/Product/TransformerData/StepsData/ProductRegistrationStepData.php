<?php

namespace Modules\Product\TransformerData\StepsData;

class ProductRegistrationStepData
{
    public function __construct(
        public int $product_category_id,
        public ?string $title = null,
        public ?int $min_stock_alert = null,
        public ?int $product_id = null,
        public ?int $base_unit_id = null,
    ) {}

    public static function formArray(array $data): self
    {
        return new self(
            data_get($data, 'product_category_id'),
            data_get($data, 'title'),
            data_get($data, 'min_stock_alert'),
            data_get($data, 'product_id'),
            data_get($data, 'base_unit_id'),
        );
    }

    public function toArray(): array
    {
        return [
            'product_category_id' => $this->product_category_id,
            'title' => $this->title,
            'min_stock_alert' => $this->min_stock_alert,
            'product_id' => $this->product_id,
            'base_unit_id' => $this->base_unit_id,
        ];
    }

    public function hasProductId(): bool
    {
        return $this->product_id ? true : false;
    }
}
