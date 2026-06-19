<?php

namespace Modules\Core\Interfaces\Permission;

interface PermissionEnumInterface
{
     public static function all(): array;
     public static function tryFromValue(string $value): ?self;
     public function value(): string;
     public function label(): string;
}
