<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class CreateRequisitionFlowDTO extends AbstractDTO
{

     public function __construct(
          public readonly int $requisitionId,
          public readonly int $userId,
          public readonly int $templateStepId,
          public readonly string $deciderType,
          public readonly int $deciderId,
          public readonly ?int $requisitionActionId = null,
          public readonly ?string $note = null,
     ) {}
}
