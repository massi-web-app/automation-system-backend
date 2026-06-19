<?php

namespace Modules\Requisition\Builders;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Arr;
use Modules\User\Models\User;


class RequisitionAccessBuilder extends Builder
{

     public function availableTo(User $user): static
     {
          return $this
               ->accessibleTo($user->id, $user->role_ids, $user->department_ids)
               ->unexpiredSetting()
               ->active();
     }

     public function validAccessibleTo(int|array $userIds, int|array $roleIds, int|array $departmentIds): static
     {
          return $this
               ->where(
                    fn($subQuery) => $subQuery->unexpiredSetting()
               )
               ->where(
                    fn($subQuery) => $subQuery->accessibleTo($userIds, $roleIds, $departmentIds)
               );
     }

     public function accessibleTo(int|array $userIds, int|array $roleIds, int|array $departmentIds): static
     {
          return $this->where(
               fn($query) => $query
                    ->where(fn($subQuery) => $subQuery->userTarget($userIds))
                    ->orWhere(fn($subQuery) => $subQuery->departmentTarget($departmentIds))
                    ->orWhere(fn($subQuery) => $subQuery->roleTarget($roleIds))
                    ->orWhere('target_type', 'all')
          );
     }

     public function userTarget(int|array $users): static
     {
          return $this
               ->where('target_type', 'user')
               ->whereIn('target_id', Arr::wrap($users));
     }

     public function departmentTarget(int|array $departments): static
     {
          return $this
               ->where('target_type', 'department')
               ->whereIn('target_id', Arr::wrap($departments));
     }

     public function roleTarget(int|array $roles): static
     {
          return $this
               ->where('target_type', 'role')
               ->whereIn('target_id', Arr::wrap($roles));
     }

     public function unexpiredSetting(): static
     {
          return $this->whereHas(
               'setting',
               fn($setting) => $setting->unexpired()
          );
     }

     public function whereResource(int|array $templates, int|array $requisitionTypes): static
     {
          return $this->where(
               fn($query) => $query
                    ->where(fn($subQuery) => $subQuery->templateResource($templates))
                    ->orWhere(fn($subQuery) => $subQuery->requisitionTypeResource($requisitionTypes))
          );
     }

     public function templateResource(int|array $templates): static
     {
          return $this
               ->where('resource_type', 'requisition_template')
               ->whereIn('resource_id', Arr::wrap($templates));
     }

     public function requisitionTypeResource(int|array $types): static
     {
          return $this
               ->where('resource_type', 'requisition_type')
               ->whereIn('resource_id', Arr::wrap($types));
     }

     public function withTarget(): static
     {
          return $this->with([
               'target' =>  function (MorphTo $morphTo) {
                    $morphTo->morphWith([
                         config('user_module.user_model') => ['colleague'],
                    ]);
               }
          ]);
     }

     public function withResource(): static
     {
          return $this->with('resource');
     }

     public function withSetting(): static
     {
          return $this->with('setting');
     }

     public function active(): static
     {
          return $this->where('is_active', true);
     }
}
