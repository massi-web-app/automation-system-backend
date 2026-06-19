<?php

namespace Modules\Requisition\Service\ActionType\Validation;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\ApplyActionDTO;

class ValidateRequireQuoteForm
{

    public function __invoke(ApplyActionDTO $data, Closure $next)
    {
        if ($this->noQuoteFormNeeded($data->flow->templateStep)) return $next($data);

        if ($this->noteFilled($data->inputData)) return $next($data);

        throw ValidationException::withMessages($this->getMessage());
    }

    private function noQuoteFormNeeded(Model $templateStep): bool
    {
        return !$templateStep->quote_form_required;
    }

    private function noteFilled(array $data): bool
    {
        return  isset($data['note']) && !is_null($data['note']);
    }

    private function getMessage(): array
    {
        return [
            'quote_form' => 'در این مرحله پر کردن فرم استعلام الزامی است'
        ];
    }
}
