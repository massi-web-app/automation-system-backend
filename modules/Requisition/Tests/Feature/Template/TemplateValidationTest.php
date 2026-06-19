<?php

namespace Modules\Requisition\Tests\Feature\Template;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Requisition\Tests\Feature\Template\AbstractTemplateCase;

class TemplateValidationTest extends AbstractTemplateCase
{
    use RefreshDatabase;

    public function test_title_is_required_on_store()
    {
        $response = $this->storeRoute(['title' => null]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_title_must_not_exceed_255_characters_on_store()
    {
        $response = $this->storeRoute(['title' => str()->random(256)]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_title_must_be_unique_on_store()
    {
        $template = $this->createTemplateWithType();

        $response = $this->storeRoute($template->only('title'));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_requisition_type_id_is_required_on_store()
    {
        $response = $this->storeRoute(['requisition_type_id' => null]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['requisition_type_id']);
    }

    public function test_requisition_type_id_must_be_exists_on_store()
    {
        $response = $this->storeRoute(['requisition_type_id' => 999]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['requisition_type_id']);
    }

    public function test_description_must_not_exceed_255_characters_on_store()
    {
        $response = $this->storeRoute(['description' => str()->random(256)]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['description']);
    }

    public function test_is_active_must_be_boolean_on_store()
    {
        $response = $this->storeRoute(['is_active' => fake()->boolean()]);

        $response->assertUnprocessable()
            ->assertJsonMissingValidationErrors(['is_active']);
    }

    public function test_title_must_be_unique_on_update()
    {
        $templateOld = $this->createTemplateWithType();

        $templateNew = $this->createTemplateWithType();

        $response = $this->updateRoute($templateOld, $templateNew->only('title'));

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_title_can_remain_same_on_update()
    {
        $template = $this->createTemplate();

        $response = $this->updateRoute($template, $template->only('title'));

        $response->assertOk();
    }

    public function test_requisition_type_id_must_be_exists_on_update()
    {
        $template = $this->createTemplate();

        $response = $this->updateRoute($template, ['requisition_type_id' => 999]);
        
        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['requisition_type_id']);
    }
}
