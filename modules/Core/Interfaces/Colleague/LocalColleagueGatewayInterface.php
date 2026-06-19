<?php

namespace Modules\Core\Interfaces\Colleague;

use Modules\User\Models\Colleague;

interface LocalColleagueGatewayInterface
{

    public function listOnlyColleagues();

    public function create(array $data): Colleague;


    public function update(Colleague $colleague, array $data): Colleague;


    public function delete(Colleague $colleague, bool $forceDelete): bool;

    public function restore(Colleague $colleague): bool;

    public function findById(int $colleagueId): Colleague;

}
