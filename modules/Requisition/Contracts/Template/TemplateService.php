<?php

namespace Modules\Requisition\Contracts\Template;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;

interface TemplateService
{
     public function create(array $data): Model;
     public function getAll(?string $status = null): Collection;
     public function getByType(mixed $requisitionTypeId, ?string $status = null): Collection;
     public function update(Model $template, array $data): Model;
     public function firstStepFrom(Model $template): Model;
}
