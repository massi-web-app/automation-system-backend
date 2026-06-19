<?php

namespace Modules\Product\Validators\Attribute\Rules;

use Closure;
use Illuminate\Validation\ValidationException;
use Modules\Product\DTOs\AttributeValidationDTO;
use Modules\Product\Services\ReceiptService\ReceiptItemService;

class HasRecipient
{
     public function __construct(
          private ReceiptItemService $service,
     ) {}

     public function __invoke(AttributeValidationDTO $data, Closure $next)
     {
          if ($this->hasRecipient($data)) {
               throw ValidationException::withMessages([
                    "receipt" => "محصول مورد نظر به کاربری اختصاص داده شده است"
               ]);
          }

          return $next($data);
     }

     private function hasRecipient($data): bool
     {
          return $this->service->productHasReceiver(
               $data->productId,
               $data->batchId,
               $data->serialItemIndex
          );
     }
}
