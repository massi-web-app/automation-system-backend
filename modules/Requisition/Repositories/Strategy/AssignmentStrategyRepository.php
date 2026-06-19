<?php

namespace Modules\Requisition\Repositories\Strategy;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\AssignmentStrategy;
use Modules\Requisition\Repositories\AbstractRepository;

class AssignmentStrategyRepository extends AbstractRepository
{

    public function __construct(AssignmentStrategy $model)
    {
        parent::__construct($model);
    }
}
