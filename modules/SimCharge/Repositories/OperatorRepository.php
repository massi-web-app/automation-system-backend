<?php

namespace Modules\SimCharge\Repositories;

use Modules\SimCharge\Models\Operator;
use Modules\SimCharge\Repositories\AbstractRepository;

class OperatorRepository extends AbstractRepository
{
     public function __construct(Operator $operator)
     {
          parent::__construct($operator);
     }
}
