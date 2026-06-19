<?php

namespace Modules\User\Validators\User;

use Modules\User\Models\User;
use Illuminate\Support\Facades\Pipeline;
use Modules\User\Validators\User\Rules\UsedInStep;
use Modules\User\Validators\User\Rules\IsSystemUser;
use Modules\User\Validators\User\Rules\HasSubordinate;
use Modules\User\Validators\User\Rules\HasOpenRequisition;
use Modules\User\Validators\User\Rules\HasProductInPossession;

class DeletionValidator
{
     public function validate(User $user): void
     {
          Pipeline::send($user)
               ->through([
                    IsSystemUser::class,
                    UsedInStep::class,
                    HasSubordinate::class,
                    HasProductInPossession::class,
                    HasOpenRequisition::class,
               ])
               ->thenReturn();
     }
}
