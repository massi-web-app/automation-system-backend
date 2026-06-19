<?php

namespace Modules\Product\Services\ReceiptService;


use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\DB;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Exceptions\DoestNotExistsReceiptItemsInReceipt;
use Modules\Product\Exceptions\InventoryException;
use Modules\Product\Exceptions\ReceiptException;
use Modules\Product\Exceptions\ReceiptItemExistException;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\ProductBatch;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\Product\Repositories\ReceiptItemRepository;
use Modules\Product\Repositories\ReceiptRepository;
use Modules\Product\Services\ProductAttributeValueService\ProductAttributeValueService;
use Modules\Product\Services\ProductComposition\ProductCompositionService;
use Modules\Product\TransformerData\ReceiptData\AddItemToReceiptItemsDTO;
use Modules\Product\TransformerData\ReceiptData\CreateReceiptDTO;
use Modules\Product\TransformerData\ReceiptData\ReceiptItemDTO;
use Modules\Product\TransformerData\ReceiptData\RemoveReceiptItemsDTO;
use Modules\Product\TransformerData\ReceiptData\ShowItemByTypeDTO;
use Modules\Product\TransformerData\ReceiptData\ShowListItemReceiptDTO;
use Modules\Product\TransformerData\ReceiptData\ShowListReceiptDTO;
use Modules\Product\TransformerData\ReceiptData\UpdateQuantityDTO;
use Throwable;

readonly class ReceiptService
{
    public function __construct(
        private ReceiptRepository          $receiptRepository,
        private ReceiptItemRepository      $itemRepository,
        private InventoryValidationService $inventoryValidator,
        private ProductCompositionService  $compositionService,
        private UserGatewayInterface       $userGateway,
        private SignRecipientService       $signRecipientService,
        private ProductAttributeValueService       $productAttributeValueService,
    ) {}


    public function list(ShowListReceiptDTO $showListReceiptDTO): LengthAwarePaginator
    {
        return $this->receiptRepository->list($showListReceiptDTO)->orderBy('id', 'desc')->paginate(10);
    }


    public function createReceipt(CreateReceiptDTO $dto, int $issuerUserId): Receipt
    {
        try {
            return DB::transaction(function () use ($dto, $issuerUserId) {

                $receipt = $this->receiptRepository->createReceipt($dto, $issuerUserId);


                if (!empty($dto->items)) {
                    Context::add('attribute_value_receipt_id', $receipt->id);

                    $itemDTOs = array_map(
                        fn($item) => ReceiptItemDTO::fromArray($item),
                        $dto->items
                    );

                    $allItemsToAdd = $this->collectRelatedItems($itemDTOs);

                    foreach ($allItemsToAdd as $itemDTO) {
                        $this->inventoryValidator->validateAvailability($itemDTO);
                    }


                    foreach ($dto->items as $item) {
                        if (!Arr::has($item, 'update_items')) continue;
                        $productSerialItemDTO = new ProductSerialItemDTO($item['serial_item_index'], $item['product_id'], $item['product_batch_id']);
                        $this->productAttributeValueService->updateOrCreateItems($productSerialItemDTO, $item['update_items']);
                    }

                    $this->itemRepository->addMultipleItems($receipt->id, $allItemsToAdd);
                }

                return $receipt->load('items.product', 'items.batch');
            });
        } catch (\Exception $e) {
            throw new ReceiptException('خطا در ایجاد رسید: ' . $e->getMessage());
        }
    }


    public function AddItemToReceipt(Receipt $receipt, AddItemToReceiptItemsDTO $dto)
    {

        if (!$receipt->canBeEdited()) {
            throw new ReceiptException('امکان اضافه آیتم به رسید وجود ندارد.');
        }


        return DB::transaction(function () use ($receipt, $dto) {

            if (!empty($dto->itemsToAdd)) {
                $this->addItemsToReceiptInternal($receipt, $dto->itemsToAdd);
            }

            return $receipt->fresh('items.product');
        });
    }

    /**
     * @throws InventoryException
     */
    private function addItemsToReceiptInternal($receipt, array $itemDTOs): void
    {
        $allItemsToAdd = $this->collectRelatedItemsWithCheck($itemDTOs, $receipt->id);

        $existingItems = $receipt->items->map(function ($item) {
            return $item->product_id . '-' . ($item->serial_item_index ?? 'null');
        })->toArray();

        $newItems = [];
        foreach ($allItemsToAdd as $itemDTO) {
            $key = $itemDTO->productId . '-' . ($itemDTO->serialItemIndex ?? 'null');
            if (!in_array($key, $existingItems)) {
                $this->inventoryValidator->validateAvailability($itemDTO);
                $newItems[] = $itemDTO;
            }
        }

        if (!empty($newItems)) {
            $this->itemRepository->addMultipleItems($receipt->id, $newItems);
        } else {
            $this->inventoryValidator->validateAvailability($itemDTOs[0]);
            $this->itemRepository->addMultipleItems($receipt->id, $itemDTOs);
        }
    }


    private function collectRelatedItems(array $itemDTOs): array
    {
        $allRelatedProducts = new Collection();
        $processedKeys = [];
        $allItems = [];

        foreach ($itemDTOs as $itemDTO) {

            $checkIsSerial = DB::table('product_attribute_values')
                ->where('product_id', $itemDTO->productId)
                ->where('product_batch_id', $itemDTO->productBatchId)
                ->where('serial_item_index', $itemDTO->serialItemIndex)
                ->first();


            if (!empty($checkIsSerial->serial_item_index)) {

                $key = $itemDTO->productId . '-' . ($itemDTO->serialItemIndex ?? 'null');

                if (isset($processedKeys[$key])) {
                    continue;
                }


                $relatedProducts = $this->compositionService->getAllRelatedProductsSorted(
                    $itemDTO->productId,
                    $itemDTO->serialItemIndex,
                    1,
                    $itemDTO->productBatchId
                );


                foreach ($relatedProducts as $related) {
                    $relatedKey = $related['product_id'] . '-' . ($related['serial_index'] ?? 'null');

                    if ($related['relation_type'] === 'self') {
                        $related['original_notes'] = $itemDTO->notes;
                    }

                    if (!$allRelatedProducts->has($relatedKey)) {
                        $related['quantity'] = $itemDTO->quantity;
                        $allRelatedProducts->put($relatedKey, $related);
                    }
                }

                $processedKeys[$key] = true;

                $sortedProducts = $allRelatedProducts->sortBy('level')->values();

                foreach ($sortedProducts as $related) {

                    $notes = null;
                    if (isset($related['original_notes'])) {
                        $notes = $related['original_notes'];
                    } elseif ($related['relation_type'] !== 'self') {
                        $levelText = abs($related['level'] ?? 0);
                        $notes = "اضافه شده بعنوان {$this->getRelationLabel($related['relation_type'])}";
                        if ($levelText > 0) {
                            $notes .= " (سطح {$levelText})";
                        }
                    }


                    $allItems[] = new ReceiptItemDTO(
                        productId: $related['product_id'],
                        productBatchId: $related['product_batch_id'],
                        quantity: $related['quantity'],
                        serialItemIndex: $related['serial_index'] ?? null,
                        notes: $notes
                    );
                }

                foreach ($relatedProducts as $key => $relatedProduct) {


                    $attach_global_attributes = $this->findGlobalAttributeProduct(
                        $relatedProduct['product_id'] ?? null,
                        $relatedProduct['product_batch_id'] ?? null
                    );

                    foreach ($attach_global_attributes as $attach_global_attribute) {
                        $allItems[] = new ReceiptItemDTO(
                            productId: $attach_global_attribute->product_id,
                            productBatchId: $attach_global_attribute->product_batch_id,
                            quantity: 0,
                            serialItemIndex: null,
                            notes: 'ویژگی عمومی محصول'
                        );
                    }
                }
            } else {
                $allItems[] = new ReceiptItemDTO(
                    productId: $itemDTO->productId,
                    productBatchId: $itemDTO->productBatchId,
                    quantity: $itemDTO->quantity,
                    serialItemIndex: $itemDTO->serialItemIndex,
                    notes: null
                );
            }
        }

        return $allItems;
    }


    /**
     * Collect related items and check if they already exist in receipt
     * @param array $itemDTOs
     * @param int $receiptId
     * @return array
     */
    private function collectRelatedItemsWithCheck(array $itemDTOs, int $receiptId): array
    {
        $allRelatedProducts = new Collection();
        $processedKeys = [];

        // Get existing items in receipt for checking duplicates
        $existingItems = $this->itemRepository->getReceiptItems($receiptId)->map(function ($item) {
            return $item->product_id . '-' . ($item->serial_item_index ?? 'null');
        })->toArray();

        foreach ($itemDTOs as $itemDTO) {
            $key = $itemDTO->productId . '-' . ($itemDTO->serialItemIndex ?? 'null');

            if (isset($processedKeys[$key])) {
                continue;
            }

            $relatedProducts = $this->compositionService->getAllRelatedProductsSorted(
                $itemDTO->productId,
                $itemDTO->serialItemIndex,
                $itemDTO->quantity,
                $itemDTO->productBatchId
            );


            foreach ($relatedProducts as $related) {
                $relatedKey = $related['product_id'] . '-' . ($related['serial_index'] ?? 'null');

                // Check if this item already exists in receipt
                if (in_array($relatedKey, $existingItems)) {
                    continue; // Skip items that already exist in receipt
                }

                if ($related['relation_type'] === 'self') {
                    $related['original_notes'] = $itemDTO->notes;
                }

                if (!$allRelatedProducts->has($relatedKey)) {
                    $allRelatedProducts->put($relatedKey, $related);
                }
            }

            $processedKeys[$key] = true;
        }

        $sortedProducts = $allRelatedProducts->sortBy('level')->values();

        $allItems = [];
        foreach ($sortedProducts as $related) {
            $batch = ProductBatch::query()
                ->where('batch_quantity', '>', 0)
                ->find($related['product_batch_id']);


            if (!$batch) {
                continue;
            }

            $notes = null;
            if (isset($related['original_notes'])) {
                $notes = $related['original_notes'];
            } elseif ($related['relation_type'] !== 'self') {
                $levelText = abs($related['level'] ?? 0);
                $notes = "اضافه شده بعنوان {$this->getRelationLabel($related['relation_type'])}";
                if ($levelText > 0) {
                    $notes .= " (سطح {$levelText})";
                }
            }

            $allItems[] = new ReceiptItemDTO(
                productId: $related['product_id'],
                productBatchId: $batch->id,
                quantity: $related['quantity'] ?? 1,
                serialItemIndex: $related['serial_index'] ?? null,
                notes: $notes
            );
        }

        return $allItems;
    }


    public function removeReceiptItems(RemoveReceiptItemsDTO $receiptItemsIdsDTO, Receipt $receipt): void
    {
        try {

            DB::beginTransaction();

            if (!$receipt->canBeEdited()) {
                throw new ReceiptException('امکان حذف آیتم رسید وجود ندارد.');
            }


            $receiptItemsIdsValid = $receipt->items->pluck('id', 'id')->toArray();


            $checkValidItemsExist = array_diff($receiptItemsIdsDTO->receipt_items_ids, $receiptItemsIdsValid);


            if (!empty($checkValidItemsExist)) {
                throw new DoestNotExistsReceiptItemsInReceipt("ای دی آیتم های که فرستاده شده مربوط به این رسید نمیباشد.");
            }

            $this->productAttributeValueService->restoreUpdateValueFromReceipt($receipt->id);

            foreach ($receiptItemsIdsDTO->receipt_items_ids as $receiptItemId) {
                $this->removeItemWithRelated($receiptItemId);
            }


            $receipt->load('items');

            if ($receipt->items->count() === 0) {
                $receipt->forceDelete();
            }


            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }
    }


    public function changeStatus(array $validated, Receipt $receipt): Receipt
    {
        try {
            $status = $validated['status'];
            $this->updateStatusReceipt($receipt, $status);

            if (Receipt::STATUS_CANCELLED === $status || Receipt::STATUS_REJECT === $status) {
                if ($receipt->recipient_generation_type !== Receipt::RECIPIENT_EXIT_TYPE) {
                    foreach ($receipt->items as $item) {
                        $item->product->increaseQuantity($item->quantity, 'total_quantity');

                        $item->batch->increaseQuantity($item->quantity, 'batch_status_quantity');
                    }
                }
            }

            return $receipt;
        } catch (\Exception $exception) {
            throw $exception;
        }
    }

    private function removeItemWithRelated(int $itemId): void
    {
        $relatedReceiptItemsProductIds = [];
        $relatedReceiptItemsSerialItemIds = [];


        $receiptItem = $this->itemRepository->find($itemId)->load(['batch', 'product']);


        if (!empty($receiptItem)) {

            $productAttributeValues = DB::table('product_attribute_values')
                ->where('product_id', $receiptItem->product_id)
                ->where('product_batch_id', $receiptItem->product_batch_id)
                ->where('serial_item_index', $receiptItem->serial_item_index)
                ->first();


            if (!empty($productAttributeValues->serial_item_index)) {
                $relatedProducts = $this->compositionService->getAllRelatedProductsSorted($receiptItem->product_id, $receiptItem->serial_item_index, null, $receiptItem->product_batch_id);

                foreach ($relatedProducts as $relatedProduct) {
                    if (!empty($relatedProduct['product_id']) && !empty($relatedProduct['serial_index'])) {
                        $relatedReceiptItemsProductIds[] = $relatedProduct['product_id'];
                        $relatedReceiptItemsSerialItemIds[] = $relatedProduct['serial_index'];
                    }
                }


                if (count($relatedReceiptItemsProductIds) > 0 && count($relatedReceiptItemsSerialItemIds) > 0) {
                    foreach ($relatedReceiptItemsProductIds as $relatedReceiptItemsProductId) {
                        DB::table('receipt_items')
                            ->where('product_id', $relatedReceiptItemsProductId)
                            ->whereNull('serial_item_index')
                            ->where('quantity', 0)
                            ->where('receipt_id', $receiptItem->receipt_id)
                            ->delete();
                    }

                    $productItemRelates = $this->itemRepository
                        ->with(['product', 'batch'])
                        ->whereIn('product_id', $relatedReceiptItemsProductIds)
                        ->whereIn('serial_item_index', $relatedReceiptItemsSerialItemIds)
                        ->whereHas('receipt', function ($query) {
                            $query->where('status', Receipt::STATUS_DRAFT);
                        })
                        ->get();

                    foreach ($productItemRelates as $productItemRelate) {
                        $productItemRelate->product->increaseQuantity($productItemRelate->quantity, 'total_quantity');
                        $productItemRelate->batch->increaseQuantity($productItemRelate->quantity, 'batch_status_quantity');
                        $productItemRelate->forceDelete();
                    }

                    return;
                }
            }


            $receiptItem->product->increaseQuantity($receiptItem->quantity, 'total_quantity');

            $receiptItem->batch->increaseQuantity($receiptItem->quantity, 'batch_status_quantity');

            $receiptItem->forceDelete();
        }
    }


    private function getRelationLabel(string $relationType): string
    {
        return match ($relationType) {
            'parent' => 'محصول والد',
            'child' => 'قطعه داخلی',
            'self' => 'محصول اصلی',
            default => 'محصول مرتبط'
        };
    }


    public function showLitItemReceipt(ShowListItemReceiptDTO $showListItemReceiptValidateDTO)
    {
        return $this->itemRepository->getListItem($showListItemReceiptValidateDTO);
    }

    public function showAllUsersForManageRecipient($search): LengthAwarePaginator
    {
        return $this->userGateway->paginateColleaguesWithUser($search);
    }

    public function listItemByType(ShowItemByTypeDTO $showItemByTypeDto)
    {
        $allItems = ReceiptItem::query()
            ->select('receipt_items.*')
            ->whereHas('receipt', function ($query) use ($showItemByTypeDto) {
                $query->where('recipient_type', $showItemByTypeDto->type)
                    ->where('recipient_generation_type', $showItemByTypeDto->type_generation)
                    ->where('recipient_id', $showItemByTypeDto->recipient_id)
                    ->where('status', Receipt::STATUS_SIGNED);
            })
            ->whereNull('returned_at')
            ->with(['product', 'batch', 'receipt'])
            ->get();

        $productBatches = $allItems->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'product_batch_id' => $item->product_batch_id,
            ];
        })->unique(function ($item) {
            return $item['product_id'] . '_' . $item['product_batch_id'];
        });

        $serialIndexes = $allItems
            ->whereNotNull('serial_item_index')
            ->groupBy(function ($item) {
                return $item->product_id . '_' . $item->product_batch_id;
            })
            ->map(function ($group) {
                return $group->pluck('serial_item_index')->unique()->values();
            });

        $productIds = $productBatches->pluck('product_id')->unique()->values();
        $batchIds = $productBatches->pluck('product_batch_id')->unique()->values();

        $attributeValues = ProductAttributeValue::query()
            ->whereIn('product_id', $productIds)
            ->whereIn('product_batch_id', $batchIds)
            ->where(function ($query) use ($serialIndexes, $productBatches) {
                $query->whereNull('serial_item_index');

                foreach ($serialIndexes as $key => $indexes) {
                    list($productId, $batchId) = explode('_', $key);
                    $query->orWhere(function ($q) use ($productId, $batchId, $indexes) {
                        $q->where('product_id', $productId)
                            ->where('product_batch_id', $batchId)
                            ->whereIn('serial_item_index', $indexes);
                    });
                }
            })
            ->with(['attribute', 'selectedOption'])
            ->get()
            ->groupBy(function ($item) {
                return $item->product_id . '_' .
                    $item->product_batch_id . '_' .
                    ($item->serial_item_index ?? 'general');
            });

        $filteredItems = $allItems->filter(function ($item) {
            return !($item->quantity == 0 && is_null($item->serial_item_index));
        })->map(function ($item) use ($attributeValues) {
            $specificKey = $item->product_id . '_' .
                $item->product_batch_id . '_' .
                $item->serial_item_index;

            $generalKey = $item->product_id . '_' .
                $item->product_batch_id . '_general';

            $specificAttrs = $attributeValues->get($specificKey, collect());
            $generalAttrs = $attributeValues->get($generalKey, collect());

            $item->attributeValues = $specificAttrs->merge($generalAttrs);

            return $item;
        })->values();

        return $filteredItems;
    }

    public function exitReceiptItems(mixed $recipient_items): void
    {
        try {
            DB::beginTransaction();

            foreach ($recipient_items as $recipient_item) {
                $receiptItemFind = ReceiptItem::query()->with('receipt')->find($recipient_item['recipient_item_id']);

                if ($receiptItemFind) {
                    $this->checkExitReceiptExists(
                        $receiptItemFind->product_id,
                        $receiptItemFind->product_batch_id,
                        $receiptItemFind->serial_item_index
                    );

                    if (!empty($receiptItemFind->serial_item_index)) {
                        $children_items = $this->compositionService->getAllChildren(
                            $receiptItemFind->product_id,
                            $receiptItemFind->serial_item_index
                        );

                        foreach ($children_items as $child) {
                            $attach_global_attributes = $this->findGlobalAttributeProduct(
                                $child['product_id'] ?? null,
                                $child['child_product_batch_id'] ?? null
                            );

                            foreach ($attach_global_attributes as $attr) {
                                $this->checkExitReceiptExists(
                                    $attr->product_id,
                                    $attr->product_batch_id,
                                    $attr->serial_item_index
                                );
                            }

                            $product_attribute_value = ProductAttributeValue::query()->where([
                                'product_id' => $child['product_id'],
                                'product_batch_id' => $child['child_product_batch_id'],
                                'serial_item_index' => $child['serial_index'],
                            ])->first();

                            if ($product_attribute_value) {
                                $this->checkExitReceiptExists(
                                    $child['product_id'],
                                    $product_attribute_value->product_batch_id,
                                    $child['serial_index']
                                );
                            }
                        }

                        $main_global_attributes = ProductAttributeValue::query()
                            ->where('product_id', $receiptItemFind->product_id)
                            ->where('product_batch_id', $receiptItemFind->product_batch_id)
                            ->whereNull('serial_item_index')
                            ->get();

                        foreach ($main_global_attributes as $attr) {
                            $this->checkExitReceiptExists(
                                $attr->product_id,
                                $attr->product_batch_id,
                                $attr->serial_item_index
                            );
                        }
                    }
                }
            }

            $items = [];

            foreach ($recipient_items as $recipient_item) {
                $receiptItemFind = ReceiptItem::query()->with('receipt')->find($recipient_item['recipient_item_id']);

                if ($receiptItemFind) {
                    $receipt = Receipt::query()->create([
                        'receipt_number' => (new Receipt())->generateReceiptNumber(),
                        'recipient_type' => $receiptItemFind->receipt->recipient_type,
                        'recipient_id' => $receiptItemFind->receipt->recipient_id,
                        'issuer_user_id' => auth()->user()->id,
                        'signer_user_id' => $receiptItemFind->receipt->signer_user_id,
                        'requester_id' => null,
                        'status' => Receipt::STATUS_PENDING,
                        'description' => $receiptItemFind['description'] ?? null,
                        'issued_at' => now(),
                        'signed_at' => null,
                        'recipient_generation_type' => Receipt::RECIPIENT_EXIT_TYPE,
                    ]);

                    if (!empty($receiptItemFind->serial_item_index)) {
                        $children_item = $this->compositionService->getAllChildren(
                            $receiptItemFind->product_id,
                            $receiptItemFind->serial_item_index
                        );

                        foreach ($children_item as $child) {
                            $attach_global_attributes = $this->findGlobalAttributeProduct(
                                $child['product_id'] ?? null,
                                $child['child_product_batch_id'] ?? null
                            );

                            foreach ($attach_global_attributes as $attach_global_attribute) {
                                $item_global = ReceiptItem::query()->create([
                                    'receipt_id' => $receipt->id,
                                    'product_batch_id' => $attach_global_attribute->product_batch_id,
                                    'product_id' => $attach_global_attribute->product_id,
                                    'serial_item_index' => $attach_global_attribute->serial_item_index,
                                    'quantity' => 0,
                                ]);
                                $items[] = $item_global;
                            }

                            $product_attribute_value = ProductAttributeValue::query()->where([
                                'product_id' => $child['product_id'],
                                'product_batch_id' => $child['child_product_batch_id'],
                                'serial_item_index' => $child['serial_index'],
                            ])->first();

                            $child_item = ReceiptItem::query()->create([
                                'receipt_id' => $receipt->id,
                                'product_id' => $child['product_id'],
                                'serial_item_index' => $child['serial_index'],
                                'product_batch_id' => $product_attribute_value->product_batch_id,
                                'quantity' => $receiptItemFind->quantity,
                            ]);
                            $items[] = $child_item;
                        }

                        $attach_global_attributes = ProductAttributeValue::query()
                            ->where('product_id', $receiptItemFind->product_id)
                            ->where('product_batch_id', $receiptItemFind->product_batch_id)
                            ->whereNull('serial_item_index')
                            ->get();

                        foreach ($attach_global_attributes as $attach_global_attribute) {
                            $child_global_item = ReceiptItem::query()->create([
                                'receipt_id' => $receipt->id,
                                'product_batch_id' => $attach_global_attribute->product_batch_id,
                                'product_id' => $attach_global_attribute->product_id,
                                'serial_item_index' => $attach_global_attribute->serial_item_index,
                                'quantity' => 0,
                            ]);
                            $items[] = $child_global_item;
                        }
                    }

                    $self = ReceiptItem::query()->create([
                        'receipt_id' => $receipt->id,
                        'product_id' => $receiptItemFind->product_id,
                        'product_batch_id' => $receiptItemFind->product_batch_id,
                        'serial_item_index' => $receiptItemFind->serial_item_index,
                        'quantity' => $recipient_item['quantity'],
                        'notes' => $receiptItemFind->notes,
                    ]);
                    $items[] = $self;
                }
            }

            foreach ($items as $item) {
                $receipt_item = ReceiptItem::query()
                    ->where([
                        'product_batch_id' => $item->product_batch_id,
                        'product_id' => $item->product_id,
                        'serial_item_index' => $item->serial_item_index,
                    ])
                    ->whereNull('returned_at')
                    ->whereHas('receipt', function ($query) {
                        $query->where('recipient_generation_type', Receipt::RECIPIENT_GENERATE_TYPE);
                    })
                    ->orderBy('id', 'desc')
                    ->first();

                if ($receipt_item) {
                    $receipt_item->update([
                        'exit_receipt_id' => $item->receipt_id,
                    ]);
                }
            }


            foreach ($items as $item) {
                $receipt_item = ReceiptItem::query()
                    ->findOrFail($item->id);

                $receiptItemsFindExit = ReceiptItem::query()
                    ->where(['exit_receipt_id' => $receipt_item->receipt_id])->get();

                foreach ($receiptItemsFindExit as $receiptItemFindExit) {

                    if ($receiptItemFindExit->quantity > 1) {

                        if (is_null($receiptItemFindExit->active_quantity)) {
                            $active_quantity = $receiptItemFindExit->quantity;
                        } else {
                            $active_quantity = $receiptItemFindExit->active_quantity;
                        }

                        $result_quantity = $active_quantity - $receipt_item->quantity;


                        if ($receipt_item->quantity > $result_quantity) {
                            $receiptItemFindExit->update([
                                'active_quantity' => $result_quantity,
                            ]);
                        } else {
                            $receiptItemFindExit->update([
                                'active_quantity' => $result_quantity,
                            ]);
                        }
                    }
                }

                $this->handleNonSystemColleague($receipt_item->receipt);
            }


            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }


    private function checkExitReceiptExists(
        int     $product_id,
        int     $product_batch_id,
        ?string $serial_item_index
    ): void {
        $exists = ReceiptItem::query()
            ->where('product_id', $product_id)
            ->where('product_batch_id', $product_batch_id)
            ->where('serial_item_index', $serial_item_index)
            ->whereHas('receipt', function ($query) {
                $query->where('recipient_generation_type', Receipt::RECIPIENT_EXIT_TYPE);
                $query->where('status', '!=', Receipt::STATUS_REJECT);
                $query->where('status', '!=', Receipt::STATUS_CANCELLED);
                $query->whereNull('signed_at');
            })
            ->exists();


        if ($exists) {
            throw new ReceiptItemExistException(
                'برای آیتم مورد نظر از قبل رسید صادر شده، شما نمی‌توانید دوباره برای یک آیتم رسید مجدد صادر کنید'
            );
        }
    }

    public function updateQuantity(ReceiptItem $receiptItem, UpdateQuantityDTO $dto) {}

    public function findGlobalAttributeProduct(int $product_id = null, int $product_batch_id = null): Collection
    {

        return ProductAttributeValue::query()
            ->with(['batch'])
            ->where('product_id', $product_id)
            ->where('product_batch_id', $product_batch_id)
            ->whereNull('serial_item_index')
            ->get();
    }

    public function getAll(array $filters): LengthAwarePaginator
    {
        return $this->receiptRepository
            ->filter($filters)
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    public function singReceiptForColleague(Receipt $receipt): void
    {
        if ($receipt->recipient_type === Receipt::RECIPIENT_TYPE_COLLEAGUE) {
            if ($this->userGateway->checkUserIsExists($receipt->recipient_id)) {
                $receipt->signed_at = now();
                $receipt->status = Receipt::STATUS_SIGNED;
                $receipt->save();
            }
        }
    }

    public function updateStatusReceipt(Receipt $receipt, string $status)
    {
        if ($receipt->isStatusPending($status) && $this->handleNonSystemColleague($receipt)) return;

        return $receipt->update(['status' => $status]);
    }

    public function handleNonSystemColleague(Receipt $receipt): bool
    {

        if (!$receipt->isTypeColleague()) return false;

        if ($receipt->isSystemColleague()) return false;

        $this->signRecipientService->sign(Receipt::STATUS_SIGNED, $receipt);

        return true;
    }

    public function receiptValuesForColleague(int $colleagueId): EloquentCollection
    {
        return $this->receiptRepository
            ->signedGeneratedForColleague($colleagueId)
            ->withVisibleRelatedPrimaryItems()
            ->get();
    }

    public function receiptValues(string $recipientType, int $recipientId)
    {
        return $this->receiptRepository
            ->whereRecipient($recipientType, $recipientId)
            ->whereSigned()
            ->whereGenerate()
            ->withRelatedPrimaryItems()
            ->get();
    }
}
