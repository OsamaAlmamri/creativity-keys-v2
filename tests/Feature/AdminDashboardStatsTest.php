<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_aggregates_and_daily_chart(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        ContactMessage::factory()->create(['is_read' => false, 'is_emergency' => true, 'created_at' => now()]);
        ContactMessage::factory()->create(['is_read' => true, 'is_emergency' => true, 'created_at' => now()->subDays(3)]);
        ContactMessage::factory()->create(['is_read' => false, 'is_emergency' => false, 'created_at' => now()->subDays(40)]);

        Review::factory()->create(['is_approved' => true, 'rating' => 5]);
        Review::factory()->create(['is_approved' => true, 'rating' => 4]);
        Review::factory()->create(['is_approved' => false, 'rating' => 1]);

        Article::factory()->create(['title' => 'الأكثر قراءة', 'is_published' => true, 'published_at' => now()->subDay(), 'views_count' => 900]);
        Article::factory()->create(['is_published' => true, 'published_at' => now()->addDay()]);
        Article::factory()->create(['is_published' => false, 'published_at' => null]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $response->assertViewHas('stats', fn (array $stats) => $stats['messages_count'] === 3
            && $stats['unread_messages'] === 2
            && $stats['emergency_messages'] === 1
            && $stats['pending_reviews'] === 1
            && $stats['average_rating'] === 4.5
            && $stats['articles_live'] === 1
            && $stats['articles_scheduled'] === 1
            && $stats['articles_drafts'] === 1);

        // 30 days, only the 2 recent messages counted.
        $response->assertViewHas('messagesPerDay', fn ($days) => $days->count() === 30 && $days->sum('count') === 2);
        $response->assertSee('الأكثر قراءة')->assertSee('عرض البيانات كجدول');
    }

    public function test_recent_activity_is_shown_to_admins_only(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);
        $this->actingAs($admin);
        Article::factory()->create(['title' => 'مقال في السجل']);

        $this->get(route('admin.dashboard'))->assertSee('آخر النشاطات')->assertSee('مقال في السجل');
        $this->actingAs($manager)->get(route('admin.dashboard'))->assertDontSee('آخر النشاطات');
    }

    public function test_requests_trend_compares_with_the_previous_30_days(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        ContactMessage::factory()->count(3)->create(['created_at' => now()->subDays(5)]);
        ContactMessage::factory()->count(2)->create(['created_at' => now()->subDays(40)]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertViewHas('stats', fn (array $stats) => $stats['messages_last_30'] === 3 && $stats['messages_trend'] === 50)
            ->assertSee('زيادة 50%');
    }
}
