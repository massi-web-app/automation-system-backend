<?php

namespace Modules\Department\Tests\Traits;

use Illuminate\Testing\TestResponse;
use Modules\Department\Models\Department;



trait RouteTestDepartment
{


     private function indexRoute(): TestResponse
     {
          return $this->getJson(
               route('departments.index')
          );
     }

     private function showRoute($model): TestResponse
     {
          return $this->getJson(
               route('departments.show', $model)
          );
     }

     private function storeRoute(array $data): TestResponse
     {
          return $this->postJson(
               route('departments.store'),
               $data
          );
     }

     private function updateRoute($model, array $data): TestResponse
     {
          return $this->putJson(
               route('departments.update', $model),
               $data
          );
     }

     private function deleteRoute($model): TestResponse
     {
          return $this->deleteJson(
               route('departments.delete', $model)
          );
     }
}
