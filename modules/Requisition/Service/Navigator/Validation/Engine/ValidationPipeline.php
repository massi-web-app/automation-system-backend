<?php

namespace Modules\Requisition\Service\Navigator\Validation\Engine;

use Illuminate\Support\Facades\Pipeline;

class ValidationPipeline
{
     private array $validators;

     public function through(array $validators)
     {
          $this->validators = $validators;
          return $this;
     }

     public function process($dto): ValidationResult
     {
          return Pipeline::send($dto)
               ->through($this->convertValidatorsToClosures())
               ->via('handle')
               ->then(fn() => ValidationResult::ok());
     }

     private function convertValidatorsToClosures(): array
     {
          return array_map(function ($validatorClass) {
               return function ($dto, $next) use ($validatorClass) {
                    $validator = app($validatorClass);
                    return $validator->handle($dto, $next);
               };
          }, $this->validators);
     }
}
