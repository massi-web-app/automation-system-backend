<?php

namespace Modules\SimCharge\Services\Combination;

use Illuminate\Support\Collection;
use Modules\SimCharge\DTOs\CombinationResultDTO;
use Modules\SimCharge\Contracts\ChargeCombination;

class GreedyCombinationService implements ChargeCombination
{

     /**
      * Finds the best combination of items that reaches or gets closest to the target amount.
      *
      * @param  Collection<int, int>  $items   Key = item amount, Value = available count - [5000 => 3 , ...]
      * @param  int                   $target  The target amount to reach
      * @return CombinationResultDTO
      */
     public function findClosest(Collection $items, int $targetAmount): CombinationResultDTO
     {

          if ($items->isEmpty() || $targetAmount <= 0) {
               return new CombinationResultDTO([], 0);
          }

          $sortedItems = $this->sortItemsDescending($items);

          return $this->buildBestCombination($sortedItems, $targetAmount);
     }

     /**
      *   Sorts items by their amount in descending order
      *   @param Collection<int, int> $items
      *   @return  Collection<int, int> 
      */
     private function sortItemsDescending(Collection $items): Collection
     {
          return $items->sortKeysDesc();
     }

     /**
      * Builds the best combination using a greedy approach.
      *
      * @param  Collection<int, int>  $items
      * @param  int                   $target
      * @return CombinationResultDTO
      */

     private function buildBestCombination(Collection $items, int $target): CombinationResultDTO
     {
          $combination = [];
          $total = 0;

          foreach ($items as $amount => $count) {

               if ($target <= 0) break;

               $maxPossible = intdiv($target, $amount);
               $quantity = min($maxPossible, $count);

               if ($quantity <= 0) continue;

               $combination[$amount] = $quantity;
               $used = $amount * $quantity;

               $total += $used;
               $target -= $used;
          }

          return new CombinationResultDTO(
               $combination,
               $total
          );
     }
}
