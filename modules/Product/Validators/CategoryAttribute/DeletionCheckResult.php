<?php

namespace Modules\Product\Validators\CategoryAttribute;

class DeletionCheckResult
{

     public array $warnings = [];
     public array $errors = [];

     public function addWarning(string $key, string $message): void
     {
          $this->warnings[$key][] = $message;
     }

     public function addError(string $key, string $message): void
     {
          $this->errors[$key][] = $message;
     }

     public function canDelete(): bool
     {
          return empty($this->errors);
     }
}
