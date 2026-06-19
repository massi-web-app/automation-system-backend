<?php

namespace Modules\Department\Tests\Traits;

use Modules\Department\Models\Department;



trait CreatesTestDepartment
{

     private static function model(): string
     {
          return Department::class;
     }

     private function createDepartment(array $attributes = [])
     {
          return (self::model())::factory()->create($attributes);
     }

     private function createDepartmentWithParent(?int $parentId = null, array $attributes = [])
     {
          if (is_null($parentId)) {
               return (self::model())::factory()->withParent()->create($attributes);
          }

          return (self::model())::factory()->withSpecificParent($parentId)->create($attributes);
     }

     private function createMultiDepartments(int $count, ?int $parentId = null, $attributes = [])
     {
          if (is_null($parentId)) {
               return (self::model())::factory($count)->withParent()->create($attributes);
          }

          return (self::model())::factory($count)->withSpecificParent($parentId)->create($attributes);
     }

     private function getRawData(?int $parentId = null): array
     {
          return [
               'title' => fake()->unique()->company(),
               'parent_id' => $parentId
          ];
     }
}
