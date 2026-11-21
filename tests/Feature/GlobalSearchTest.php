<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_grouped_results_with_admin_links(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $service = Service::factory()->create(['title' => 'برمجة بصمة لكزس']);
        Article::factory()->create(['title' => 'دليل بصمة السيارات']);
        ContactMessage::factory()->create(['name' => 'عميل', 'phone' => '0559876543']);

        $groups = $this->actingAs($admin)->getJson(route('admin.search', ['q' => 'بصمة']))
            ->assertOk()
            ->json('groups');

        $this->assertSame(['الخدمات', 'المقالات'], array_column($groups, 'label'));
        $this->assertSame(route('admin.services.edit', $service), $groups[0]['items'][0]['url']);

        $this->actingAs($admin)->getJson(route('admin.search', ['q' => '0559876543']))
            ->assertJsonPath('groups.0.label', 'الطلبات والرسائل');
    }

    public function test_short_queries_return_nothing_and_managers_do_not_get_users(): void
    {
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true, 'name' => 'مشرف البحث']);

        $this->actingAs($manager)->getJson(route('admin.search', ['q' => 'م']))->assertExactJson(['groups' => []]);
        $this->actingAs($manager)->getJson(route('admin.search', ['q' => 'مشرف البحث']))->assertJsonMissing(['label' => 'المستخدمون']);
    }

    public function test_palette_is_rendered_with_permission_aware_pages(): void
    {
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->actingAs($manager)->get(route('admin.dashboard'))
            ->assertSee('commandPalette', false)
            ->assertDontSee('سجل النشاطات');
    }

    public function test_guests_cannot_search(): void
    {
        $this->getJson(route('admin.search', ['q' => 'test']))->assertUnauthorized();
    }
}
