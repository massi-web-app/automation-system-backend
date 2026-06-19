<?php

namespace Modules\SimCharge\Policies;

use Modules\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\Permissions\SimChargePermissionEnum;
use Modules\SimCharge\Models\SimCharge;

class SimChargePolicy
{
     public function viewAny(User $user): bool
     {
          return $user->hasAnyPermission(
               [SimChargePermissionEnum::ViewAny, SimChargePermissionEnum::ViewOwn]
          );
     }

     public function view(User $user, Model $simCharge): bool
     {
          if ($user->hasPermission(SimChargePermissionEnum::ViewAny)) return true;

          if ($user->hasPermission(SimChargePermissionEnum::ViewOwn)) {
               return $simCharge->created_by === $user->id;
          }

          return false;
     }

     public function create(User $user): bool
     {
          return $user->hasPermission(SimChargePermissionEnum::Create);
     }

     public function update(User $user, Model $simCharge): bool
     {
          return $user->hasPermission(SimChargePermissionEnum::Update);
     }

     public function delete(User $user, SimCharge $simCharge): bool
     {
          return $user->hasPermission(SimChargePermissionEnum::Delete);
     }

     public function analytics(User $user): bool
     {
          return $user->hasPermission(SimChargePermissionEnum::ViewAny);
     }

     public function restore(User $user, $model) {}

     public function forceDelete(User $user, $model) {}
}
