<?php

namespace Modules\Product\DTOs;

use Carbon\Carbon;

readonly class ProductMovementDTO
{

    public function __construct(
        public int $receiptId,
        public string $receiptNumber,
        public string $movementType,      // issued | exit | returned
        public string $recipientType,     // colleague | department
        public int $recipientId,
        public string $recipientName,
        public int $quantity,
        public ?string $serialIndex,
        public ?string $issuedAt,
        public ?string $signedAt,
        public ?string $returnedAt,
        public ?string $issuerName,
        public ?string $signerName,
        public ?string $notes,
        public string $status,
    ) {}

    public function toArray(): array
    {
        return [
            'receipt_id' => $this->receiptId,
            'receipt_number' => $this->receiptNumber,
            'movement_type' => $this->movementType,
            'movement_type_label' => $this->getMovementTypeLabel(),
            'recipient' => [
                'type' => $this->recipientType,
                'id' => $this->recipientId,
                'name' => $this->recipientName,
            ],
            'quantity' => $this->quantity,
            'serial_index' => $this->serialIndex,
            'batch_number' => $this->batchNumber,
            'dates' => [
                'issued_at' => $this->issuedAt?->toIso8601String(),
                'signed_at' => $this->signedAt?->toIso8601String(),
                'returned_at' => $this->returnedAt?->toIso8601String(),
            ],
            'issuer_name' => $this->issuerName,
            'signer_name' => $this->signerName,
            'notes' => $this->notes,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),
        ];
    }

    private function getMovementTypeLabel(): string
    {
        return match ($this->movementType) {
            'issued' => 'تحویل داده شده',
            'exit' => 'خروجی',
            'returned' => 'برگشت شده',
            default => 'نامشخص',
        };
    }

    private function getStatusLabel(): string
    {
        return match ($this->status) {
            'in_possession' => 'در اختیار تحویل گیرنده',
            'returned_to_warehouse' => 'برگشت به انبار',
            'exited' => 'خارج شده',
            default => 'نامشخص',
        };
    }


}
