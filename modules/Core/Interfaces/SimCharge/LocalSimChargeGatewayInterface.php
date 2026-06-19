<?php

namespace Modules\Core\Interfaces\SimCharge;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Core\DTOs\SimChargeRequestAnalyticsDTO;

interface LocalSimChargeGatewayInterface
{
    public function existsSimChargeRequisitionForDepartment(int $departmentId): bool;
    public function getRequestAnalyticsFor(int $userId): SimChargeRequestAnalyticsDTO;
}
