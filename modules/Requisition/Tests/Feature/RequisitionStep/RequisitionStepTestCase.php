<?php

namespace Modules\Requisition\Tests\Feature\RequisitionStep;

use Tests\TestCase;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Testing\TestResponse;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\RequisitionStep;
use Modules\User\Tests\Traits\HasAuthentication;
use Modules\Requisition\Models\AssignmentStrategy;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\RolePermission\Database\Seeders\RoleSeeder;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Requisition\Database\Seeders\AssignmentStrategySeeder;
use Modules\Requisition\Factories\AssignmentStrategy\StrategyFactory;

abstract class RequisitionStepTestCase extends TestCase
{
     use HasAuthentication;

     public function setUp(): void
     {
          parent::setUp();

          $this->authenticateUser();
          $this->seed(AssignmentStrategySeeder::class);
          $this->seed(RoleSeeder::class);
          $this->withoutMiddleware('check.permission');
     }

     private static function model(): string
     {
          return RequisitionStep::class;
     }

     private static function strategyModel(): string
     {
          return AssignmentStrategy::class;
     }

     private function getFactory(?int $count = null): Factory
     {
          return (self::model())::factory($count);
     }

     private function getRoleFactory(?int $count = null): Factory
     {
          return app(RolePermissionGatewayInterface::class)
               ->roleFactory()
               ->count($count);
     }

     private function getUserFactory(?int $count = null): Factory
     {
          return app(UserGatewayInterface::class)
               ->userFactory()
               ->count($count);
     }

     protected function getStrategies(?int $count = null): Collection
     {
          $strategies = (self::strategyModel())::all();

          return $count ?
               $strategies->take($count) :
               $strategies;
     }

     protected function getStrategyCount(): int
     {
          return $this->getStrategies()->count();
     }

     protected function createRequisitionStep(?int $count = null, array $attributes = []): Collection|Model
     {
          return $this->getFactory($count)
               ->create($attributes);
     }

     protected function makeRequisitionStep(?int $count = null, array $attributes = []): Collection|Model
     {
          return $this->getFactory($count)
               ->make($attributes);
     }

     protected function createRequisitionStepForStrategy(?int $strategyCount = null)
     {
          $users = $this->getUserFactory(5)->create();
          $roles = $this->getRoleFactory(5)->create();

          $strategies = $this->getStrategies($strategyCount);

          $strategies->each(function ($strategy) {

               $approverItem = $this->getApprover($strategy->code);

               $data = array_merge($approverItem, [
                    'assignment_strategy_id' => $strategy->id
               ]);
               $this->createRequisitionStep(null, $data);
          });

          return count($strategies);
     }

     private function getApprover($type): array
     {
          $abstractFactory = StrategyFactory::resolve($type);
          $approverClass = $abstractFactory->createApprover();
          $approvers = $approverClass->getValidApprovers();
          $type = $approverClass->getType();
          $approver = Arr::random($approvers);

          return [
               'approver_type' => $type,
               'approver_id' => $approver['id']
          ];
     }


     protected function indexRoute(): TestResponse
     {
          return $this->getJson(
               route('requisition-steps.index')
          );
     }

     protected function indexApprover(int $templateId): TestResponse
     {
          return $this->getJson(
               route(
                    'requisition-steps.index-template',
                    ['template' => $templateId]
               )
          );
     }
}
