<?php

namespace Modules\Requisition\Service\ActionType\Validation;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Modules\Requisition\DTOs\ApplyActionDTO;
use Modules\User\Gateway\LocalUserGateway;


class ValidateRequireSignature
{

    public function __construct(
        private LocalUserGateway $userGateway
    ) {}

    public function __invoke(ApplyActionDTO $data, Closure $next)
    {
        if ($this->noSignatureNeeded($data->flow->templateStep)) {
            return $next($data);
        };

        if ($this->notExistsSignatureFilename($data->inputData)) {
            throw ValidationException::withMessages($this->getExistsMessage());
        };

        if ($this->isValidSignature($data->inputData['signature'])) return $next($data);

        throw ValidationException::withMessages($this->getValidMessage());
    }

    private function noSignatureNeeded(Model $templateStep): bool
    {
        return !$templateStep->signature_required;
    }

    private function notExistsSignatureFilename(array $data): bool
    {
        return !isset($data['signature']) or is_null($data['signature']);
    }

    private function isValidSignature(string $signatureFilename): bool
    {
        return $this->userGateway->IsValidSignature($signatureFilename);
    }

    private function getExistsMessage(): array
    {
        return [
            'signature' => 'این مرحله نیازمند استفاده از امضا میباشد'
        ];
    }

    private function getValidMessage(): array
    {
        return [
            'signature' => 'امضا ارسال شده معتبر نیست'
        ];
    }
}
