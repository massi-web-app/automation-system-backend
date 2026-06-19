<?php

namespace Modules\Product\Policies;

use Modules\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Enums\Permissions\ReceiptPermissionEnum;

class ReceiptPolicy
{

     public function viewDetail(User $user, Model $receipt): bool
     {
          if ($user->hasPermission(ReceiptPermissionEnum::ViewAny)) return true;

          if ($receipt->isTypeColleague()) {
               return $user->colleague_id === $receipt->recipient_id;
          }

          return $user->colleague_id === $receipt->signer_user_id;
     }

     public function signature(User $user, Model $colleague): bool
     {
          if ($user->hasPermission(ReceiptPermissionEnum::Create)) return true;

          return $user->id === $colleague->user_id;
     }
}
