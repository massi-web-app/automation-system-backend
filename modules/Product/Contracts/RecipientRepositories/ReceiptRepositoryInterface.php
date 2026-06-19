<?php

namespace Modules\Product\Contracts\RecipientRepositories;

use Illuminate\Support\Collection;
use Modules\Product\Models\Receipt;

interface ReceiptRepositoryInterface
{
    public function create(array $data): Receipt;

    public function find(int $id): ?Receipt;

    public function findByNumber(string $number): ?Receipt;

    public function getByRecipient(string $type, int $id): Collection;

    public function getPendingReceipts(): Collection;

    public function update(int $id, array $data): Receipt;
}
