<?php

namespace Modules\User\Listeners;

use Modules\User\Repositories\ColleagueRepository;

class DeleteUserColleague
{

    public function __construct(
        private ColleagueRepository $repository
    ) {}

    public function handle($event)
    {
        $this->repository->deleteWhereKey($event->colleagueId);
    }
}
