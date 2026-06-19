<?php

namespace Modules\Department\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Modules\Department\Services\DepartmentService;
use Modules\Department\Services\Validation\Deletion\DeletionValidator;

class DestroyDepartmentAction
{
     public function __construct(
          private DepartmentService $departmentService,
          private DeletionValidator $validator,
     ) {}

     public function execute(Model $department): void
     {
          $this->validator->validate($department);

          DB::beginTransaction();

          $department->rolesAllowed()->detach();

          $this->departmentService->forceDelete($department);

          DB::commit();
     }
}
