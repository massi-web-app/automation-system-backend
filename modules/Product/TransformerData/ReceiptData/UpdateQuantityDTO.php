<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class UpdateQuantityDTO
{
    public function __construct(public int $quantity, public string $operation)
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            quantity: $data['quantity'],
            operation: $data['operation']
        );
    }

}
