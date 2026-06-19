<?php

namespace Modules\Product\Listeners;

use Modules\Product\Repositories\ReceiptRepository;

class DeleteUserRelated
{

    public function __construct(
        private ReceiptRepository $receiptRepo,
    ) {}

    public function handle($event)
    {
        $this->receiptRepo->whereColleague($event->colleagueId)->destroy();
    }
}
