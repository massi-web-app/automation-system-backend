<?php

namespace Modules\Requisition\Tests\Feature\Template;

use Illuminate\Foundation\Testing\RefreshDatabase;

class TemplateCrudTest extends AbstractTemplateCase
{
    use RefreshDatabase;

    public function test_user_can_create_template(): void
    {
        $template = $this->makeTemplateWithType();

        $response = $this->storeRoute($template->toArray());

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => ['title', 'description', 'is_active']
            ]);

        $this->assertDatabaseHas('requisition_templates', $template->toArray());
    }

    public function test_user_can_read_a_template()
    {
        $type = $this->createType();

        $template = $this->createTemplate(
            attributes: ['requisition_type_id' => $type->id]
        );

        $response = $this->showRoute($template);

        $outputData = array_merge(
            $template->only(['id', 'title', 'description', 'is_active']),
            ['requisition_type' => $type->only('id', 'title')]
        );

        $response->assertStatus(200)
            ->assertJson([
                'data' => $outputData
            ]);
    }

    public function test_user_can_read_templates()
    {
        $count = 5;

        $this->createTemplateWithType($count);

        $response = $this->indexRoute();

        $response->assertOk();

        $response->assertJsonCount($count, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'description', 'is_active', 'requisition_type'],
            ],
        ]);
    }

    public function test_user_can_read_templates_by_type()
    {
        $count = 5;

        $type = $this->createType();

        $this->createTemplate(
            $count,
            ['requisition_type_id' => $type->id]
        );

        $response = $this->indexByTypeRoute($type->id);

        $response->assertOk();

        $response->assertJsonCount($count, 'data');

        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'description', 'is_active'],
            ],
        ]);
    }

    public function test_user_can_update_template()
    {
        $templateNew = $this->makeTemplateWithType();

        $templateOld = $this->createTemplateWithType();

        $response = $this->updateRoute($templateOld, $templateNew->toArray());
        $response->assertOk();

        $this->assertDatabaseHas('requisition_templates',  $templateNew->toArray());
    }
}