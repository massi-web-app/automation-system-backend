<?php

namespace Modules\Product\Actions\CategoryAttribute;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\DTOs\AttrValueCheckerDTO;
use Modules\Product\Repositories\ProductAttributeValueRepository;
use Modules\Product\Validators\CategoryAttribute\DeletionChecker;
use Modules\Product\Validators\CategoryAttribute\DeletionCheckResult;

class  DetachInfoAction
{
     public function __construct(
          private DeletionChecker $validator,
          private ProductAttributeValueRepository $attrValueRepo,
     ) {}

     public function execute(ProductCategory $category, ProductAttribute $attribute)
     {

          $productId = data_get($category->product, 'id', 0);
          

          $attrValues = $this->attrValueRepo
               ->whereProduct($productId)
               ->whereAttribute($attribute->id)
               ->get();


          $data = new AttrValueCheckerDTO(
               $category,
               $attribute,
               $attrValues,
               new DeletionCheckResult()
          );

          return $this->validator->validate($data);
     }
}
