<?php

declare(strict_types=1);

namespace Modules\Product\Http\Controllers\Receipt;

use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Requests\Receipt\SignRecipientRequest;
use Modules\Product\Models\Receipt;
use Modules\Product\Services\ReceiptService\SignRecipientService;

class SignRecipientController extends BaseController
{

    public function __construct(protected SignRecipientService $signRecipientService)
    {

    }


    public function sign(SignRecipientRequest $request, Receipt $receipt)
    {

        try {

            $this->signRecipientService->sign($request->validated('status'),$receipt);

            return $this->success([], 'signed successfully the recipient');
        } catch (\Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }


}
