<?php

namespace Modules\User\Validators\Colleague;

use Illuminate\Support\Facades\Pipeline;
use Modules\User\Models\Colleague;
use Modules\User\Validators\Colleague\Rules\HasOpenReceipt;
use Modules\User\Validators\Colleague\Rules\MustBeColleague;

class DeletionValidator
{
     public function validate(Colleague $colleague): void
     {
          Pipeline::send($colleague)
               ->through([
                    MustBeColleague::class,
                    HasOpenReceipt::class
               ])
               ->thenReturn();
     }
}
