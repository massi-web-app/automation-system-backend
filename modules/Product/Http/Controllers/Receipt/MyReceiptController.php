<?php

namespace Modules\Product\Http\Controllers\Receipt;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Resources\Receipt\DeliveredProductResource;
use Modules\Product\Services\ReceiptService\ReceiptService;

class MyReceiptController extends BaseController
{
    public function __construct(
        private ReceiptService $service
    ) {}


    public function deliveredProducts(Request $request)
    {
        $receipts = $this->service->receiptValuesForColleague(Auth::id());

        return $this->success(DeliveredProductResource::collection($receipts));
    }
}
