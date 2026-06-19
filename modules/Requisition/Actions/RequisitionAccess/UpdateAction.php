<?php

namespace Modules\Requisition\Actions\RequisitionAccess;

use Illuminate\Support\Str;
use Modules\Requisition\Models\RequisitionAccess;

class UpdateAction
{

     public function __construct() {}

     public function execute(RequisitionAccess $access, array $data): void
     {
          $accessData = $this->prepareAccessData($data);

          $access->fill($accessData);

          if ($access->isClean()) return;

          $access->update($accessData);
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
