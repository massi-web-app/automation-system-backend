<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class InboxReceiptDTO
{
    public function __construct(public string $status, public string $type, public int|array $recipient_id)
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            status: $data['status'],
            type: $data['type'],
            recipient_id: $data['recipient_id']
        );
    }

}
