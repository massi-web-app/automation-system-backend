<?php

namespace Modules\Requisition\Factories\Requisition;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\DTOs\RequesterDTO;

class RequesterFactory
{
     public static function makeFromRequisition(Model $requisition): RequesterDTO
     {
          $user = $requisition->user;

          return new RequesterDTO(
               $user->id,
               $requisition->department_id,
               $user->getRoleIdForDepartment($requisition->department_id),
               $user->role_ids
          );
     }
}
