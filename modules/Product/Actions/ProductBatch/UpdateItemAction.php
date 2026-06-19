<?php

namespace Modules\Product\Actions\ProductBatch;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\DTOs\ProductSerialItemDTO;
use Modules\Product\Models\ProductBatch;
use Modules\Product\Repositories\ProductAttributeValueRepository;
use Modules\Product\Repositories\ProductBatchesRepository;
use Modules\Product\Validators\Attribute\SerialValidator;

class UpdateItemAction
{

     private int $productId;
     private int $batchId;
     private int $serialItem;
     private array $inputAttrs;
     private ProductBatch $batch;

     public function __construct(
          protected ProductAttributeValueRepository $attrValueRepo,
          protected SerialValidator $validation,
          protected ProductBatchesRepository $batchRepo,
     ) {}

     public function execute(ProductSerialItemDTO $productSerialItem, array $inputAttrs): void
     {
          DB::beginTransaction();

          $this->setProperty($productSerialItem, $inputAttrs);

          $validateData = $this->makeValidationData();

          $this->validation->validateForUpdate($validateData);

          $this->updateAttributeValue();

          $this->updateBatch();

          DB::commit();
     }

     private function setProperty(ProductSerialItemDTO $productSerialItem, array $inputAttrs)
     {
          $this->productId = $productSerialItem->productId;
          $this->batchId = $productSerialItem->productBatchId;
          $this->serialItem = $productSerialItem->serialItemIndex;
          $this->inputAttrs = $inputAttrs;

          $this->batch = $this->batchRepo->find($productSerialItem->productBatchId);
     }

     private function makeValidationData(): AttributeValidationDTO
     {
          $productAttributes = $this->batch->getSerialAttributes();

          return new AttributeValidationDTO(
               $this->inputAttrs,
               $productAttributes,
               $this->productId,
               $this->batchId,
               $this->serialItem
          );
     }

     private function updateAttributeValue(): void
     {
          foreach ($this->inputAttrs as $attrId => $values) {
               $value = $values[0];
               if ($value instanceof UploadedFile) {
                    $value = $this->uploadImage($value);
               }

               $this->attrValueRepo->updateOrCreate(
                    [
                         'product_attribute_id' => $attrId,
                         'product_id' => $this->productId,
                         'product_batch_id' => $this->batchId,
                         'serial_item_index' => $this->serialItem
                    ],
                    [
                         'value' => $value
                    ]
               );
          }
     }

     private function updateBatch(): void
     {
          $this->batch->update([
               'updated_by' => Auth::id()
          ]);
     }

     private function uploadImage(UploadedFile $image)
     {
          return $image->store('', 'image_attributes');
     }
}
