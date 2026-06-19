<?php

namespace Modules\RolePermission\Tests\Traits\Role;

use Modules\RolePermission\Models\Role;


trait HasRoleTestData
{

     private static function model(): string
     {
          return Role::class;
     }

     private function createRole(?int $count = null, array $attributes = [])
     {
          return (self::model())::factory($count)->create($attributes);
     }

     private function createRoleByName(string $name, array $attributes = [])
     {
          return (self::model())::factory()->withSpecificName($name)->create($attributes);
     }

     private function makeRole(?int $count = null, array $attributes = [])
     {
          return (self::model())::factory($count)->make($attributes);
     }

     private function makeRoleByName(string $name, array $attributes = [])
     {
          return (self::model())::factory()->withSpecificName($name)->make($attributes);
     }
}
