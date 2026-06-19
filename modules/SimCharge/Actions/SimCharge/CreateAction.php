<?php

namespace Modules\SimCharge\Actions\SimCharge;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Modules\SimCharge\Enums\UsageStatusEnum;
use Modules\SimCharge\Enums\HealthStatusEnum;
use Modules\SimCharge\Repositories\SimChargeRepository;

class CreateAction
{
     public function __construct(
          private SimChargeRepository $repository,
     ) {}

     public function execute(array $data): Model
     {
          $this->addRequiredData($data);

          $operator = $this->repository->create($data);

          return $operator->load('operator');
     }

     private function addRequiredData(&$data)
     {
          $userId = Auth::id();

          data_set($data, 'usage_status', UsageStatusEnum::AVAILABLE);
          data_set($data, 'health_status', HealthStatusEnum::VALID);
          data_set($data, 'created_by', $userId);
          data_set($data, 'user_serial', $this->getUserSerial($userId));
     }

     private function getUserSerial(int $userId)
     {
          return ($this->repository->getMaxUserSerial($userId)) + 1;
     }
}
