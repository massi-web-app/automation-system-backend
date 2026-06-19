<?php

namespace Modules\Product\TransformerData\ReceiptData;

readonly class CreateReceiptDTO
{

    public function __construct(
        public string  $recipientType,
        public string  $recipientGenerationType,
        public int     $recipientId,
        public ?int    $signerUserId = null,
        public ?string $description = null,
        public ?int    $requisition_id = null,
        public array   $items = []
    )
    {
    }

    public static function fromRequest(array $data): self
    {
        return new self(
            recipientType: $data['recipient_type'],
            recipientGenerationType: $data['recipient_generation_type'],
            recipientId: $data['recipient_id'],
            signerUserId: $data['signer_user_id'] ?? null,
            description: $data['description'] ?? null,
            requisition_id: $data['requisition_id'] ?? null,
            items: $data['items'] ?? []
        );
    }


}
