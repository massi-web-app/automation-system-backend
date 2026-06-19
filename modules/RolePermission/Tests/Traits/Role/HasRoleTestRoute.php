<?php

namespace Modules\RolePermission\Tests\Traits\Role;

use Illuminate\Testing\TestResponse;



trait HasRoleTestRoute
{

     private function indexRoute(): TestResponse
     {
          return $this->getJson(
               route('roles.index')
          );
     }

     private function showRoute($model): TestResponse
     {
          return $this->getJson(
               route('roles.show', $model)
          );
     }

     private function storeRoute(array $data): TestResponse
     {
          return $this->postJson(
               route('roles.store'),
               $data
          );
     }

     private function updateRoute($model, array $data): TestResponse
     {
          return $this->putJson(
               route('roles.update', $model),
               $data
          );
     }

     private function deleteRoute($model): TestResponse
     {
          return $this->deleteJson(
               route('roles.delete', $model)
          );
     }
}
