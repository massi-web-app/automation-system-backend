<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;
use Modules\Product\Models\Receipt;

class CheckRecipientIdRule implements ValidationRule
{


    public function __construct(protected string|null $recipientType = '', protected string|null $signerUserId = null)
    {

    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        if (!$this->recipientType) {
            $fail('ابتدا نوع گرینده را مشخص کنید');
            return;
        }


        switch ($this->recipientType) {

            case Receipt::RECIPIENT_TYPE_COLLEAGUE:
                if (!DB::table('colleagues')->where('id', $value)->exists()) {
                    $fail('کاربر انتخابی یافت نشد');
                }
                return;
            case Receipt::RECIPIENT_TYPE_DEPARTMENT:
                if (!DB::table('departments')->where('id', $value)->exists()) {
                    $fail('دپارتمان انتخابی یافت نشد.');
                    return;

                }
                if (empty($this->signerUserId)) {
                    $fail("لطفا کاربر امضا کننده را مشخص کنید.");
                    return;
                }

                if (!empty($value)) {
                    if (!$this->checkValidUserSignerForDepartment($value, $this->signerUserId)) {
                        $fail("کاربر انتخابی در دپارتمان مورد نظر نیست مجاز نیست.");
                        return;
                    }
                }else{
                    if (empty($this->findColleagueIsExists($this->signerUserId))) {
                        $fail("کاربر انتخابی مورد نظر معتبر نمیباشد.");
                        return;
                    }
                }
                break;
            default:
                $fail("نوع گیرنده نا معتبر");

        }


    }

    private function checkValidUserSignerForDepartment(int $departmentId, string $signerUserId): bool
    {

        $colleague = $this->findColleagueIsExists($signerUserId);

        if (!empty($colleague)) {
            return DB::table('user_department_roles')
                ->where('user_id', $colleague->user_id)
                ->where('department_id', $departmentId)
                ->exists();
        }
        return false;

    }

    private function findColleagueIsExists(int $signerUserId)
    {
        return DB::table('colleagues')->where('id', $signerUserId)->first();
    }


}
