<?php

namespace Modules\User\Actions;

use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;

class RestoreUserAction
{
     public function execute(User $user, array $data): void
     {

          DB::beginTransaction();

          $user->restore();
          $user->colleague()->restore();

          $user->departmentRoles()->create($data);

          DB::commit();
     }
}
