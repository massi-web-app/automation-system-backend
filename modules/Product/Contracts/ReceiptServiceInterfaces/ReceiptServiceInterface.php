<?php

namespace Modules\Product\Contracts\ReceiptServiceInterfaces;

use Illuminate\Support\Collection;
use Modules\Product\Models\Receipt;

interface ReceiptServiceInterface
{
    public function createReceipt(array $data): Receipt;
    public function addItemsToReceipt(Receipt $receipt, array $items): Receipt;
    public function signReceipt(int $receiptId, array $signatureData): Receipt;
    public function cancelReceipt(int $receiptId, string $reason): Receipt;
    public function getReceipts(array $filters = []): Collection;
    public function getReceiptById(int $id): ?Receipt;
    public function getProductCompositionHierarchy(int $productId, ?int $serialIndex): array;

}
