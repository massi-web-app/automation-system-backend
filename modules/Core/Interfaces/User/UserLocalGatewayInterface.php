<?php

namespace Modules\Core\Interfaces\User;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Factories\Factory;


interface UserLocalGatewayInterface
{
    public function userFactory(): Factory;

    public function getUsersWithColleague(): Collection;

    public function IsValidSignature(string $signatureFilename): bool;

    public function showAllUsers();

    public function userExists(mixed $userId): bool;

    public function getColleagues(): Collection;

    public function paginateColleaguesWithUser(?string $search = null): LengthAwarePaginator;

    public function checkUserIsExists(int $colleagueId): bool;
}
