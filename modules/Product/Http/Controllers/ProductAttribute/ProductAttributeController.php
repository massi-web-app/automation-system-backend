<?php

declare(strict_types=1);

namespace Modules\Product\Http\Controllers\ProductAttribute;

use Throwable;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Http\Resources\ProductAttributeResource;
use Modules\Product\Http\Exceptions\MaxChangePositionException;
use Modules\Product\Http\Resources\ProductAttributeOptionResource;
use Modules\Product\Services\ProductAttributeService\ProductAttributeService;
use Modules\Product\Http\Requests\ProductAttributeRequests\StoreProductAttributeRequest;
use Modules\Product\Http\Requests\ProductAttributeRequests\UpdateProductAttributeRequest;
use Modules\Product\Http\Requests\ProductAttributeRequests\AttachProductAttributeCategoryRequest;
use Modules\Product\Http\Requests\ProductAttributeRequests\SortingProductAttributeCategoryRequest;

final class ProductAttributeController extends BaseController
{
    public function __construct(protected ProductAttributeService $productAttributeService) {}


    public function list(): JsonResponse
    {
        try {
            $product_attribute_list = $this->productAttributeService->list();


            return $this->success(
                ProductAttributeResource::collection($product_attribute_list),
                'list of product attribute'
            );
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }


    public function attachAttribute(AttachProductAttributeCategoryRequest $request): JsonResponse
    {
        try {

            $product_category_ids = $request->validated()['product_category_ids'];

            $product_attribute_ids = $request->validated()['product_attribute_ids'];


            $this->productAttributeService->attachProductAttributeAndCategory(
                $product_category_ids,
                $product_attribute_ids,
            );

            return $this->success('', 'added attribute to the category');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }


    public function store(StoreProductAttributeRequest $request): JsonResponse
    {

        try {
            DB::beginTransaction();
            $validatedData = $request->validated();

            //store and attach product attribute and product category
            $this->productAttributeService->store($validatedData);

            DB::commit();

            return $this->success('', 'create successfully product attribute', 201);
        } catch (Throwable $exception) {
            DB::rollBack();
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function update(ProductAttribute $productAttribute, UpdateProductAttributeRequest $request): JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $this->productAttributeService->update($productAttribute, $validatedData);

            return $this->success('', 'updated successfully product attribute', 201);
        } catch (Throwable $exception) {

            return $this->error($exception->getMessage(), 500);
        }
    }


    public function delete(ProductAttribute $productAttribute): JsonResponse
    {
        $this->productAttributeService->delete($productAttribute);
        return $this->success(null, 'delete successfully product attribute', 200);
    }


    public function changePositionProductCategoryAttribute(SortingProductAttributeCategoryRequest $productAttributeCategoryRequest): JsonResponse
    {
        try {

            $dataValidated = $productAttributeCategoryRequest->validated();

            $this->productAttributeService
                ->changePositionProductCategoryAttribute(
                    $dataValidated['product_category_id'],
                    $dataValidated['product_attribute_id'],
                    $dataValidated['new_position']
                );

            return $this->success('', 'changed position product category successfully');
        } catch (Throwable $exception) {
            if ($exception instanceof MaxChangePositionException) {
                return $this->error($exception->getMessage(), 422);
            }
            return $this->error($exception->getMessage(), 500);
        }
    }

    public function options(ProductAttribute $productAttribute): JsonResponse
    {
        return $this->success(
            ProductAttributeOptionResource::collection($productAttribute->selectedOptions)
        );
    }
}
