<?php

use Modules\Requisition\Factories\ActionType\Concrete\ApproveFactory;
use Modules\Requisition\Factories\ActionType\Concrete\RejectFactory;
use Modules\Requisition\Factories\ActionType\Concrete\ReturnFactory;
use Modules\Requisition\Factories\ActionType\Concrete\ReturnToRequesterFactory;
use Modules\Requisition\Factories\ActionType\Concrete\TerminateFactory;

return [

     "approve" => [
          'title' => 'تایید',
          'factory' => ApproveFactory::class
     ],

     "reject" => [
          'title' => 'رد',
          'factory' => RejectFactory::class
     ],

     "return" => [
          'title' => 'برگشت',
          'factory' => ReturnFactory::class
     ],

     "return_to_requester" => [
          'title' => 'برگشت به درخواست دهنده',
          'factory' => ReturnToRequesterFactory::class
     ],

     "terminate" => [
          'title' => 'مختومه',
          'factory' => TerminateFactory::class
     ],
];
