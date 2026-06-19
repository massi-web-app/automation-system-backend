<?php

namespace Modules\SimCharge\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Modules\SimCharge\Repositories\AbstractRepository;

interface FilterInterface
{
     public function apply(AbstractRepository $repository): void;
}
