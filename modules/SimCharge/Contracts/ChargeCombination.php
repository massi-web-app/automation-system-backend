<?php

namespace Modules\SimCharge\Contracts;

use Illuminate\Support\Collection;
use Modules\SimCharge\DTOs\CombinationResultDTO;

interface ChargeCombination
{
     public function findClosest(Collection $items, int $targetAmount): CombinationResultDTO;
}
