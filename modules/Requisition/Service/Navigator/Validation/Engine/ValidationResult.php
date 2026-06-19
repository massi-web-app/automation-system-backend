<?php

namespace Modules\Requisition\Service\Navigator\Validation\Engine;

class ValidationResult
{
     public function __construct(
          public bool $valid = true,
          public bool $skip = false,
          public bool $fail = false,
          public ?string $error = null,
     ) {}

     public static function ok(): self
     {
          return new self(true);
     }

     public static function skip(): self
     {
          return new self(false, true);
     }

     public static function error(string $error): self
     {
          return new self(false, false, true, $error);
     }
}
