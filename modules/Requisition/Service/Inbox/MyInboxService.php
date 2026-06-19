<?php

namespace Modules\Requisition\Service\Inbox;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Modules\Requisition\DTOs\MyInboxAnalyticsDTO;
use Modules\Requisition\Repositories\Requisition\RequisitionRepository;
use Modules\Requisition\Repositories\RequisitionFlow\RequisitionFlowRepository;

class MyInboxService
{
     public function __construct(
          protected RequisitionFlowRepository $flowRepo,
          protected RequisitionRepository $requisitionRepo,
     ) {}

     public function search(array $filters = [])
     {
          $user = Auth::user();

          $relations = [
               'requisition.user.colleague',
               'step.actions.actionType',
               'step.strategy',
               'template',
               'templateStep',
               'requesterFiles'
          ];

          return $this->flowRepo
               ->with($relations)
               ->whereActionNull()
               ->whereUserRoleDecider($user->id, $user->role_ids)
               ->filter($filters)
               ->latest()
               ->paginate(10);
     }


     public function getHistory(array $filters)
     {
          $relations = [
               'user.colleague',
               'templateWithTrashed',
               'flows',
               'department',
               'requesterFiles',
               'lastActionForAuthUser'
          ];

          return $this->requisitionRepo
               ->with($relations)
               ->hasFlowHistoryFor(Auth::id())
               ->filter($filters)
               ->latest()
               ->paginate(15);
     }

     public function getDepartments(): Collection
     {
          $requisitions = $this->requisitionRepo
               ->with('department')
               ->hasFlowHistoryFor(Auth::id())
               ->get();

          return $requisitions->pluck('department')
               ->unique('id')
               ->whereNotNull();
     }

     public function getTemplates(): Collection
     {
          $requisitions = $this->requisitionRepo
               ->with('templateWithTrashed')
               ->hasFlowHistoryFor(Auth::id())
               ->get();

          return $requisitions->pluck('templateWithTrashed')->unique('id');
     }

     public function getRequesters(): Collection
     {
          $requisitions = $this->requisitionRepo
               ->with('user.colleague')
               ->hasFlowHistoryFor(Auth::id())
               ->get();

          return $requisitions->pluck('user')
               ->unique('id')
               ->whereNotNull();
     }

     public function getActions(): Collection
     {
          $flows = $this->flowRepo
               ->with('action')
               ->whereUserDecider(Auth::id())
               ->whereActionNotNull()
               ->distinct()
               ->get(['requisition_action_id']);

          return $flows->pluck('action');
     }

     public function getAnalytics()
     {
          $requisitionAnalytics = $this->getRequisitionAnalytics();
          $flowAnalytics = $this->getFlowAnalytics();

          return new MyInboxAnalyticsDTO($requisitionAnalytics, $flowAnalytics);
     }

     public function getRequisitionAnalytics()
     {
          return $this->requisitionRepo
               ->addSelectStatus()
               ->hasFlowHistoryFor(Auth::id())
               ->first();
     }

     public function getFlowAnalytics()
     {
          $user = Auth::user();

          return $this->flowRepo->with('action')
               ->whereUserRoleDecider($user->id, $user->role_ids)
               ->groupByAction()
               ->get();
     }
}
