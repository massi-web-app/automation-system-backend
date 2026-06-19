<?php

namespace Modules\User\Validators\User\Rules;

use Closure;
use Modules\User\Models\User;
use Illuminate\Validation\ValidationException;
use Modules\Core\Interfaces\Receipt\ReceiptGatewayInterface;

class HasProductInPossession
{

     public function __construct(
          private ReceiptGatewayInterface $receiptGateway,
     ) {}

     public function __invoke(User $user, Closure $next)
     {
          if ($this->checkReceipt($user->colleague_id)) {
               throw ValidationException::withMessages([
                    "user" => $this->getMessage()
               ]);
          }

          return $next($user);
     }

     private function checkReceipt(?int $colleagueId): bool
     {
          return $this->receiptGateway->hasColleagueReceiptWithoutExit($colleagueId);
     }

     private function getMessage(): string
     {
          return "کاربر مورد نظر دارای کالای تحویلی می‌باشد ";
     }
}
