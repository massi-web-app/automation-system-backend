<?php

namespace Modules\Product\Actions\ProductBatch;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\Repositories\ProductAttributeRepository;
use Modules\Product\Repositories\ProductAttributeValueRepository;
use Modules\Product\Repositories\ProductBatchesRepository;
use Modules\Product\Validators\Attribute\GeneralValidator;

class UpdateGeneralAction
{
     public function __construct(
          private GeneralValidator $validator,
          private ProductAttributeRepository $attributeRepo,
          private ProductAttributeValueRepository $attributeValueRepo,
          private ProductBatchesRepository $batchRepo,
     ) {}

     public function execute(int $productId, int $batchId, array $attributes): void
     {

          DB::beginTransaction();
          $batch = $this->batchRepo->find($batchId);

          $dto = new AttributeValidationDTO(
               $attributes,
               $batch->getGeneralAttributes(),
               $productId,
               $batchId
          );;

          $this->validator->validate($dto);


          $this->updateAttributeValue($productId, $batchId, $attributes);

          $batch->update([
               'updated_by' => Auth::id()
          ]);

          DB::commit();
     }


     private function updateAttributeValue(int $productId, int $batchId, array $attributes): void
     {
          foreach ($attributes as $attrId => $value) {
               if ($value instanceof UploadedFile) {
                    $value = $value->store('', 'image_attributes');
               }
               $this->attributeValueRepo->updateOrCreate(
                    [
                         'product_attribute_id' => $attrId,
                         'product_id' => $productId,
                         'product_batch_id' => $batchId,
                         'serial_item_index' => null
                    ],
                    [
                         'value' => $value
                    ]
               );
          }
     }
}
