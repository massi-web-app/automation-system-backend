<?php

namespace Modules\User\Actions;

use Modules\User\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\Core\Events\UserDeletedEvent;
use Modules\User\Validators\User\DeletionValidator;

class DestroyUserAction
{
     public function __construct(
          private DeletionValidator $validator,
     ) {}

     public function execute(User $user): void
     {

          $user->load('roles', 'colleague');

          $this->validator->validate($user);

          DB::transaction(function () use ($user) {

               $user->delete();

               UserDeletedEvent::dispatch($user->id, $user->colleague_id);
          });
     }
}
