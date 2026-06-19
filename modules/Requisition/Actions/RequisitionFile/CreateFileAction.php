<?php

namespace Modules\Requisition\Actions\RequisitionFile;

use Modules\Requisition\Service\RequisitionFile\RequisitionFileService;

class CreateFileAction
{
     public function __construct(
          private RequisitionFileService $service,
     ) {}

     public function execute(int $requisitionId, ?int $flowId, array $files): void
     {
          $this->service->createManyFile($requisitionId, $files, $flowId);
     }
}
