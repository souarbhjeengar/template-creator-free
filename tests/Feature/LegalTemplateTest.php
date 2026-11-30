<?php

namespace Tests\Feature;

use App\Models\LegalTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_seed_and_retrieve_legal_templates(): void
    {
        $this->seed();

        $this->assertDatabaseHas('legal_templates', [
            'code' => 'DEMO_LEGAL_NOTICE_EN',
            'is_hindi' => false,
        ]);

        $this->assertDatabaseHas('legal_templates', [
            'code' => 'DEMO_LEGAL_NOTICE_HI',
            'is_hindi' => true,
        ]);
    }

    public function test_renders_english_template_with_sample_data(): void
    {
        $template = LegalTemplate::create([
            'name' => 'Test Notice',
            'code' => 'TEST_EN',
            'subject' => 'Notice for {{account_number}}',
            'body' => '<p>Dear {{name}}, your balance is Rs. {{outstanding_amount}}/-</p>',
            'is_active' => true,
            'is_hindi' => false,
        ]);

        $subject = $template->renderSubject();
        $this->assertStringContainsString('40883047988', $subject);
        $this->assertStringNotContainsString('{{account_number}}', $subject);

        $body = $template->renderBody();
        $this->assertStringContainsString('Rakesh Kumar Sharma', $body);
        $this->assertStringContainsString('3,45,200.00', $body);
    }

    public function test_renders_hindi_template_with_krutidev_and_remington(): void
    {
        $template = LegalTemplate::create([
            'name' => 'Hindi Notice',
            'code' => 'TEST_HI',
            'subject' => 'lwpuk [kkrk la[;k {{account_number}}',
            'body' => '<p>lsok esa {{name}} cdk;k jkf\'k :- {{outstanding_amount}}/-</p>',
            'is_active' => true,
            'is_hindi' => true,
        ]);

        $body = $template->renderBody();
        // The numbers should be retained cleanly and Remington artifacts cleaned
        $this->assertStringContainsString('3,45,200.00', $body);
    }

    public function test_clean_numbers_and_remington(): void
    {
        // 15ए000 -> 15,000
        $input = 'राशि 15ए000ण्00 देय';
        $cleaned = LegalTemplate::cleanNumbersAndRemington($input);
        $this->assertStringContainsString('15,000.00', $cleaned);

        // Devanagari numerals to English digits
        $devInput = 'खाता संख्या ४०८८३०४७९८८';
        $cleanedDev = LegalTemplate::cleanNumbersAndRemington($devInput);
        $this->assertStringContainsString('40883047988', $cleanedDev);
    }

    public function test_can_render_template_to_pdf(): void
    {
        $template = LegalTemplate::create([
            'name' => 'PDF Test Notice',
            'code' => 'TEST_PDF',
            'subject' => 'Notice for {{name}}',
            'body' => '<p>Dear {{name}}, Account: {{account_number}}</p>',
            'is_active' => true,
            'is_hindi' => false,
        ]);

        $service = app(\App\Services\PdfRenderingService::class);
        $response = $service->renderTemplatePdf($template);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
        $this->assertNotEmpty($response->getContent());
        // PDF binary header starts with %PDF
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }
}
