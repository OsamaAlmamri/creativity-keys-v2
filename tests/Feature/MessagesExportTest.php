<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MessagesExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_streams_filtered_messages_as_excel_friendly_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        ContactMessage::factory()->create(['name' => 'عميل طوارئ', 'is_emergency' => true, 'message' => '=HYPERLINK("http://evil")']);
        ContactMessage::factory()->create(['name' => 'عميل عادي', 'is_emergency' => false]);

        $response = $this->actingAs($admin)->get(route('admin.messages.export', ['filter' => 'emergency']));

        $response->assertOk()->assertDownload();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('عميل طوارئ', $csv);
        $this->assertStringNotContainsString('عميل عادي', $csv);
        // Formulas from visitor input are neutralised.
        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }

    public function test_guests_cannot_export(): void
    {
        $this->get(route('admin.messages.export'))->assertRedirect(route('admin.login'));
    }
}
