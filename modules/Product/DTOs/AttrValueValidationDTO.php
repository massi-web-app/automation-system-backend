<?php

namespace Modules\Product\DTOs;

use Modules\Core\DTOs\AbstractDTO;
use Illuminate\Database\Eloquent\Model;

class AttrValueValidationDTO extends AbstractDTO
{

     public function __construct(
          public readonly Model $attribute,
          public readonly array $values,
     ) {}
}
