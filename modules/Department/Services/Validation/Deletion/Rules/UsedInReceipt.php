<?php

namespace Modules\Department\Services\Validation\Deletion\Rules;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Core\Interfaces\Receipt\ReceiptGatewayInterface;

class UsedInReceipt
{
     public function __construct(
          private ReceiptGatewayInterface $receiptGateway,
     ) {}

     public function __invoke(Model $department, Closure $next)
     {

          if ($this->existInReceipt($department->id)) {
               throw ValidationException::withMessages([
                    "receipt" => "برای این دپارتمان رسید صادر شده و امکان حذف وجود ندارد"
               ]);
          }

          return $next($department);
     }

     private function existInReceipt(int $departmentId): bool
     {
          return $this->receiptGateway->existsRecipientDepartment($departmentId);
     }
}
