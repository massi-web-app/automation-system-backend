<?php

namespace Modules\Product\Validators\Category\Exceptions;

use Modules\Product\Contracts\Validation\ValidationException;

class UsedInProductException extends ValidationException
{
     protected string $field = 'product_category';

     protected array $messages = [
          'به دلیل اختصاص محصول به دسته بندی مورد نظر، امکان حذف وجود ندارد.',
     ];
}
