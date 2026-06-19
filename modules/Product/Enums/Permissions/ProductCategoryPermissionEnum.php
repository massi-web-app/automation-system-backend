<?php

namespace Modules\Product\Enums\Permissions;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum ProductCategoryPermissionEnum: string implements PermissionEnumInterface
{

     case ViewAny = 'product_category.view_any';
     case Create = 'product_category.create';
     case Update = 'product_category.update';
     case UploadImage = 'product_category.upload_image';
     

     public static function all(): array
     {
          return self::cases();
     }

     public static function tryFromValue(string $value): ?self
     {
          return self::tryFrom($value);
     }

     public function value(): string
     {
          return $this->value;
     }

     public function label(): string
     {
          return __('products::message.permissions.' . $this->value);
     }
}
