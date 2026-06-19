<?php

namespace Modules\Product\Contracts\ReceiptServiceInterfaces;

use Illuminate\Support\Collection;
use Modules\Product\Models\ProductAllocation;

interface AllocationServiceInterface
{
    public function getAllocations(array $filters = []): Collection;
    public function getByOwner(string $ownerType, int $ownerId): Collection;
    public function returnAllocation(int $allocationId): ProductAllocation;
    public function transferAllocation(
        int $allocationId,
        string $newOwnerType,
        int $newOwnerId,
        ?string $reason = null
    ): array;

}
