<?php

namespace Modules\Product\Listeners;

use Modules\Product\Events\SerialItemDeletedEvent;
use Modules\Product\Repositories\ProductRepository;

class DecrementTotalQuantity
{
    public function __construct(
        private ProductRepository $repository
    ) {}

    public function handle(SerialItemDeletedEvent $event): void
    {
        $product = $this->repository->findOrFail($event->data->productId);

        $product->decrement('total_quantity', $event->data->changedCount);
    }
}
