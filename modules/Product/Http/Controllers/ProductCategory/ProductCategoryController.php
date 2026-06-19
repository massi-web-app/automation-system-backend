<?php

declare(strict_types=1);

namespace Modules\Product\Http\Controllers\ProductCategory;

use Exception;
use Illuminate\Http\JsonResponse;
use Modules\Product\Models\Product;
use Modules\Product\Helper\ProductHelper;
use Modules\Product\Models\ProductCategory;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Actions\ProductCategory\DestroyAction;
use Modules\Product\Http\Requests\ProductCategoryRequests\ListRequest;
use Modules\Product\Http\Resources\ProductCategoryResource;
use Modules\Product\Http\Resources\ProductCategoryAttributeResource;
use Modules\Product\Services\ProductCategoryService\ProductCategoryService;
use Modules\Product\Http\Requests\ProductCategoryRequests\StoreProductCategoryRequest;
use Modules\Product\Http\Requests\ProductCategoryRequests\UpdateProductCategoryRequest;
use Modules\Product\Http\Requests\ProductCategoryRequests\UpdateImageProductCategoryRequest;

final class ProductCategoryController extends BaseController
{

    public function __construct(protected ProductCategoryService $productCategoryService) {}


    public function listProductAttributeTheProductCategory(ProductCategory $productCategory): JsonResponse
    {

        try {
            $productAttributes = $productCategory->attributes()->orderBy('position')->get();

            return $this->success(ProductCategoryAttributeResource::collection($productAttributes));
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage());
        }
    }


    public function list(ListRequest $request): JsonResponse
    {

        try {
            $result = $this->productCategoryService->list($request->validated());

            return $this->success(ProductCategoryResource::collection($result), 'list of product category');
        } catch (Exception $exception) {

            return $this->error($exception->getMessage());
        }
    }

    public function store(StoreProductCategoryRequest $request): JsonResponse
    {
        try {
            $dataValidated = $request->validated();

            $image = ProductHelper::uploadFile(
                $request,
                'image',
                '',
                null,
                'product_category_disk'
            );

            $dataValidated['image'] = $image;

            $this->productCategoryService->store($dataValidated);

            return $this->success([], 'Product Category created.', 201);
        } catch (Exception $exception) {

            return $this->error($exception->getMessage());
        }
    }

    public function update(ProductCategory $productCategory, UpdateProductCategoryRequest $request): JsonResponse
    {
        try {

            $dataValidated = $request->validated();

            $this->productCategoryService->update($productCategory, $dataValidated);

            return $this->success('', 'updated the product category');
        } catch (Exception $exception) {

            return $this->error($exception->getMessage());
        }
    }

    public function updateImage(ProductCategory $productCategory, UpdateImageProductCategoryRequest $request): JsonResponse
    {
        try {
            $dataValidated = $request->validated();


            $image = ProductHelper::uploadFile(
                $request,
                'image',
                '',
                null,
                'product_category_disk'
            );

            if (!empty($image)) {
                ProductHelper::removeImage('product_category_disk', $productCategory->image);
                $dataValidated['image'] = $image;
            }


            $this->productCategoryService->update($productCategory, $dataValidated);

            return $this->success('', 'updated the product category');
        } catch (Exception $exception) {

            return $this->error($exception->getMessage());
        }
    }

    public function destroy(ProductCategory $productCategory, DestroyAction $action)
    {
        $action->execute($productCategory);

        return $this->success(null, 'delete successful');
    }
}
