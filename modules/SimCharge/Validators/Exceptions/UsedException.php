<?php

namespace Modules\SimCharge\Validators\Exceptions;

use Modules\Product\Contracts\Validation\ValidationException;

class UsedException extends ValidationException
{
     protected string $field = 'sim_charge';

     protected array $messages = [
          'وضعیت سیم شارژ استفاده شده است',
     ];
}
