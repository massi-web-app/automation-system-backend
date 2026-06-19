<?php

namespace Modules\User\Services\Hierarchy;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\User\Services\UserService;


class UserHierarchyService
{

     protected Collection $users;
     protected Collection $userMap;

     public function __construct(
          protected UserService $userService,
     ) {}

     public function getUserByDepartment(int $departmentId)
     {
          $users = $this->userService->getDepartmentUsersWithRole($departmentId);
          return $this->buildTree($users);
     }

     private function buildTree(Collection $users, $parentId = null)
     {
          $this->users = $users;
          $this->userMap = $this->mapUserById();

          $this->initializeChildren();
          return $this->assembleTree();
     }

     private function mapUserById()
     {
          return $this->users->keyBy('id');
     }

     private function assembleTree()
     {
          $tree = collect([]);
          foreach ($this->users as $user) {

               if ($this->hasManger($user)) {
                    $this->addToManager($user);
               } else {
                    $tree->push($user);
               }
          }
          return $tree;
     }

     protected function initializeChildren(): void
     {
          $this->users->each(fn($user) => $user->children = []);
     }
     private function hasManger($user): bool
     {
          return !is_null($user->manager_id) && $this->userMap->has($user->manager_id);
     }

     private function addToManager($user)
     {
          $manager = $this->userMap[$user->manager_id];

          if (!isset($manager->children)) {
               $manager->children = [];
          }

          $children = $manager->children;
          $children[] = $user;
          $manager->children = $children;
     }

     public function isSubordinateOf(int $parentUserId, int $userId, int $departmentId): bool
     {
          $currentUserId = $userId;

          while (true) {
               $managerId = DB::table('user_department_roles')
                    ->where('user_id', $currentUserId)
                    ->where('department_id', $departmentId)
                    ->value('manager_id');

               if (! $managerId) {
                    return false;
               }

               if ($managerId === $parentUserId) {
                    return true;
               }

               $currentUserId = $managerId;
          }
     }
}
