<?php

namespace Modules\Product\DTOs;

use Modules\Core\DTOs\AbstractDTO;
use Modules\Product\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Validators\CategoryAttribute\DeletionCheckResult;

class AttrValueCheckerDTO extends AbstractDTO
{

     public function __construct(
          public readonly ProductCategory $category,
          public readonly ProductAttribute $attribute,
          public readonly Collection $attrValues,
          public readonly DeletionCheckResult $result,
     ) {}
}
