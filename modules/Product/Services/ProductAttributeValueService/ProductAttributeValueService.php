<?php

namespace Modules\Product\Services\ProductAttributeValueService;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\ProductAttributeValueLog;
use Modules\Product\Repositories\ProductAttributeValueLogRepository;
use Modules\Product\Repositories\ProductAttributeValueRepository;

class ProductAttributeValueService
{
    public function __construct(
        protected ProductAttributeValueRepository $repository,
        protected ProductAttributeValueLogRepository $valueLogRepository,
    ) {}


    public function insertSerialItem(array $items, int $productId, int $batchId)
    {
        $index = $this->repository->getLastIndex();

        $records = [];
        foreach ($items as $attributeId => $values) {
            $counter = $index;
            foreach ($values as $value) {
                $records[] = [
                    'product_id' => $productId,
                    'product_batch_id' => $batchId,
                    'product_attribute_id' => $attributeId,
                    'serial_item_index' => ++$counter,
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        $this->repository->insert($records);
    }

    public function getByAttributeAndValue(array $items): Collection
    {
        $query = $this->repository->getQuery();

        foreach ($items as $item) {
            $query->orWhere(
                fn($q) => $q->attributeAndValue($item['attribute_id'], $item['value'])
            );
        }

        return $query->get();
    }


    /**
     * @param EloquentCollection<ProductAttributeValue> $attributeValues
     */
    public function getRelatedAttributeValuesFor($attributeValues): array
    {
        $repository = $this->repository;

        foreach ($attributeValues as $attrValue) {

            if ($attrValue->isSerial()) {
                $repository->orWhereBatchSerial($attrValue->product_batch_id, $attrValue->serial_item_index);
                continue;
            }

            $repository->orWhereKey($attrValue->id);

            $repository->orWhereOnlySerialFor($attrValue->product_batch_id);
        }

        return $repository->pluck('id')->toArray();
    }

    public function deleteItems(int $productId, int $batchId, array $items): void
    {
        $this->repository->whereProductItemIndexes($productId, $batchId, $items)
            ->softDelete();
    }

    public function forceDeleteItems(int $productId, int $batchId, array $items): void
    {
        $this->repository->whereProductItemIndexes($productId, $batchId, $items)
            ->forceDelete();
    }

    public function deleteItem(int $productId, int $batchId, int $serialItem): void
    {
        $this->repository
            ->whereProductItemIndex(
                new ProductSerialItemDTO($serialItem, $productId, $batchId)
            )
            ->softDelete();
    }

    public function forceDeleteItem(int $productId, int $batchId, int $serialItem): void
    {
        $this->repository
            ->whereProductItemIndex(
                new ProductSerialItemDTO($serialItem, $productId, $batchId)
            )
            ->forceDelete();
    }

    public function existsValueForAttribute(string $value, int $attributeId): bool
    {
        return $this->repository->whereValue($value)->whereAttribute($attributeId)->exists();
    }

    public function updateOrCreateItems(ProductSerialItemDTO $productSerialItemDTO, array $items)
    {
        foreach ($items as $item) {
            $this->repository->updateOrCreate(
                [
                    'product_id' => $productSerialItemDTO->productId,
                    'product_batch_id' => $productSerialItemDTO->productBatchId,
                    'serial_item_index' => $productSerialItemDTO->serialItemIndex,
                    'product_attribute_id' => $item['attribute_id'],
                    'deleted_at' => null
                ],
                ['value' => $item['value']]
            );
        }
    }

    public function restoreUpdateValueFromReceipt(int $receiptId)
    {
        $attributeValueLogs = $this->valueLogRepository
            ->whereReceipt($receiptId)
            ->withAttributeValue()
            ->get();

        $attributeValueLogs->each(function (ProductAttributeValueLog $attributeValueLog) {
            $attributeValue = $attributeValueLog->attributeValue;
            $attributeValue->value = $attributeValueLog->old_value;
            $attributeValue->saveQuietly();
            $attributeValueLog->delete();
        });
    }
}
