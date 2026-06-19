<?php

namespace Modules\Product\Services\ProductService;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Repositories\ProductRepository;
use Modules\Product\Repositories\ProductUnitsRepository;
use Modules\Product\Repositories\ProductBatchesRepository;
use Modules\Product\Repositories\ProductAttributeValueRepository;
use Modules\Product\TransformerData\StepsData\ProductUnitsStepData;
use Modules\Product\TransformerData\StepsData\ProductBatchesStepData;
use Modules\Product\TransformerData\StepsData\ProductAttributeStepData;
use Modules\Product\TransformerData\StepsData\ProductRegistrationStepData;

class ProductRegistrationService
{

    public function __construct(
        protected ProductRepository               $productRepository,
        protected ProductUnitsRepository          $productUnitsRepository,
        protected ProductBatchesRepository        $productBatchesRepository,
        protected ProductAttributeValueRepository $attributeValueRepository
    )
    {
    }


    public function createFromData(array $allStepData): array
    {
        DB::beginTransaction();
        try {
            $productData = ProductRegistrationStepData::formArray($allStepData['product_registration']);
            $unitsData = ProductUnitsStepData::formArray($allStepData['product_units']);
            $batchesData = ProductBatchesStepData::fromArray($allStepData['product_batches']);
            $attributeData = ProductAttributeStepData::fromArray(data_get($allStepData, 'product_attributes', []));

            $batchQuantity = $batchesData->quantity;

            $product = $this->getProduct($productData);

            $product->total_quantity = $product->total_quantity + $batchQuantity;
            $product->save();


            $productBatch = $this->createProductBatch([
                'product_id' => $product->id,
                'entry_date' => $batchesData->entry_date,
                'batch_quantity' => $batchQuantity,
                'batch_status_quantity' => $batchQuantity,
                'user_id' => Auth::id()
            ]);

            $this->createProductUnits(
                $product->id,
                $productBatch->id,
                $unitsData->product_units_list,
                $productData->base_unit_id
            );

            $index = $this->attributeValueRepository->getLastIndex();

            $this->createProductAttributeValue(
                $product->id,
                $productBatch->id,
                $attributeData->getAttributes($index)
            );

            DB::commit();

            return [
                'product' => $product,
                'product_batch' => $productBatch,
                'success' => true,
                'message' => 'محصول، واحدها، موجودی و ویژگی‌ها با موفقیت ایجاد شدند.'
            ];
        } catch (\Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }


    private function getProduct(ProductRegistrationStepData $productData): Model
    {
        if ($productData->hasProductId()) {
            return $this->productRepository->find($productData->product_id);
        }

        $product = $this->createProduct([
            'product_category_id' => $productData->product_category_id,
            'title' => $productData->title,
            'min_stock_alert' => $productData->min_stock_alert,
        ]);

        return $product;
    }

    private function createProduct(array $data): Model
    {
        return $this->productRepository->create($data);
    }

    private function createProductUnits(int $productId, int $batchId, array $units, ?int $baseUnitId): void
    {
        $productUnits = [];

        foreach ($units as $unit) {
            if ($unit['is_base_unit'] && $baseUnitId) continue;
            $productUnits[] = [
                'product_id' => $productId,
                'product_batch_id' => $batchId,
                'unit_id' => $unit['unit_id'],
                'is_base_unit' => $unit['is_base_unit'],
                'conversion_to_base' => $unit['conversion_to_base'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->productUnitsRepository->insert($productUnits);
    }

    private function createProductBatch(array $data): Model
    {
        return $this->productBatchesRepository->create($data);
    }

    private function createProductAttributeValue(int $productId, int $batchId, array $items): void
    {
        $attributeValues = Arr::map(
            $items,
            fn($item) => array_merge($item, [
                'product_id' => $productId,
                'product_batch_id' => $batchId,
                'created_at' => now(),
                'updated_at' => now()
            ])
        );

        $this->attributeValueRepository->insert($attributeValues);
    }
}
