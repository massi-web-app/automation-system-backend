<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class RemoveReceiptItemsDTO
{
    public function __construct(public array $receipt_items_ids)
    {
    }

    public static function fromRequest(array $data): self
    {


        return new self(
            receipt_items_ids: $data['receipt_items_ids'],
        );
    }

}
