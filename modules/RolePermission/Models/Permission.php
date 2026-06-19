<?php

namespace Modules\RolePermission\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Modules\RolePermission\Casts\PermissionEnumCast;
use Spatie\Permission\Models\Permission as ModelsPermission;
use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

class Permission extends ModelsPermission
{


     protected function casts(): array
     {
          return [
               'name' => PermissionEnumCast::class,
          ];
     }

     public function label(): Attribute
     {
          return Attribute::make(
               get: function () {
                    /** @var ?PermissionEnumInterface $name */
                    $name = $this->name;
                    return $name?->label();
               }
          );
     }

     public function nameCode(): Attribute
     {
          return Attribute::make(
               get: function () {
                    /** @var ?PermissionEnumInterface $name */
                    $name = $this->name;
                    return $name->value;
               }
          );
     }
}