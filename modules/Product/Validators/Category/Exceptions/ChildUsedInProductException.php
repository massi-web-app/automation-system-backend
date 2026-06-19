<?php

namespace Modules\Product\Validators\Category\Exceptions;

use Modules\Product\Contracts\Validation\ValidationException;

class ChildUsedInProductException extends ValidationException
{
     protected string $field = 'child_product_category';

     protected array $messages = [
          'دسته بندی مورد نظر دارای فرزند بوده و به فرزندان آن نیز کالا اختصاص داده شده است',
     ];
}
