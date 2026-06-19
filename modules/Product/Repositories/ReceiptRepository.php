<?php

namespace Modules\Product\Repositories;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\TransformerData\ReceiptData\CreateReceiptDTO;
use Modules\Product\TransformerData\ReceiptData\ShowListReceiptDTO;

class ReceiptRepository extends AbstractRepository
{
    public function __construct(Receipt $receipt)
    {
        parent::__construct($receipt);
    }

    public function createReceipt(CreateReceiptDTO $createReceiptDTO, int $issuerUserId): Receipt
    {

        return DB::transaction(function () use ($createReceiptDTO, $issuerUserId) {


            return $this->create([
                'receipt_number' => (new Receipt())->generateReceiptNumber(),
                'recipient_type' => $createReceiptDTO->recipientType,
                'recipient_generation_type' => $createReceiptDTO->recipientGenerationType,
                'recipient_id' => $createReceiptDTO->recipientId,
                'issuer_user_id' => $issuerUserId,
                'signer_user_id' => $createReceiptDTO->signerUserId,
                'status' => Receipt::STATUS_DRAFT,
                "requisition_id" => $createReceiptDTO->requisition_id,
                'description' => $createReceiptDTO->description,
                'issued_at' => now()
            ]);
        });
    }

    public function findById(int $id): ?Receipt
    {
        return $this->query->with(['items.product', 'items.batch'])->find($id);
    }

    public function findByReceiptNumber(string $receiptNumber): ?Receipt
    {
        return $this->query->with(['items.product', 'items.productBatch'])
            ->where('receipt_number', $receiptNumber)
            ->first();
    }


    public function getUserReceipts(int $userId, array $filters = []): Collection
    {
        $query = $this->query->with(['items', 'issuer'])
            ->where(function ($q) use ($userId) {
                $q->where('issuer_user_id', $userId)
                    ->orWhere('recipient_id', $userId);
            });

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }


    public function updateReceipt(int $id, array $data): Model
    {
        $receipt = $this->findById($id);
        return $this->update($receipt, $data);
    }

    public function deleteReceipt(int $id): bool
    {
        return $this->deleteWhere('id', $id);
    }

    public function list(ShowListReceiptDTO $showListReceiptDTO)
    {
        return $this->query->with(['recipient', 'issuer', 'signer'])
            ->where('status', $showListReceiptDTO->status);
    }

    public function filter(array $filters): static
    {
        $this->query->filter($filters);
        return $this;
    }

    public function whereRelatedByUser(int $colleagueId): static
    {
        $this->query->where(
            fn($query) => $query
                ->where(
                    fn($q2) => $q2
                        ->where('recipient_type', 'colleague')
                        ->where('recipient_id', $colleagueId)
                )
                ->orWhere(
                    fn($q3) => $q3
                        ->where('recipient_type', 'department')
                        ->where('signer_user_id', $colleagueId)
                )
        );
        return $this;
    }

    public function whereRecipientDepartment($departmentId)
    {
        $this->query->where(
            fn($query) => $query
                ->where('recipient_type', 'department')
                ->where('recipient_id', $departmentId)
        );

        return $this;
    }


    public function showProductPlacementOfGoods(array $data)
    {
        return $this->productReceipts($data);
    }


    public function productReceipts(array $data)
    {
        $conditions = [
            'product_id' => $data['product_id'],
            'product_batch_id' => $data['product_batch_id'],
        ];

        if (isset($data['serial_item_index'])) {
            $conditions['serial_item_index'] = $data['serial_item_index'];
        }

        return ReceiptItem::query()
            ->where($conditions)
            ->whereNull('returned_at')
            ->whereHas('receipt', function ($query) {
                $query->where([
                    'recipient_generation_type' => Receipt::RECIPIENT_GENERATE_TYPE,
                    'status' => Receipt::STATUS_SIGNED,
                ]);
            })
            ->with([
                'receipt.signer',
                'product'
            ])
            ->orderBy('id', 'desc')
            ->get();
    }

    public function whereColleague($colleagueId)
    {
        $this->query->where('recipient_type', 'colleague')
            ->where('recipient_id', $colleagueId);

        return $this;
    }

    public function hasNotExitItems(): static
    {
        $this->query->whereHas(
            'items',
            function ($itemQuery) {
                $itemQuery->whereNull('exit_receipt_id');
            }
        );

        return $this;
    }

    public function whereGenerate(): static
    {
        $this->query->where('recipient_generation_type', 'generate_receipt');

        return $this;
    }

    public function whereSigned(): static
    {
        $this->query->where('status', Receipt::STATUS_SIGNED);

        return $this;
    }

    public function signedGeneratedForColleague(int $colleagueId): static
    {
        $this->whereSigned()
            ->whereGenerate()
            ->whereColleague($colleagueId);

        return $this;
    }

    public function withRelatedPrimaryItems(): static
    {
        $this->query->withWhereHas('activePrimaryReceiptItems', function ($query) {
            $query->with('product')
                ->without('receipt')
                ->withBatchAttributeValues();
        });

        return $this;
    }

    public function withVisibleRelatedPrimaryItems(): static
    {
        $this->query->withWhereHas('activePrimaryReceiptItems', function ($query) {
            $query->with('product')
                ->without('receipt')
                ->withVisibleAttributeValues();
        });

        return $this;
    }

    public function whereRecipient(string $recipientType, int $recipientId): static
    {
        $this->query
            ->where('recipient_type', $recipientType)
            ->where('recipient_id', $recipientId);

        return $this;
    }
}
