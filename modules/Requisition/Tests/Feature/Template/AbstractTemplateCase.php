<?php

namespace Modules\Requisition\Tests\Feature\Template;

use Modules\User\Tests\Traits\HasAuthentication;
use Tests\TestCase;
use Illuminate\Support\Collection;
use Illuminate\Testing\TestResponse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Requisition\Models\RequisitionTemplate;
use Modules\Requisition\Models\RequisitionType;

abstract class AbstractTemplateCase extends TestCase
{
     use HasAuthentication;

     private const BASE_ROUTE_NAME = 'requisition-template';

     public function setUp(): void
     {
          parent::setUp();

          $this->authenticateUser();
          $this->withoutMiddleware('check.permission');
     }

     private static function model(): string
     {
          return RequisitionTemplate::class;
     }

     private static function typeModel(): string
     {
          return RequisitionType::class;
     }

     private function getFactory(?int $count = null): Factory
     {
          return (self::model())::factory($count);
     }

     private function getTypeFactory(?int $count = null): Factory
     {
          return (self::typeModel())::factory($count);
     }

     private static function getRouteName(string $name): string
     {
          return self::BASE_ROUTE_NAME . '.' . $name;
     }

     protected function createTemplate(?int $count = null, array $attributes = []): Collection|Model
     {
          return $this->getFactory($count)
               ->create($attributes);
     }

     protected function makeTemplate(?int $count = null, array $attributes = []): Collection|Model
     {
          return $this->getFactory($count)
               ->make($attributes);
     }

     protected function createType(?int $count = null, array $attributes = []): Collection|Model
     {
          return $this->getTypeFactory($count)
               ->create($attributes);
     }

     protected function makeType(?int $count = null, array $attributes = []): Collection|Model
     {
          return $this->getTypeFactory($count)
               ->make($attributes);
     }

     protected function createTemplateWithType(?int $count = null): Collection|Model
     {
          $type = $this->createType();

          return $this->getFactory($count)
               ->create([
                    'requisition_type_id' => $type->id
               ]);
     }

     protected function makeTemplateWithType(?int $count = null): Collection|Model
     {
          $type = $this->createType();

          return $this->getFactory($count)
               ->make([
                    'requisition_type_id' => $type->id
               ]);
     }


     protected function indexRoute(): TestResponse
     {
          return $this->getJson(
               route(self::getRouteName('index'))
          );
     }

     protected function indexByTypeRoute(int $requisitionTypeId): TestResponse
     {
          return $this->getJson(
               route(
                    self::getRouteName('index_by_type'),
                    ['requisitionType' => $requisitionTypeId]
               )
          );
     }

     protected function showRoute($model): TestResponse
     {
          return $this->getJson(
               route(self::getRouteName('show'), $model)
          );
     }

     protected function storeRoute(array $data): TestResponse
     {
          return $this->postJson(
               route(self::getRouteName('store')),
               $data
          );
     }

     protected function updateRoute($model, array $data): TestResponse
     {
          return $this->putJson(
               route(self::getRouteName('update'), $model),
               $data
          );
     }
}
