<?php

namespace Modules\Product\Services\ProductAttributeService;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Repositories\ProductAttributeRepository;
use Modules\Product\Services\ProductCategoryAttributeService\ProductCategoryAttributeService;

class ProductAttributeService
{
    public function __construct(
        protected ProductAttributeRepository $productAttributeRepository,
        protected ProductCategoryAttributeService $productCategoryAttributeService,
    ) {}

    public function store(array $data): Model
    {
        $productAttributeRepository = $this->productAttributeRepository->create($data);

        if (isset($data['is_selectable']) && $data['is_selectable']) {
            $productAttributeRepository->selectedOptions()->attach($data['select_options']);
        }

        $nextPositionId = $this->productCategoryAttributeService->nextPositionForCategory($data['product_category_id']);

        $productAttributeRepository->categories()->attach($data['product_category_id'], [
            'position' => $nextPositionId,
            'is_required' => $data['is_required'],
            'is_visible' => data_get($data, 'is_visible', true)
        ]);

        return $productAttributeRepository;
    }

    public function update(ProductAttribute $productAttribute, array $validatedData): ?ProductAttribute
    {
        $this->productAttributeRepository->update($productAttribute, $validatedData);

        if (isset($validatedData['select_options'])) {
            $productAttribute->selectedOptions()->sync($validatedData['select_options']);
        }

        $productCategoryId = $validatedData['product_category_id'];

        $existingCategoryIds = $productAttribute->categories->pluck('id')->toArray();

        if (!in_array($productCategoryId, $existingCategoryIds)) {


            $nextPositionId = $this->productCategoryAttributeService->nextPositionForCategory($productCategoryId);

            $productAttribute->categories()->detach();

            $productAttribute->categories()->attach($productCategoryId, [
                "position" => $nextPositionId,
                'is_required' => $validatedData['is_required'],
                'is_visible' => data_get($validatedData, 'is_visible', true)
            ]);
        } else {
            $productAttribute->categories()->updateExistingPivot(
                $productCategoryId,
                Arr::only($validatedData, ['is_required', 'is_visible'])
            );
        }
        return $productAttribute->fresh();
    }

    public function delete(ProductAttribute $productAttribute): void
    {
        if ($productAttribute->values()->exists()) {
            throw ValidationException::withMessages([
                "attribute" => "برای ویژگی مورد نظر مقدار وارد شده و امکان حذف وجود ندارد"
            ]);
        }

        DB::beginTransaction();

        $categoryIds = $productAttribute->categories->pluck('id');

        $productAttribute->categories()->detach();

        $categoryIds->each(
            fn($categoryId) => $this->productCategoryAttributeService->storingOrder($categoryId)
        );

        $this->productAttributeRepository->delete($productAttribute);

        DB::commit();
    }

    public function sortingProductCategoryAttribute(int $productCategoryId): void
    {
        $this->productCategoryAttributeService->storingOrder($productCategoryId);
    }

    public function attachProductAttributeAndCategory(array $product_category_ids, array $product_attribute_ids): void
    {
        $this->productCategoryAttributeService->assignAttributesToCategories($product_category_ids, $product_attribute_ids);
    }

    /**
     * @throws \Exception
     */
    public function changePositionProductCategoryAttribute(int $product_category_id, int $product_attribute_id, int $new_position): void
    {
        $this->productCategoryAttributeService->changePosition($product_category_id, $product_attribute_id, $new_position);
    }

    public function list(): Collection
    {
        return $this->productAttributeRepository->get();
    }

    public function getWithOptions(array $ids): EloquentCollection
    {
        return $this->productAttributeRepository
            ->whereIn('id', $ids)
            ->with('selectedOptions')
            ->get();
    }

    public function getWithOptionsByCategory(int $categoryId): EloquentCollection
    {
        return $this->productAttributeRepository
            ->withHasCategoryAttribute($categoryId)
            ->with(['selectedOptions'])
            ->whereSerial()
            ->get();
    }
}
