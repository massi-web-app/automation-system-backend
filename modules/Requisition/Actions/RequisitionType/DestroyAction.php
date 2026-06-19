<?php

namespace Modules\Requisition\Actions\RequisitionType;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\Models\RequisitionType;
use Modules\Requisition\Repositories\RequisitionType\RequisitionTypeRepository;

class DestroyAction
{
     public function __construct(
          private RequisitionTypeRepository $repository,
     ) {}

     public function execute(RequisitionType $requisitionType): void
     {

          if ($requisitionType->hasTemplate()) {
               throw ValidationException::withMessages([
                    "requisition_type" => "به دلیل داشتن الگو امکان حذف وجود ندارد"
               ]);
          }

          DB::beginTransaction();

          $this->repository->forceDelete($requisitionType);

          DB::commit();
     }
}
