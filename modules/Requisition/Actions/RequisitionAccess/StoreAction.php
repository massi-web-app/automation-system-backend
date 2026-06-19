<?php

namespace Modules\Requisition\Actions\RequisitionAccess;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Modules\Requisition\DTOs\AccessValidatorDTO;
use Modules\Requisition\Repositories\RequisitionAccess\RequisitionAccessRepository;
use Modules\Requisition\Validators\RequisitionAccess\CreationValidator;

class StoreAction
{

     public function __construct(
          private RequisitionAccessRepository $accessRepository,
          private CreationValidator $validator,
     ) {}

     public function execute(array $data): void
     {
          $accessValidatorDto = AccessValidatorDTO::fromArray(Arr::only($data, ['target', 'resource']));

          $this->validator->validate($accessValidatorDto);
          
          $accessData = $this->prepareAccessData($data);
          $this->accessRepository->create($accessData);
     }

     private function prepareAccessData(array $data): array
     {
          $data = collect($data);

          $data = $data
               ->dot()
               ->mapWithKeys(function ($value, $key) {
                    return [Str::replace('.', '_', $key) => $value];
               });

          return $data->toArray();
     }
}
