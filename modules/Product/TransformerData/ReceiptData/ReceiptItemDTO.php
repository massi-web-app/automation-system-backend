<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class   ReceiptItemDTO
{
    public function __construct(
        public int $productId,
        public int $productBatchId,
        public int $quantity = 1,
        public ?int $serialItemIndex = null,
        public ?string $notes = null
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['product_id'],
            productBatchId: $data['product_batch_id'],
            quantity: $data['quantity'],
            serialItemIndex: $data['serial_item_index'] ?? null,
            notes: $data['notes'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'product_batch_id' => $this->productBatchId,
            'quantity' => $this->quantity,
            'serial_item_index' => $this->serialItemIndex,
            'notes' => $this->notes
        ];
    }

}
