<?php

namespace Modules\User\Enums;

use Modules\Core\Interfaces\Permission\PermissionEnumInterface;

enum ColleaguePermissionEnum: string implements PermissionEnumInterface
{

     case ViewAny = 'colleague.view_any';
     case Create = 'colleague.create';
     case Update = 'colleague.update';
     case Delete = 'colleague.delete';
     case Restore = 'colleague.restore';
     case SignatureCreate = 'colleague.signature.create';
     case MySignatureCreate = 'colleague.my_signature.create';
     case SignatureView = 'colleague.signature.view';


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
          return __('users::message.permissions.' . $this->value);
     }
}
