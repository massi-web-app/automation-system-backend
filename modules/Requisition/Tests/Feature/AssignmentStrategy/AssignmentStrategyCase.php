<?php

namespace Modules\Requisition\Tests\Feature\AssignmentStrategy;

use Modules\User\Tests\Traits\HasAuthentication;
use Tests\TestCase;
use Illuminate\Support\Collection;
use Illuminate\Testing\TestResponse;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Database\Seeders\AssignmentStrategySeeder;
use Modules\Requisition\Models\AssignmentStrategy;
use Modules\RolePermission\Database\Seeders\RoleSeeder;

abstract class AssignmentStrategyCase extends TestCase
{
     use HasAuthentication;

     private const BASE_ROUTE_NAME = 'assignment-strategies';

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
          return AssignmentStrategy::class;
     }

     private static function getRouteName(string $name): string
     {
          return self::BASE_ROUTE_NAME . '.' . $name;
     }

     protected function getRandomStrategy()
     {
          return $this->getStrategies()->random();
     }

     protected function getStrategies(?int $count = null)
     {
          $strategies = (self::model())::all();

          return $count ?
               $strategies->take($count) :
               $strategies;
     }

     protected function findStrategy(int $id)
     {
          return (self::model())::find($id);
     }

     protected function getStrategyCount()
     {
          return $this->getStrategies()->count();
     }

     protected function indexRoute(): TestResponse
     {
          return $this->getJson(
               route(self::getRouteName('index'))
          );
     }

     protected function indexApprover(int $strategyId): TestResponse
     {
          return $this->getJson(
               route(
                    self::getRouteName('approvers'),
                    ['strategy' => $strategyId]
               )
          );
     }
}
