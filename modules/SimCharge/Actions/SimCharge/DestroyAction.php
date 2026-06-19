<?php

namespace Modules\SimCharge\Actions\SimCharge;

use Illuminate\Support\Facades\DB;
use Modules\SimCharge\Models\SimCharge;
use Modules\SimCharge\Repositories\ReportRepository;
use Modules\SimCharge\Repositories\SimChargeRepository;
use Modules\SimCharge\Validators\SimChargeDeletionValidator;

class DestroyAction
{
     public function __construct(
          private SimChargeRepository $repository,
          private ReportRepository $reportRepo,
          private SimChargeDeletionValidator $validator,
     ) {}

     public function execute(SimCharge $simCharge): void
     {
          $this->validator->validate($simCharge);

          DB::beginTransaction();

          $this->reportRepo->whereSimCharge($simCharge->id)->delete();

          $this->repository->delete($simCharge);

          DB::commit();
     }
}
