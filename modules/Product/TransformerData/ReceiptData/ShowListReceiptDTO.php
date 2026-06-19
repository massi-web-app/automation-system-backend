<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class ShowListReceiptDTO
{

    public function __construct(
        public string $status,
    )
    {}

    public static function fromRequest(array $data): self
    {
        return new self(
            status: $data['status'],
        );
    }


}
