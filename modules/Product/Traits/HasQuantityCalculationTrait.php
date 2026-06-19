<?php

namespace Modules\Product\Traits;

trait HasQuantityCalculationTrait
{

    public function calculateQuantity($amount, $operation = '-', $field = 'total_quantity'): void
    {
        if (!array_key_exists($field, $this->attributes)) {
            throw new \Exception("Field {$field} does not exist in model");
        }

        $currentValue = $this->{$field} ?? 0;
        switch ($operation) {
            case '+':
                $this->{$field} = $currentValue + $amount;
                break;
            case '-':
                $this->{$field} = $currentValue - $amount;
                break;
            case '*':
                $this->{$field} = $currentValue * $amount;
                break;
            case '/':
                if ($amount == 0) {
                    throw new \Exception("Division by zero");
                }
                $this->{$field} = $currentValue / $amount;
                break;
            default:
                throw new \Exception("Invalid operation: {$operation}");
        }

        $this->save();
    }

    /**
     * @throws \Exception
     */
    public function increaseQuantity($amount, $field = 'total_quantity'): void
    {
        $this->calculateQuantity($amount, '+', $field);
    }


    /**
     * @throws \Exception
     */
    public function decreaseQuantity($quantity, $field = 'total_quantity'): void
    {
        $this->calculateQuantity($quantity, '-', $field);
    }


}
