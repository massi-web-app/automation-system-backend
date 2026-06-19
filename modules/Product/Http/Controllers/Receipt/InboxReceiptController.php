<?php


declare(strict_types=1);

namespace Modules\Product\Http\Controllers\Receipt;

use Illuminate\Http\JsonResponse;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Requests\Receipt\ShowReceiptUserInboxRequest;
use Modules\Product\Http\Resources\Receipt\ReceiptInboxUserResource;
use Modules\Product\Services\ReceiptService\RecipientUserInboxService;
use Throwable;

class InboxReceiptController extends BaseController
{
    public function __construct(protected RecipientUserInboxService $showReceiptUserInboxService) {}


    public function showReceiptUserInbox(ShowReceiptUserInboxRequest $request)
    {
        try {
            $inboxReceipt = $this->showReceiptUserInboxService->listMyInbox($request->validated());



            return $this->paginatedResource(ReceiptInboxUserResource::collection($inboxReceipt), 'list of my receipt user inbox');
        } catch (Throwable $exception) {
            return $this->error($exception->getMessage(), 500);
        }
    }
}
