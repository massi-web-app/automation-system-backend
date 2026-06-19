<?php

namespace Modules\User\Validators\Colleague\Rules;

use Closure;
use Modules\User\Models\Colleague;
use Modules\Product\Models\Receipt;
use Illuminate\Validation\ValidationException;

class HasOpenReceipt
{

     public function __invoke(Colleague $colleague, Closure $next)
     {
          if ($this->checkReceipt($colleague->id)) {
               throw ValidationException::withMessages([
                    "colleague" => $this->getMessage()
               ]);
          }

          return $next($colleague);
     }

     private function checkReceipt(int $colleagueId): bool
     {
          return Receipt::whereIn('status', ['pending', 'draft'])
               ->where('recipient_type', 'colleague')
               ->where('recipient_id', $colleagueId)
               ->exists();
     }

     private function getMessage(): string
     {
          return "برای همکار مورد نظر ، رسید باز وجود دارد";
     }
}
