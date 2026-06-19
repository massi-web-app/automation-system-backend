<?php

namespace Modules\Requisition\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\Interfaces\Requisition\RequisitionGatewayInterface;
use Modules\Requisition\Contracts\Template\TemplateService;
use Modules\Requisition\Service\Requisition\RequisitionService;
use Modules\Requisition\Service\Template\RequisitionTemplateService;
use Modules\Requisition\Contracts\Requisition\RequisitionService as RequisitionServiceInterface;
use Modules\Requisition\Gateway\RequisitionGateway;

class RequisitionRepositoryServiceProvider extends ServiceProvider
{
     public function register()
     {
          $this->app->bind(TemplateService::class, RequisitionTemplateService::class);
          $this->app->bind(RequisitionServiceInterface::class, RequisitionService::class);
          $this->app->bind(RequisitionGatewayInterface::class, RequisitionGateway::class);
     }
}
