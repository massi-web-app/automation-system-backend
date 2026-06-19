<?php

namespace Modules\Product\Actions\ProductBatch;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\Validators\Attribute\SerialValidator;
use Modules\Product\Services\ProductAttributeService\ProductAttributeService;
use Modules\Product\Services\ProductAttributeValueService\ProductAttributeValueService;

class AddItemAction
{
     public function __construct(
          protected ProductAttributeService $attrService,
          protected SerialValidator $validation,
          protected ProductAttributeValueService $valueService,
     ) {}

     public function execute(array $data, Model $batch): void
     {

          DB::beginTransaction();

          $product = $batch->product;

          $attributes = $this->attrService->getWithOptionsByCategory($product->product_category_id);

          $this->validation->validateForCreate(new AttributeValidationDTO(
               $data,
               $attributes,
               $product->id,
               $batch->id
          ));

          $this->valueService->insertSerialItem($data, $product->id, $batch->id);

          $batch->update([
               'batch_quantity' => $batch->batch_quantity + 1,
               'updated_by' => Auth::id(),
          ]);

          $product->increment('total_quantity');

          DB::commit();
     }
}
