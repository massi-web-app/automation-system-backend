<?php

namespace Modules\Requisition\Providers;

use Illuminate\Support\Facades\Event;
use Modules\Core\Events\UserDeletedEvent;
use Modules\Core\Events\RequisitionCreatedEvent;
use Modules\Requisition\Listeners\DeleteUserRelated;
use Modules\Requisition\Listeners\GenerateRequisitionFlow;
use Illuminate\Foundation\Support\Providers\EventServiceProvider;

class RequisitionEventServiceProvider extends EventServiceProvider
{

     public function boot(): void
     {
          Event::listen(
               RequisitionCreatedEvent::class,
               GenerateRequisitionFlow::class
          );

          Event::listen(UserDeletedEvent::class, DeleteUserRelated::class);
     }
}
