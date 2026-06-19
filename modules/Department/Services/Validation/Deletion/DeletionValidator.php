<?php

namespace Modules\Department\Services\Validation\Deletion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Pipeline;
use Modules\Department\Services\Validation\Deletion\Rules\UsedInReceipt;
use Modules\Department\Services\Validation\Deletion\Rules\UsedInSimCharge;
use Modules\Department\Services\Validation\Deletion\Rules\UsedInRequisition;
use Modules\Department\Services\Validation\Deletion\Rules\UsedInUserDepartmentRole;

class DeletionValidator
{
     public function validate(Model $department): void
     {
          Pipeline::send($department)
               ->through([
                    UsedInUserDepartmentRole::class,
                    UsedInRequisition::class,
                    UsedInSimCharge::class,
                    UsedInReceipt::class,
               ])
               ->thenReturn();
     }
}
