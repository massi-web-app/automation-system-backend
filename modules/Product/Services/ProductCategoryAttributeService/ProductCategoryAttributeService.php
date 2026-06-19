<?php

namespace Modules\Product\Services\ProductCategoryAttributeService;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\Product\Http\Exceptions\MaxChangePositionException;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Models\ProductCategoryAttribute;
use Modules\Product\Repositories\ProductCategoryAttributeRepository;

class ProductCategoryAttributeService
{

    public function __construct(protected ProductCategoryAttributeRepository $productCategoryAttributeRepository) {}


    public function nextPositionForCategory(int $productCategoryId)
    {
        $resultProductCategoryGetLast = $this->productCategoryAttributeRepository
            ->where('product_category_id', $productCategoryId)->orderBy('position', 'desc')->first();

        return ($resultProductCategoryGetLast->position ?? 0) + 1;
    }

    public function deleteProductCategoryAttribute(ProductAttribute $productAttribute, int $productCategoryId): void
    {

        $productCategoryAttribute =
            $this->productCategoryAttributeRepository->where('product_category_id', $productCategoryId)
            ->where('product_attribute_id', $productAttribute->id)->firstOrFail();


        $productCategoryAttribute->delete();

        $this->storingOrder($productCategoryId);
    }


    public function storingOrder(int $productCategoryId): void
    {
        $listOfProductAttributes = $this->productCategoryAttributeRepository
            ->where('product_category_id', $productCategoryId)
            ->orderBy('position')
            ->get(['product_category_id', 'product_attribute_id']);

        $caseStatements = '';

        $conditions = [];

        foreach ($listOfProductAttributes as $index => $item) {
            $position = $index + 1;

            $caseStatements .= "WHEN product_category_id = {$item->product_category_id} AND product_attribute_id = {$item->product_attribute_id} THEN {$position} ";

            $conditions[] = "(product_category_id = {$item->product_category_id} AND product_attribute_id = {$item->product_attribute_id})";
        }

        if (!empty($caseStatements)) {

            $whereClause = implode(' OR ', $conditions);

            \DB::statement("
            UPDATE product_category_attribute
            SET `position` = CASE {$caseStatements} END
            WHERE {$whereClause}
        ");
        }
    }


    public function assignAttributesToCategories(array $categoryIds, array $attributes): int
    {
        $attributeIds = Arr::pluck($attributes, 'id');

        $maxPosition = $this->productCategoryAttributeRepository->whereIn('product_category_id', $categoryIds)
            ->selectRaw('product_category_id, COALESCE(MAX(`position`), 0) as max_position')
            ->groupBy('product_category_id')
            ->pluck('max_position', 'product_category_id');


        $existingRelations = $this->productCategoryAttributeRepository
            ->whereIn('product_category_id', $categoryIds)
            ->whereIn('product_attribute_id', $attributeIds)
            ->get(['product_category_id', 'product_attribute_id'])
            ->map(function ($item) {
                return $item->product_category_id . '-' . $item->product_attribute_id;
            })->toArray();

        $insertData = [];

        foreach ($categoryIds as $categoryId) {
            $currentPosition = $maxPosition->get($categoryId, 0);
            foreach ($attributes as $attribute) {
                $attributeId = $attribute['id'];
                $relationKey = $categoryId . '-' . $attributeId;
                if (!in_array($relationKey, $existingRelations)) {
                    $currentPosition++;
                    $insertData[] = [
                        'product_category_id' => $categoryId,
                        'product_attribute_id' => $attributeId,
                        'position' => $currentPosition,
                        'is_required' => $attribute['is_required']
                    ];
                } else {
                    $updateData[] = [
                        'product_category_id' => $categoryId,
                        'product_attribute_id' => $attributeId,
                        'is_required' => $attribute['is_required']
                    ];
                }
            }
        }

        $insertedCount = 0;
        if (!empty($insertData)) {
            $insertedCount = count($insertData);
            $this->productCategoryAttributeRepository->insert($insertData);
        }


        if (!empty($updateData)) {
            foreach ($updateData as $item) {
                $this->productCategoryAttributeRepository
                    ->where('product_category_id', $item['product_category_id'])
                    ->where('product_attribute_id', $item['product_attribute_id'])
                    ->updateWithQuery([
                        'is_required' => $item['is_required']
                    ]);
            }
        }

        return $insertedCount;
    }

    public function changePosition(int $categoryId, int $attributeId, int $newPosition): ProductCategoryAttribute
    {
        return DB::transaction(function () use ($categoryId, $attributeId, $newPosition) {
            $currentItem = $this->getCurrentItem($categoryId, $attributeId);
            $oldPosition = $currentItem->position;

            if ($this->positionNotChanged($oldPosition, $newPosition)) {
                return $currentItem;
            }

            $this->validatePosition($categoryId, $newPosition);
            $this->shiftOtherItems($categoryId, $oldPosition, $newPosition);

            return $this->updateItemPosition($currentItem, $newPosition);
        });
    }

    public function isCategoryRelatedToAttribute(int $categoryId, int $attributeId): bool
    {
        return $this->productCategoryAttributeRepository
            ->whereCategory($categoryId)
            ->whereAttribute($attributeId)
            ->exists();
    }

    private function getCurrentItem(int $categoryId, int $attributeId): ?Model
    {
        return $this->productCategoryAttributeRepository
            ->where('product_category_id', $categoryId)
            ->where('product_attribute_id', $attributeId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function positionNotChanged(int $oldPosition, int $newPosition): bool
    {
        return $oldPosition == $newPosition;
    }

    private function validatePosition(int $categoryId, int $newPosition): void
    {
        $maxOrder = $this->productCategoryAttributeRepository
            ->where('product_category_id', $categoryId)
            ->max('position');

        if ($newPosition < 1 || $newPosition > $maxOrder) {
            throw new MaxChangePositionException('ترتیبی که مشخص کردید نا معتبر میباشد.');
        }
    }

    private function shiftOtherItems(int $categoryId, int $oldPosition, int $newPosition): void
    {
        if ($newPosition > $oldPosition) {
            $this->shiftItemsUp($categoryId, $oldPosition, $newPosition);
        } else {
            $this->shiftItemsDown($categoryId, $newPosition, $oldPosition);
        }
    }

    private function shiftItemsUp(int $categoryId, int $oldPosition, int $newPosition): void
    {
        $this->productCategoryAttributeRepository
            ->where('product_category_id', $categoryId)
            ->whereBetween('position', [$oldPosition + 1, $newPosition])
            ->decrement('position');
    }

    private function shiftItemsDown(int $categoryId, int $newPosition, int $oldPosition): void
    {
        $this->productCategoryAttributeRepository
            ->where('product_category_id', $categoryId)
            ->whereBetween('position', [$newPosition, $oldPosition - 1])
            ->increment('position');
    }

    private function updateItemPosition($item, int $newPosition): ProductCategoryAttribute
    {
        $item->update(['position' => $newPosition]);
        return $item;
    }
}
