<?php

namespace Modules\Requisition\Tests\Feature\RequisitionStep;

use Illuminate\Support\Arr;
use Illuminate\Testing\Fluent\AssertableJson;
use Modules\Requisition\Models\RequisitionStep;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RequisitionStepCrudTest extends RequisitionStepTestCase
{
    use RefreshDatabase;

    public function test_user_can_read_requisition_steps()
    {
        $countRecords = $this->createRequisitionStepForStrategy(
            rand(1, $this->getStrategyCount())
        );

        $response = $this->indexRoute();

        $response->assertOk();

        $response->assertJsonCount($countRecords, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'approver_type', 'assignment_strategy', 'approver'],
            ],
        ]);
    }
}
