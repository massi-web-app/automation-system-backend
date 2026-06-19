<?php

namespace Modules\Product\Gateway;

use Modules\Core\Interfaces\Receipt\ReceiptGatewayInterface;
use Modules\Product\Repositories\ReceiptRepository;

class ReceiptGateway implements ReceiptGatewayInterface
{

    public function __construct(
        protected ReceiptRepository $receiptRepository,
    ) {}

    public function existsRecipientDepartment(int $departmentId): bool
    {
        return $this->receiptRepository
            ->whereRecipientDepartment($departmentId)
            ->exists();
    }

    public function hasColleagueReceiptWithoutExit(int $colleagueId): bool
    {
        return $this->receiptRepository
            ->hasNotExitItems()
            ->whereColleague($colleagueId)
            ->whereGenerate()
            ->exists();
    }
}
