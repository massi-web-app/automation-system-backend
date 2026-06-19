<?php

namespace Modules\Product\Http\Requests\Receipt;

use Illuminate\Foundation\Http\FormRequest;

class IssueReceiptRequest extends FormRequest
{
    public function authorize():bool
    {
        return true;
    }

}
