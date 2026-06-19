<?php

declare(strict_types=1);

namespace Modules\Product\Services\ReceiptService;

use Illuminate\Support\Facades\Auth;
use Modules\Product\Models\Receipt;
use Modules\Product\Repositories\ReceiptRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Product\TransformerData\ReceiptData\InboxReceiptDTO;

readonly class RecipientUserInboxService
{

    public function __construct(protected ReceiptRepository $receiptRepository) {}


    public function listMyInbox(array $data): LengthAwarePaginator
    {
        $relation = ['issuer', 'signer', 'recipient', 'items.product', 'items.batch'];

        $user = Auth::user();

        return $this->receiptRepository->with($relation)
            ->whereRelatedByUser(
                $user->colleague_id
            )
            ->where('status','!=',Receipt::STATUS_CANCELLED)
            ->where('status','!=',Receipt::STATUS_DRAFT)
            ->filter($data)
            ->latest()
            ->paginate(10);
    }
}
