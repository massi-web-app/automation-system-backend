<?php

use Modules\Requisition\Factories\AssignmentStrategy\Concrete\RoleFactory;
use Modules\Requisition\Factories\AssignmentStrategy\Concrete\UserFactory;
use Modules\Requisition\Factories\AssignmentStrategy\Concrete\TeamManagerFactory;
use Modules\Requisition\Factories\AssignmentStrategy\Concrete\SelectedUserRoleFactory;
use Modules\Requisition\Factories\AssignmentStrategy\Concrete\DepartmentManagerFactory;

return [

     "by_department_manager" => [
          'title' => 'توسط مدیر دپارتمان',
          'description' => 'تایید کننده این درخواست مدیر دپارتمان درخواست دهنده می‌باشد ',
          'factory' => DepartmentManagerFactory::class
     ],

     "by_team_manager" => [
          'title' => 'توسط مدیر تیم',
          'description' => 'تایید کننده این درخواست مدیر تیم درخواست دهنده می‌باشد',
          'factory' => TeamManagerFactory::class

     ],

     "exactly_user" => [
          'title' => 'توسط کاربر مشخص',
          'description' => 'تایید کننده این درخواست کاربر مشخص شده می‌باشد',
          'factory' => UserFactory::class
     ],

     "exactly_role" => [
          'title' => 'توسط نقش مشخص',
          'description' => 'تایید کننده این درخواست تمامی کاربرانی می‌باشند که نقش مشخص شده را دارند',
          'factory' => RoleFactory::class
     ],

     "selected_user_from_role" => [
          'title' => 'انتخاب داینامیک از بین نقش مشخص شده ',
          'description' => 'تایید کننده این درخواست توسط تصمیم گیرنده قبلی و از بین کاربرانی که نقش تعیین شده را دارند به صورت داینامیک انتخاب خواهد شد',
          'factory' => SelectedUserRoleFactory::class
     ],

     // "selected_user_from_role" => [
     //      'title' => 'توسط تأیید کننده قبلی (از بین کاربران دارای نقش مشخص) ',
     //      'description' => 'تایید کننده این درخواست توسط تایید کننده قبلی و از بین کاربرانی که نقش انتخاب شده را دارند ، مشخص میشود',
     //      'factory' => null
     // ],

     // "selected_all_user" => [
     //      'title' => 'توسط تأیید کننده قبلی (از بین همه کاربران) ',
     //      'description' => 'تایید کننده این درخواست توسط تایید کننده قبلی و از بین همه کاربران مشخص میشود',
     //      'factory' => null
     // ],
];
