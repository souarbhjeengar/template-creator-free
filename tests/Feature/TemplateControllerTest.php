<?php

namespace Tests\Feature;

use App\Models\LegalTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemplateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_templates_index_page(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Templates/Index')
            ->has('templates.data')
            ->has('placeholders')
            ->has('categorizedPlaceholders')
        );
    }

    public function test_can_create_new_template(): void
    {
        $payload = [
            'name' => 'Custom Recall Notice',
            'code' => 'TPL_CUSTOM_RECALL',
            'subject' => 'Notice for loan account {{account_number}}',
            'body' => '<p>Dear {{name}}, please pay outstanding amount of Rs. {{outstanding_amount}}/-</p>',
            'is_active' => true,
            'is_hindi' => false,
            'footer_type' => 'text',
            'footer_text' => 'Confidential',
        ];

        $response = $this->post('/templates', $payload);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('legal_templates', [
            'name' => 'Custom Recall Notice',
            'code' => 'TPL_CUSTOM_RECALL',
        ]);
    }

    public function test_can_update_existing_template(): void
    {
        $template = LegalTemplate::create([
            'name' => 'Original Name',
            'code' => 'TPL_ORIGINAL',
            'subject' => 'Subject 1',
            'body' => '<p>Original Body</p>',
            'is_active' => true,
            'is_hindi' => false,
        ]);

        $payload = [
            'name' => 'Updated Name',
            'code' => 'TPL_ORIGINAL',
            'subject' => 'Updated Subject',
            'body' => '<p>Updated Body</p>',
            'is_active' => false,
            'is_hindi' => true,
        ];

        $response = $this->post("/templates/{$template->id}", $payload);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('legal_templates', [
            'id' => $template->id,
            'name' => 'Updated Name',
            'is_active' => false,
            'is_hindi' => true,
        ]);
    }

    public function test_can_duplicate_template(): void
    {
        $template = LegalTemplate::create([
            'name' => 'Template to Clone',
            'code' => 'TPL_CLONE_ME',
            'subject' => 'Clone Subject',
            'body' => '<p>Clone Body</p>',
            'is_active' => true,
            'is_hindi' => false,
        ]);

        $response = $this->post("/templates/{$template->id}/duplicate");

        $response->assertRedirect('/');
        $this->assertDatabaseHas('legal_templates', [
            'name' => 'Template to Clone (Copy)',
        ]);
    }

    public function test_can_delete_template(): void
    {
        $template = LegalTemplate::create([
            'name' => 'Template to Delete',
            'code' => 'TPL_DELETE_ME',
            'subject' => 'Delete Subject',
            'body' => '<p>Delete Body</p>',
            'is_active' => true,
            'is_hindi' => false,
        ]);

        $response = $this->delete("/templates/{$template->id}");

        $response->assertRedirect('/');
        $this->assertDatabaseMissing('legal_templates', [
            'id' => $template->id,
        ]);
    }

    public function test_can_preview_template_pdf(): void
    {
        $template = LegalTemplate::create([
            'name' => 'Preview Test',
            'code' => 'TPL_PREVIEW',
            'subject' => 'Notice for {{name}}',
            'body' => '<p>Testing PDF generation for account {{account_number}}</p>',
            'is_active' => true,
            'is_hindi' => false,
        ]);

        $response = $this->get("/templates/{$template->id}/preview");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
