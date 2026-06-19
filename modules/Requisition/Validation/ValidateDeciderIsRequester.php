<?php

namespace Modules\Requisition\Validation;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Validation\Validator;

class ValidateDeciderIsRequester
{

    private $requesterId;

    public function __construct(
        protected Model $flow,
    ) {
        $this->requesterId = $flow->requisition->user_id;
    }

    public function __invoke(Validator $validator): void
    {
        if ($this->deciderIsRequester()) {
            $validator->errors()->add('action', $this->getMessage());
        }
    }

    private function deciderIsRequester(): bool
    {
        if ($this->flow->isUserDecider()) return false;

        $authId = Auth::id();

        return $authId == $this->requesterId;
    }

    private function getMessage()
    {
        return trans('You cannot perform any actions on your request.');
    }
}
