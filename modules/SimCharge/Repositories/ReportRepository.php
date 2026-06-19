<?php

namespace Modules\SimCharge\Repositories;

use Modules\SimCharge\Models\SimChargeReport;
use Modules\SimCharge\Repositories\AbstractRepository;

class ReportRepository extends AbstractRepository
{
     public function __construct(SimChargeReport $report)
     {
          parent::__construct($report);
     }

     public function whereSimCharge(int $simChargeId): static
     {
          $this->query->where('sim_charge_id', $simChargeId);
          return $this;
     }
}
