<?php

namespace Modules\Requisition\Repositories\RequisitionFile;

use Modules\Requisition\Models\RequisitionFile;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionFileRepository extends AbstractRepository
{
    public function __construct(RequisitionFile $model)
    {
        parent::__construct($model);
    }
}
