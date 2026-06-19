<?php

namespace Modules\Product\Services\ReceiptService;


use Illuminate\Support\Facades\DB;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\Repositories\ReceiptItemRepository;
use Modules\Product\Repositories\ReceiptRepository;
use Modules\Product\Services\ProductComposition\ProductCompositionService;

readonly class ExitReceiptService
{
    public function __construct(
        private ReceiptRepository          $receiptRepository,
        private ReceiptItemRepository      $itemRepository,
        private ProductCompositionService  $compositionService,
    )
    {
    }


    public function exitReceiptItems(mixed $recipient_items): void
    {
        DB::beginTransaction();

        try {
            $recipientItemsCollection = collect($recipient_items);
            $receiptItemIds = $recipientItemsCollection->pluck('recipient_item_id')->all();

            // یک کوئری برای load همه چیز
            $receiptItems = $this->loadAllRequiredData($receiptItemIds);

            if ($receiptItems->isEmpty()) {
                throw new \Exception('No valid receipt items found');
            }

            // ایجاد receipt
            $receipt = $this->createExitReceipt($receiptItems->first());

            // Prepare کردن همه data ها قبل از insert
            $preparedData = $this->prepareAllItemsData($receipt->id, $receiptItems, $recipientItemsCollection);

            // یک insert برای همه
            if (!empty($preparedData['items_to_insert'])) {
                ReceiptItem::insert($preparedData['items_to_insert']);
            }

            // یک update برای همه
            if (!empty($preparedData['update_conditions'])) {
                $this->bulkUpdateExitReceipts($receipt->id, $preparedData['update_conditions']);
            }

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    private function loadAllRequiredData(array $receiptItemIds)
    {
        return ReceiptItem::query()
            ->with(['receipt:id,recipient_type,recipient_id,signer_user_id'])
            ->whereIn('id', $receiptItemIds)
            ->get(['id', 'receipt_id', 'product_id', 'product_batch_id', 'serial_item_index', 'quantity', 'notes', 'notes'])
            ->keyBy('id');
    }

    private function createExitReceipt(ReceiptItem $receiptItem): Receipt
    {
        return Receipt::create([
            'receipt_number' => (new Receipt())->generateReceiptNumber(),
            'recipient_type' => $receiptItem->receipt->recipient_type,
            'recipient_id' => $receiptItem->receipt->recipient_id,
            'issuer_user_id' => auth()->id(),
            'signer_user_id' => $receiptItem->receipt->signer_user_id,
            'requester_id' => null,
            'status' => Receipt::STATUS_PENDING,
            'notes' => $receiptItem->notes,
            'issued_at' => now(),
            'signed_at' => null,
            'recipient_generation_type' => Receipt::RECIPIENT_EXIT_TYPE,
        ]);
    }

    private function prepareAllItemsData(int $receiptId, $receiptItems, $recipientItemsCollection): array
    {
        $itemsToInsert = [];
        $updateConditions = [];
        $now = now();

        // جمع‌آوری تمام product_ids و batch_ids برای یک کوئری
        $productIds = [];
        $serialItems = [];

        foreach ($recipientItemsCollection as $recipientItem) {
            $receiptItem = $receiptItems->get($recipientItem['recipient_item_id']);
            if (!$receiptItem) continue;

            $productIds[] = $receiptItem->product_id;

            if (!empty($receiptItem->serial_item_index)) {
                $serialItems[] = [
                    'product_id' => $receiptItem->product_id,
                    'product_batch_id' => $receiptItem->product_batch_id,
                    'serial_item_index' => $receiptItem->serial_item_index,
                    'quantity' => $receiptItem->quantity,
                ];
            }
        }

        // یک کوئری برای load همه children
        $allChildren = $this->batchLoadChildren($serialItems);

        // یک کوئری برای load همه attributes
        $allAttributes = $this->batchLoadAllAttributes($serialItems, $allChildren);

        // ساخت آیتم‌ها بدون هیچ کوئری اضافی
        foreach ($recipientItemsCollection as $recipientItem) {
            $receiptItem = $receiptItems->get($recipientItem['recipient_item_id']);
            if (!$receiptItem) continue;

            $itemKey = $this->makeKey($receiptItem->product_id, $receiptItem->product_batch_id, $receiptItem->serial_item_index);

            // Process children و attributes
            if (!empty($receiptItem->serial_item_index)) {
                $children = $allChildren[$itemKey] ?? [];

                foreach ($children as $child) {
                    // Global attributes برای child
                    $childGlobalKey = $this->makeKey($child['product_id'], $child['child_product_batch_id'], null);
                    $childGlobalAttrs = $allAttributes[$childGlobalKey] ?? [];

                    foreach ($childGlobalAttrs as $attr) {
                        $item = $this->makeItemArray($receiptId, $attr, 0, $now);
                        $itemsToInsert[] = $item;
                        $updateConditions[] = $this->makeConditionKey($attr);
                    }

                    // Child item خودش
                    $childKey = $this->makeKey($child['product_id'], $child['child_product_batch_id'], $child['serial_index']);
                    $childAttrs = $allAttributes[$childKey] ?? [];

                    foreach ($childAttrs as $childAttr) {
                        $item = $this->makeItemArray($receiptId, $childAttr, $receiptItem->quantity, $now);
                        $itemsToInsert[] = $item;
                        $updateConditions[] = $this->makeConditionKey($childAttr);
                    }
                }

                // Global attributes برای parent
                $globalKey = $this->makeKey($receiptItem->product_id, $receiptItem->product_batch_id, null);
                $globalAttrs = $allAttributes[$globalKey] ?? [];

                foreach ($globalAttrs as $attr) {
                    $item = $this->makeItemArray($receiptId, $attr, 0, $now);
                    $itemsToInsert[] = $item;
                    $updateConditions[] = $this->makeConditionKey($attr);
                }
            }

            // آیتم اصلی
            $itemsToInsert[] = [
                'receipt_id' => $receiptId,
                'product_batch_id' => $receiptItem->product_batch_id,
                'product_id' => $receiptItem->product_id,
                'serial_item_index' => $receiptItem->serial_item_index,
                'quantity' => $recipientItem['quantity'],
                'notes' => $receiptItem->notes,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $updateConditions[] = $this->makeConditionKey($receiptItem);
        }

        return [
            'items_to_insert' => $itemsToInsert,
            'update_conditions' => array_unique($updateConditions),
        ];
    }

    private function batchLoadChildren(array $serialItems): array
    {
        if (empty($serialItems)) {
            return [];
        }

        $result = [];

        foreach ($serialItems as $item) {
            $children = $this->compositionService->getAllChildren(
                $item['product_id'],
                $item['serial_item_index']
            );

            $key = $this->makeKey($item['product_id'], $item['product_batch_id'], $item['serial_item_index']);
            $result[$key] = $children;
        }

        return $result;
    }

    private function batchLoadAllAttributes(array $serialItems, array $allChildren): array
    {
        $conditions = [];

        // Conditions برای parent items
        foreach ($serialItems as $item) {
            $conditions[] = [
                'product_id' => $item['product_id'],
                'product_batch_id' => $item['product_batch_id'],
                'serial_item_index' => null, // global
            ];
        }

        // Conditions برای children
        foreach ($allChildren as $children) {
            foreach ($children as $child) {
                $conditions[] = [
                    'product_id' => $child['product_id'],
                    'product_batch_id' => $child['child_product_batch_id'],
                    'serial_item_index' => null, // global
                ];

                $conditions[] = [
                    'product_id' => $child['product_id'],
                    'product_batch_id' => $child['child_product_batch_id'],
                    'serial_item_index' => $child['serial_index'], // specific
                ];
            }
        }

        if (empty($conditions)) {
            return [];
        }

        // یک کوئری با UNION برای همه
        $attributes = $this->fetchAttributesBatch($conditions);

        // Index کردن برای دسترسی سریع O(1)
        $indexed = [];
        foreach ($attributes as $attr) {
            $key = $this->makeKey($attr->product_id, $attr->product_batch_id, $attr->serial_item_index);
            $indexed[$key][] = $attr;
        }

        return $indexed;
    }

    private function fetchAttributesBatch(array $conditions): \Illuminate\Support\Collection
    {
        // حذف duplicate ها
        $uniqueConditions = collect($conditions)
            ->unique(fn($c) => "{$c['product_id']}_{$c['product_batch_id']}_" . ($c['serial_item_index'] ?? 'null'))
            ->values();

        if ($uniqueConditions->isEmpty()) {
            return collect();
        }

        // ساخت یک کوئری بهینه با orWhere
        return ProductAttributeValue::query()
            ->where(function ($query) use ($uniqueConditions) {
                foreach ($uniqueConditions as $condition) {
                    $query->orWhere(function ($q) use ($condition) {
                        $q->where('product_id', $condition['product_id'])
                            ->where('product_batch_id', $condition['product_batch_id']);

                        if ($condition['serial_item_index'] === null) {
                            $q->whereNull('serial_item_index');
                        } else {
                            $q->where('serial_item_index', $condition['serial_item_index']);
                        }
                    });
                }
            })
            ->get(['product_id', 'product_batch_id', 'serial_item_index']);
    }

    private function bulkUpdateExitReceipts(int $receiptId, array $conditionKeys): void
    {
        if (empty($conditionKeys)) {
            return;
        }

        $conditions = array_map(fn($key) => explode('|', $key), array_unique($conditionKeys));

        // یک update query با case when برای بهترین performance
        ReceiptItem::query()
            ->whereNull('returned_at')
            ->where(function ($query) use ($conditions) {
                foreach ($conditions as $condition) {
                    $query->orWhere(function ($q) use ($condition) {
                        $q->where('product_id', $condition[0])
                            ->where('product_batch_id', $condition[1]);

                        if ($condition[2] === 'null') {
                            $q->whereNull('serial_item_index');
                        } else {
                            $q->where('serial_item_index', $condition[2]);
                        }
                    });
                }
            })
            ->update(['exit_receipt_id' => $receiptId]);
    }

    private function makeKey($productId, $batchId, $serialIndex): string
    {
        return "{$productId}|{$batchId}|" . ($serialIndex ?? 'null');
    }

    private function makeConditionKey($item): string
    {
        $productId = is_object($item) ? $item->product_id : $item['product_id'];
        $batchId = is_object($item) ? $item->product_batch_id : $item['product_batch_id'];
        $serialIndex = is_object($item) ? $item->serial_item_index : $item['serial_item_index'];

        return "{$productId}|{$batchId}|" . ($serialIndex ?? 'null');
    }

    private function makeItemArray(int $receiptId, $attribute, int $quantity, $timestamp): array
    {
        $productBatchId = is_object($attribute) ? $attribute->product_batch_id : $attribute['product_batch_id'];
        $productId = is_object($attribute) ? $attribute->product_id : $attribute['product_id'];
        $serialItemIndex = is_object($attribute) ? $attribute->serial_item_index : ($attribute['serial_item_index'] ?? null);

        return [
            'receipt_id' => $receiptId,
            'product_batch_id' => $productBatchId,
            'product_id' => $productId,
            'serial_item_index' => $serialItemIndex,
            'quantity' => $quantity,
            'notes' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }



}
