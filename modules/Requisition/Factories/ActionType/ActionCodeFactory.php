<?php

namespace Modules\Requisition\Factories\ActionType;

use Illuminate\Support\Arr;
use Modules\Requisition\Helpers\ActionTypeConfig;
use Modules\Requisition\Contracts\ActionType\ActionCodeFactory as ActionCodeFactoryInterface;

class ActionCodeFactory
{
     public static function resolve(string $type): ActionCodeFactoryInterface
     {
          if (!ActionTypeConfig::has($type)) {
               throw new \InvalidArgumentException("Unsupported type: {$type}");
          }

          $factoryName = ActionTypeConfig::getFactory($type);

          if (is_null($factoryName)) {
               throw new \RuntimeException("factory class $factoryName must set in config file");
          }

          $actionCodeFactory = app($factoryName);

          if (!$actionCodeFactory instanceof ActionCodeFactoryInterface) {
               throw new \RuntimeException("Class $factoryName must implement actionCodeFactory interface");
          }

          return $actionCodeFactory;
     }
}
