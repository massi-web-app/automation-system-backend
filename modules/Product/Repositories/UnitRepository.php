<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\Unit;

class UnitRepository extends AbstractRepository
{

    public function __construct(Unit $unit)
    {
        parent::__construct($unit);
    }

}
