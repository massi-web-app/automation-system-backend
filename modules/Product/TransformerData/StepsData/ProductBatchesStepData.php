<?php

namespace Modules\Product\TransformerData\StepsData;

class ProductBatchesStepData
{

    public function __construct(
        public int $quantity,
        public string $entry_date,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            quantity: $data['quantity'],
            entry_date: $data['entry_date'],
        );
    }

    public function toArray()
    {
        return [
            'quantity' => $this->quantity,
            'entry_date' => $this->entry_date,
        ];
    }
}