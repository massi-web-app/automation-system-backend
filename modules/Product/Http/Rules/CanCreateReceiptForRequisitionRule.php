<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class CanCreateReceiptForRequisitionRule implements ValidationRule
{
    /**
     */
    private string $errorMessage = 'شما مجاز به ایجاد رسید برای این درخواست نمی‌باشید.';

    /**
     *
     * @param string $attribute
     * @param mixed $value
     * @param Closure $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        $hasAccess = $this->userHasAccessToRequisitionFlow($value, auth()->user());

        if (!$hasAccess) {
            $fail($this->errorMessage);
        }
    }

    /**
     *
     * @param mixed $requisitionId
     * @param $user
     * @return bool
     */
    private function userHasAccessToRequisitionFlow(mixed $requisitionId, $user): bool
    {
        return DB::table('requisition_flows')
            ->whereNull('requisition_action_id')
            ->where('requisition_id', $requisitionId)
            ->where(function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('decider_type', 'role')
                        ->whereIn('decider_id', $user->roleIds ?? []);
                })->orWhere(function ($q) use ($user) {
                    $q->where('decider_type', 'user')
                        ->where('decider_id', $user->id);
                });
            })
            ->exists();
    }

    /**
     *
     * @param string $message
     * @return self
     */
    public function withMessage(string $message): self
    {
        $this->errorMessage = $message;
        return $this;
    }
}
