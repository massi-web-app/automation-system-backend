<?php

namespace Modules\Requisition\Repositories\ActionType;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\ActionType;
use Modules\Requisition\Repositories\AbstractRepository;

class ActionTypeRepository extends AbstractRepository
{

    public function __construct(ActionType $model)
    {
        parent::__construct($model);
    }
}
