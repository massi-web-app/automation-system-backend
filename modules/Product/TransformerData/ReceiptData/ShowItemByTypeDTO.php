<?php

namespace Modules\Product\TransformerData\ReceiptData;

use Modules\Product\Models\Receipt;

readonly class ShowItemByTypeDTO
{

    public function __construct(
        public string     $type,
        public string|int $recipient_id,
        public string     $type_generation

    )
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            type: $data['type'],
            recipient_id: $data['recipient_id'],
            type_generation: $data['type_generation'] ?? Receipt::RECIPIENT_GENERATE_TYPE,
        );
    }


}
