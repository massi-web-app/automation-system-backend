<?php

namespace Modules\SimCharge\Gateway;

use Modules\Core\DTOs\SimChargeRequestAnalyticsDTO;
use Modules\Core\Interfaces\SimCharge\SimChargeGatewayInterface;
use Modules\SimCharge\Repositories\SimChargeReqRepository;

class SimChargeGateway implements SimChargeGatewayInterface
{

    public function __construct(
        protected SimChargeReqRepository $simChargeReqRepo,
    ) {}

    public function existsSimChargeRequisitionForDepartment(int $departmentId): bool
    {
        return $this->simChargeReqRepo
            ->whereTargetDepartment($departmentId)
            ->exists();
    }

    public function getRequestAnalyticsFor(int $userId): SimChargeRequestAnalyticsDTO
    {

        $myRequests = $this->simChargeReqRepo
            ->whereRequestedBy($userId)
            ->groupByTargetKind()
            ->addSumAssignedAmount()
            ->get();

        $myReceive = $this->simChargeReqRepo
            ->whereAssignUser($userId)
            ->addCount()
            ->addSumAssignedAmount()
            ->first();


        return new SimChargeRequestAnalyticsDTO($myRequests, $myReceive);
    }
}
