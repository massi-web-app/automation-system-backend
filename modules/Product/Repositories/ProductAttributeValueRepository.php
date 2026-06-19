<?php

namespace Modules\Product\Repositories;

use Illuminate\Support\Collection;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Models\ProductAttributeValue;

class ProductAttributeValueRepository extends AbstractRepository
{
    public function __construct(ProductAttributeValue $productAttributeValue)
    {
        parent::__construct($productAttributeValue);
    }

    public function getLastIndex(): int
    {
        return $this->model
            ->lockForUpdate()
            ->max('serial_item_index') ?? 0;
    }


    public function getNextSerialItemIndex(int $batchId)
    {
        return $this->where('product_batch_id', $batchId)
            ->whereNotNull('serial_item_index')
            ->max('serial_item_index');
    }

    public function getBatchSerialItems(int $batchId): Collection
    {
        $serialValues = $this->query->with(['attribute', 'selectedOption'])
            ->where('product_batch_id', $batchId)
            ->whereHas('attribute', function ($query) {
                $query->where('is_general', false);
            })
            ->orderBy('serial_item_index')
            ->orderBy('product_attribute_id')
            ->get();

        return $serialValues->groupBy('serial_item_index');
    }

    public function getBatchGeneralAttributes(int $batchId): Collection
    {
        return $this->query->with(['attribute', 'selectedOption'])
            ->where('product_batch_id', $batchId)
            ->whereHas('attribute', function ($query) {
                $query->where('is_general', true);
            })
            ->get();
    }

    public function orWhereProductAndIndexIn(array $items): static
    {
        $this->query->where(
            function ($query) use ($items) {
                foreach ($items as $indexId => $productId) {
                    $query->orWhere(
                        fn($query) =>
                        $query->where('product_id', $productId)
                            ->where('serial_item_index', $indexId)
                    );
                }
            }
        );

        return $this;
    }

    public function getQuery()
    {
        $this->newQuery();
        return $this->query;
    }

    public function whereArray(array $data)
    {
        $this->query->where($data);
        return $this;
    }

    public function softDelete()
    {
        $result = $this->query->delete();
        $this->newQuery();
        return $result;
    }

    public function forceDelete()
    {
        $result = $this->query->forceDelete();
        $this->newQuery();
        return $result;
    }

    public function whereProductItemIndex(ProductSerialItemDTO $data): static
    {
        $this->query
            ->where('product_id', $data->productId)
            ->where('product_batch_id', $data->productBatchId)
            ->where('serial_item_index', $data->serialItemIndex);

        return $this;
    }

    public function whereProductItemIndexes(int $productId, int $batchId, array $indexes): static
    {
        $this->query
            ->where('product_id', $productId)
            ->where('product_batch_id', $batchId)
            ->whereIn('serial_item_index', $indexes);

        return $this;
    }

    public function whereProduct(int $productId): static
    {
        $this->query->where('product_id', $productId);
        return $this;
    }

    public function whereAttribute(int $attributeId): static
    {
        $this->query->where('product_attribute_id', $attributeId);
        return $this;
    }

    public function updateGeneral(int $productId, int $batchId, array $attributes)
    {
        foreach ($attributes as $id => $value) {
            $this->model->where('product_id', $productId)
                ->where('product_batch_id', $batchId)
                ->where('product_attribute_id', $id)
                ->update(['value' => $value]);
        }
    }

    public function orWhereBatchSerial(int $batchId, int $serialItem): static
    {
        $this->query->orWhere(
            fn($subQuery) =>
            $subQuery
                ->where('product_batch_id', $batchId)
                ->where('serial_item_index', $serialItem)
        );

        return $this;
    }

    public function orWhereKey(int $id): static
    {
        $this->query->whereKey($id);
        return $this;
    }

    public function orWhereOnlySerialFor(int $batchId): static
    {
        $this->query->orWhere(
            fn($subQuery) =>
            $subQuery
                ->where('product_batch_id', $batchId)
                ->whereNotNull('serial_item_index')
        );

        return $this;
    }

    public function whereValue(string $value)
    {
        $this->query->where('value', $value);
        return $this;
    }
}
