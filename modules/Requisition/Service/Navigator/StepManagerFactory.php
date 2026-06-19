<?php

namespace Modules\Requisition\Service\Navigator;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Service\Navigator\StepManager;
use Modules\Requisition\Factories\Requisition\RequesterFactory;


class StepManagerFactory
{
     public function make(Model $requisition)
     {
          $stepNavigator = app(StepNavigator::class, ['templateId' =>  $requisition->requisition_template_id]);

          return app(
               StepManager::class,
               [
                    'requisition' => $requisition,
                    'stepNavigator' => $stepNavigator,
                    'requester' => RequesterFactory::makeFromRequisition($requisition)
               ]
          );
     }
}
