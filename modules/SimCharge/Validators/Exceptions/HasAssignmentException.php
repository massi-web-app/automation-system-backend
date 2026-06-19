<?php

namespace Modules\SimCharge\Validators\Exceptions;

use Modules\Product\Contracts\Validation\ValidationException;

class HasAssignmentException extends ValidationException
{
     protected string $field = 'sim_charge_assignment';

     protected array $messages = [
          'سیم شارژ مورد نظر به کاربری اختصاص داده شده است',
     ];
}
