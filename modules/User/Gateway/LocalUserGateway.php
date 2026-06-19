<?php

namespace Modules\User\Gateway;

use Illuminate\Pagination\LengthAwarePaginator;
use Modules\User\Models\User;
use Illuminate\Support\Collection;
use Modules\User\Services\UserService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\User\Services\ColleagueService;

class LocalUserGateway implements UserGatewayInterface
{

    public function __construct(
        protected UserService      $userService,
        protected ColleagueService $colleagueService,
    )
    {
    }

    public function userFactory(): Factory
    {
        return User::factory();
    }

    public function getUsersWithColleague(): Collection
    {
        return $this->userService->allWithColleague();
    }

    public function IsValidSignature(string $signatureFilename): bool
    {
        return $this->colleagueService->checkValidSignature($signatureFilename);
    }

    public function showAllUsers(): LengthAwarePaginator
    {
        return $this->colleagueService->listAllUsers();
    }

    public function userExists(mixed $userId): bool
    {
        return $this->userService->exists($userId);
    }

    public function getColleagues(): Collection
    {
        return $this->colleagueService->all();
    }

    public function paginateColleaguesWithUser(?string $search = null): LengthAwarePaginator
    {
        return $this->colleagueService->searchAndPaginate($search);
    }

    public function checkUserIsExists(int $colleagueId): bool
    {
        return $this->colleagueService->checkUserIsColleague($colleagueId);
    }
}
