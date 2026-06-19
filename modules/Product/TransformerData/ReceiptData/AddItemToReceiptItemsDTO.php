<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class AddItemToReceiptItemsDTO
{
    public function __construct(
        public array $itemsToAdd = [],
    )
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            itemsToAdd: array_map(
                fn($item) => ReceiptItemDTO::fromArray($item),
                $data['add'] ?? []
            ),
        );
    }

}
