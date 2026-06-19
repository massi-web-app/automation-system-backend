<?php

namespace Modules\Requisition\Http\Requests\MyInbox;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Requisition\Enums\ReviewStateEnum;

class UpdateReviewStateRequest extends FormRequest
{


    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'review_state' => Rule::enum(ReviewStateEnum::class),
        ];
    }

    public function attributes(): array
    {
        $attr = trans('requisitions::validation.attributes');
        return is_array($attr) ? $attr : [];
    }
}
