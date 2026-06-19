<?php

namespace Modules\Product\Actions\CategoryAttribute;

use Illuminate\Support\Facades\DB;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Repositories\ProductAttributeValueRepository;
use Modules\Product\Validators\CategoryAttribute\DetachValidator;

class DetachAction
{
     public function __construct(
          private ProductAttributeValueRepository $attrValueRepo,
          private DetachValidator $validator,
     ) {}

     public function execute(ProductCategory $category, ProductAttribute $attribute): void
     {

          $productId = data_get($category->product, 'id', 0);

          $attributeValues = $this->attrValueRepo
               ->whereProduct($productId)
               ->whereAttribute($attribute->id)
               ->get();


          $this->validator->validate($attributeValues);

          DB::beginTransaction();

          $category->attributes()->detach($attribute->id);

          $this->attrValueRepo->whereProduct($productId)
               ->whereAttribute($attribute->id)
               ->softDelete();


          DB::commit();
     }
}
