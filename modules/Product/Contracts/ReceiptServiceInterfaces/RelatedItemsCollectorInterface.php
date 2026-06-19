<?php

namespace Modules\Product\Contracts\ReceiptServiceInterfaces;

interface RelatedItemsCollectorInterface
{
    public function collectRelatedItems(array $itemDTOs): array;

    public function collectRelatedItemsWithCheck(array $itemDTOs, int $receiptId): array;

    public function getPreview(int $productId, ?int $serialIndex = null): array;
}
