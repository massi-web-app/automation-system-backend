<?php

namespace Modules\Product\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Product\DTOs\ProductMovementDTO;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\TransformerData\ReceiptData\ReceiptItemDTO;
use Modules\Product\TransformerData\ReceiptData\ShowListItemReceiptDTO;

class ReceiptItemRepository extends AbstractRepository
{
    public function __construct(ReceiptItem $receiptItem)
    {
        parent::__construct($receiptItem);
    }


    public function addItem(int $receiptId, ReceiptItemDTO $dto)
    {
        return $this->create([
            'receipt_id' => $receiptId,
            'product_id' => $dto->productId,
            'product_batch_id' => $dto->productBatchId,
            'serial_item_index' => $dto->serialItemIndex,
            'quantity' => $dto->quantity,
            'notes' => $dto->notes,
        ]);
    }

    public function addMultipleItems(int $receiptId, array $items): Collection
    {
        return DB::transaction(function () use ($receiptId, $items) {
            $createdItems = new Collection();

            foreach ($items as $itemDTO) {
                $createdItems->push($this->addItem($receiptId, $itemDTO));
            }

            return $createdItems;
        });
    }

    public function updateItem(int $itemId, array $data): bool
    {
        return $this->query->where('id', $itemId)->update($data);
    }

    public function removeItem(int $itemId): bool
    {
        return $this->query->where('id', $itemId)->delete();
    }

    public function getReceiptItems(int $receiptId): Collection
    {
        return $this->query->with(['product', 'batch'])
            ->where('receipt_id', $receiptId)
            ->get();
    }

    public function addMultipleItemsForSerialProduct(int $receiptId, Collection $result): void
    {

        $addItems = [];
        $existingItems = [];


        $existingItems = ReceiptItem::query()
            ->where('receipt_id', $receiptId)
            ->select('product_id', 'product_batch_id', 'serial_item_index')
            ->get()
            ->map(function ($item) {
                return $item->product_id . '-' . $item->product_batch_id . '-' . $item->serial_item_index;
            })
            ->toArray();


        foreach ($result as $item) {
            $item_values = ProductAttributeValue::query()
                ->where('product_id', $item->product_id)
                ->where('product_batch_id', $item->product_batch_id)
                ->whereNull('serial_item_index')
                ->get();

            foreach ($item_values as $item_value) {
                $uniqueKey = $item->product_id . '-' .
                    $item->product_batch_id . '-' .
                    $item_value->serial_item_index;

                if (!in_array($uniqueKey, $existingItems)) {
                    $addItems[] = [
                        'receipt_id' => $receiptId,
                        'product_id' => $item->product_id,
                        'product_batch_id' => $item->product_batch_id,
                        'serial_item_index' => $item_value->serial_item_index,
                        'notes' => null,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];

                    $existingItems[] = $uniqueKey;
                }
            }
        }

        if (!empty($addItems)) {
            $chunks = array_chunk($addItems, 1000);
            foreach ($chunks as $chunk) {
                ReceiptItem::insert($chunk);
            }
        }
    }


    public function getListItem(ShowListItemReceiptDTO $showListItemReceiptDTO)
    {
        return $this->query->where([
            'product_id' => $showListItemReceiptDTO->product_id,
            'product_batch_id' => $showListItemReceiptDTO->product_batch_id,
            'serial_item_index' => $showListItemReceiptDTO->serial_item_index
        ])->with(['product', 'batch', 'batch.attributeValues', 'receipt'])->first();
    }

    public function whereProductSerial(int $productId, int $batchId, int $serialItem): static
    {
        $this->query->where('product_id', $productId)
            ->where('product_batch_id', $batchId)
            ->where('serial_item_index', $serialItem);

        return $this;
    }


    public function historyProduct(int $productId, int $productBatchId, ?string $serialItemIndex = null): Collection
    {
        $query = $this->query
            ->with([
                'receipt' => function ($query) {
                    $query->with(['issuer', 'signer']);
                },
                'receipt.recipient',
                'exitReceipt' => function ($query) {
                    $query->with(['issuer:id']);
                },
                'batch'
            ])
            ->whereHas('receipt', function ($query) {
                $query->where('status', Receipt::STATUS_SIGNED);
            })
            ->where('product_id', $productId)
            ->where('product_batch_id', $productBatchId);

        if ($serialItemIndex !== null) {
            $query->where('serial_item_index', $serialItemIndex);
        }
        $items = $query
            ->orderByDesc(
                Receipt::select('issued_at')
                    ->whereColumn('receipts.id', 'receipt_items.receipt_id')
                    ->limit(1)
            )
            ->get();

        return $this->transformToMovementHistory($items);
    }

    private function transformToMovementHistory(Collection $items): Collection
    {
        return $items->map(function (ReceiptItem $item) {
            $receipt = $item->receipt;

            return new ProductMovementDTO(
                receiptId: $receipt->id,
                receiptNumber: $receipt->receipt_number,
                movementType: $this->determineMovementType($item),
                recipientType: $receipt->recipient_type,
                recipientId: $receipt->recipient_id,
                recipientName: $this->getRecipientName($receipt),
                quantity: $item->quantity,
                serialIndex: $item->serial_item_index,
                issuedAt: $receipt->issued_at,
                signedAt: $receipt->signed_at,
                returnedAt: $item->returned_at,
                issuerName: $receipt->issuer?->colleague->first_name . ' ' . $receipt->issuer?->colleague->last_name,
                signerName: empty($receipt->signer) ? 'برای شخص صادر شده' :
                    $receipt->signer?->first_name . ' ' . $receipt->signer?->last_name,
                notes: $item->notes,
                status: $this->determineItemStatus($item),
            );
        });
    }

    private function determineMovementType(ReceiptItem $item): string
    {
        if ($item->returned_at !== null) {
            return 'returned';
        }

        if ($item->exit_receipt_id !== null) {
            return 'exit';
        }

        return match ($item->receipt->recipient_generation_type) {
            'generate_receipt' => 'issued',
            'exit_receipt' => 'exit',
            default => 'unknown',
        };
    }

    private function getRecipientName(Receipt $receipt): string
    {
        return match ($receipt->recipient_type) {
            'colleague' => $receipt->recipient?->first_name . ' ' . $receipt->recipient?->last_name,
            'department' => $receipt->recipient?->title,
            default => 'نامشخص',
        };
    }

    private function determineItemStatus(ReceiptItem $item): string
    {

        if ($item->receipt->recipient_generation_type === Receipt::RECIPIENT_GENERATE_TYPE && !empty($item->returned_at)) {
            return "تحویل داده شده";
        }

        return "  برگشت داده شده یا در انتظار امضای رسید خروجی";
    }

    public function orWhereProductSerial(int $productId, int $batchId, int $serialItem): static
    {
        $this->query->orWhere(
            fn($query) => $query
                ->where('product_id', $productId)
                ->where('product_batch_id', $batchId)
                ->where('serial_item_index', $serialItem)
        );

        return $this;
    }

    public function whereExit(): static
    {
        $this->query->whereNotNull('exit_receipt_id');
        return $this;
    }

    public function whereNotExit(): static
    {
        $this->query->whereNull('exit_receipt_id');
        return $this;
    }

    public function count(): int
    {
        $result = $this->query->count();
        $this->newQuery();
        return $result;
    }

    public function whereFromAttributeValues(Collection $attributeValues)
    {
        $this->query->where(function ($query) use ($attributeValues) {
            foreach ($attributeValues as $attributeValue) {
                $query->orWhere(
                    fn($query) => $query
                        ->where(
                            fn($query) => $query
                                ->where('serial_item_index', $attributeValue->serial_item_index)
                                ->where('product_id', $attributeValue->product_id)
                                ->where('product_batch_id', $attributeValue->product_batch_id)
                        )
                );
            }
        });

        return $this;
    }

    public function whereHasGenerateReceipt()
    {
        $this->query->whereHas(
            'receipt',
            fn($query) => $query->generateReceipt()
        );

        return $this;
    }

    public function whereHasSignedGenerateReceipt()
    {
        $this->query->whereHas(
            'receipt',
            fn($query) => $query->generateReceipt()->signed()
        );

        return $this;
    }
}
