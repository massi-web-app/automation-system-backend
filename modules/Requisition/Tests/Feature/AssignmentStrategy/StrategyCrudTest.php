<?php

namespace Modules\Requisition\Tests\Feature\AssignmentStrategy;

use Illuminate\Support\Arr;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StrategyCrudTest extends AssignmentStrategyCase
{
    use RefreshDatabase;

    public function test_user_can_read_assignment_strategies()
    {
        $count = $this->getStrategyCount();

        $response = $this->indexRoute();
        $response->assertOk()
            ->assertJsonCount($count, 'data');

        $randomItem = rand(1, $count);
        $strategy = $this->findStrategy($randomItem);

        $dataItem = "data." . $randomItem - 1;

        $response->assertJson(
            fn(AssertableJson $json)  =>
            $json->has(
                $dataItem,
                fn($json): AssertableJson =>
                $json->where('id', $strategy->id)
                    ->where('code', $strategy->code)
                    ->where('title', $strategy->title)
                    ->where('description', $strategy->description)
            )->etc()
        );
    }

    public function test_user_can_read_approvers_by_strategy()
    {
        $strategy = $this->getRandomStrategy();

        $response = $this->indexApprover($strategy->id);

        $response->assertOk();

        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name'],
            ],
        ]);
    }
}
