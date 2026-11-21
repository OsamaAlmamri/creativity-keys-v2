<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RiyadhTimezoneMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_app_runs_in_riyadh_time(): void
    {
        $this->assertSame('Asia/Riyadh', config('app.timezone'));
        $this->assertSame('+03:00', now()->format('P'));
    }

    public function test_migration_shifts_existing_timestamps_by_three_hours_and_back(): void
    {
        $message = ContactMessage::factory()->create();
        DB::table('contact_messages')->where('id', $message->id)->update(['created_at' => '2026-01-01 09:00:00', 'updated_at' => null]);

        $migration = require database_path('migrations/2026_11_22_000000_convert_timestamps_to_riyadh_time.php');

        $migration->up();
        $row = DB::table('contact_messages')->find($message->id);
        $this->assertSame('2026-01-01 12:00:00', $row->created_at);
        $this->assertNull($row->updated_at);

        $migration->down();
        $this->assertSame('2026-01-01 09:00:00', DB::table('contact_messages')->find($message->id)->created_at);
    }
}
