<?php

namespace Modules\Requisition\Factories\AssignmentStrategy;

use Illuminate\Support\Arr;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyFactory as StrategyFactoryInterface;
use Modules\Requisition\Helpers\AssignmentStrategyConfig;

class StrategyFactory
{
     public static function resolve(string $type): StrategyFactoryInterface
     {
          if (!AssignmentStrategyConfig::has($type)) {
               throw new \InvalidArgumentException("Unsupported type: {$type}");
          }

          $factoryName = AssignmentStrategyConfig::getFactory($type);

          if (is_null($factoryName)) {
               throw new \RuntimeException("factory class $factoryName must set in config file");
          }

          $strategyFactory = app($factoryName);

          if (!$strategyFactory instanceof StrategyFactoryInterface) {
               throw new \RuntimeException("Class $factoryName must implement StrategyFactoryInterface");
          }

          return $strategyFactory;
     }
}
