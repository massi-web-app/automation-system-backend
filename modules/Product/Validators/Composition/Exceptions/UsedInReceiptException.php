<?php

namespace Modules\Product\Validators\Composition\Exceptions;

use Modules\Product\Contracts\Validation\ValidationException;

class UsedInReceiptException extends ValidationException
{
     protected string $field = 'composition';

     protected array $messages = [
          'به دلیل اختصاص کالا به یک رسید امکان خارج نمودن از الحاق وجود ندارد',
     ];
}
