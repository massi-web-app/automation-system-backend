<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class ShowListItemReceiptDTO
{

    public function __construct(
        public int|string $product_id,
        public int|string $product_batch_id,
        public ?int       $serial_item_index

    )
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            product_id: $data['product_id'],
            product_batch_id: $data['product_batch_id'],
            serial_item_index: $data['serial_item_index'] ?? null
        );
    }


}
