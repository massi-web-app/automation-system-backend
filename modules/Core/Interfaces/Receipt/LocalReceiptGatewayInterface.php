<?php

namespace Modules\Core\Interfaces\Receipt;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

interface LocalReceiptGatewayInterface
{
    public function existsRecipientDepartment(int $departmentId): bool;
    public function hasColleagueReceiptWithoutExit(int $colleagueId): bool;
}
