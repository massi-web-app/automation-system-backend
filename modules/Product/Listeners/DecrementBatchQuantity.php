<?php

namespace Modules\Product\Listeners;

use Illuminate\Support\Facades\Auth;
use Modules\Product\Events\SerialItemDeletedEvent;
use Modules\Product\Repositories\ProductBatchesRepository;

class DecrementBatchQuantity
{
    public function __construct(
        private ProductBatchesRepository $repository
    ) {}

    public function handle(SerialItemDeletedEvent $event): void
    {
        $batch = $this->repository->findOrFail($event->data->productBatchId);

        $batch->update([
            'batch_quantity' => (($batch->batch_quantity) - ($event->data->changedCount)),
            'updated_by' => Auth::id(),
        ]);
    }
}
