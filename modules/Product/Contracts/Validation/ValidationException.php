<?php

namespace Modules\Product\Contracts\Validation;

use Exception;
use Illuminate\Http\Request;

abstract class ValidationException extends Exception
{
     protected string $field;
     protected array $messages;

     public function render(Request $request)
     {
          return response()->json([
               'message' => $this->messages[0],
               'errors' => [
                    $this->field => $this->messages,
               ],
          ], 422);
     }

     public function report(): void {}
}
