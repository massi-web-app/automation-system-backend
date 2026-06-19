<?php

namespace Modules\Requisition\Policies;

use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Models\RequisitionFile;
use Modules\User\Models\User;


class RequisitionFilePolicy
{

     public function __construct() {}

     public function download(User $user, RequisitionFile $file): bool
     {
          if ($user->id == $file->uploaded_by) return true;

          $requisition = Requisition::find($file->requisition_id)->load('flows');

          if ($requisition->user_id == $user->id) return true;

          return $requisition->flows->containsDecider($user);
     }
}
