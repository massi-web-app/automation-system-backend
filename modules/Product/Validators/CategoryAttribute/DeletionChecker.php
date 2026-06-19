<?php

namespace Modules\Product\Validators\CategoryAttribute;

use Illuminate\Support\Facades\Pipeline;
use Modules\Product\DTOs\AttrValueCheckerDTO;
use Modules\Product\Validators\CategoryAttribute\Info\HasComposition;
use Modules\Product\Validators\CategoryAttribute\Info\HasReceiptItem;
use Modules\Product\Validators\CategoryAttribute\Info\HasAttributeValue;

class DeletionChecker
{
     public function validate(AttrValueCheckerDTO $data)
     {
          return Pipeline::send($data)
               ->through([
                    HasAttributeValue::class,
                    HasComposition::class,
                    HasReceiptItem::class,
               ])
               ->then(fn($data) => $data->result);
     }
}
