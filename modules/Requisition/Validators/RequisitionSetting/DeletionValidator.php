<?php

namespace Modules\Requisition\Validators\RequisitionSetting;

use Illuminate\Support\Facades\Pipeline;
use Modules\Requisition\Models\RequisitionSetting;
use Modules\Requisition\Validators\RequisitionSetting\Rules\HasAccessRelation;
use Modules\Requisition\Validators\RequisitionSetting\Rules\IsSystemSetting;

class DeletionValidator
{
     public function validate(RequisitionSetting $setting): void
     {
          Pipeline::send($setting)
               ->through([
                    IsSystemSetting::class,
                    HasAccessRelation::class,
               ])
               ->thenReturn();
     }
}
