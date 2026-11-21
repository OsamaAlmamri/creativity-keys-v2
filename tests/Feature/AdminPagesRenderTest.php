<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Smoke test: every admin page renders with real data, without errors,
 * on top of the shared component layout.
 */
class AdminPagesRenderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: array<string, string>}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['admin.dashboard', []],
            'services index' => ['admin.services.index', []],
            'services create' => ['admin.services.create', []],
            'services edit' => ['admin.services.edit', ['service' => 'service']],
            'categories' => ['admin.service-categories.index', []],
            'articles index' => ['admin.articles.index', []],
            'articles index filtered' => ['admin.articles.index', ['status' => 'draft']],
            'articles create' => ['admin.articles.create', []],
            'articles edit' => ['admin.articles.edit', ['article' => 'article']],
            'gallery' => ['admin.gallery.index', []],
            'reviews' => ['admin.reviews.index', []],
            'messages index' => ['admin.messages.index', []],
            'messages show' => ['admin.messages.show', ['message' => 'message']],
            'settings' => ['admin.settings.index', []],
            'settings seo tab' => ['admin.settings.index', ['tab' => 'seo']],
            'theme' => ['admin.theme.index', []],
            'users' => ['admin.users.index', []],
            'system' => ['admin.system.index', []],
            'profile' => ['admin.profile.edit', []],
            'activity log' => ['admin.activity.index', []],
        ];
    }

    /**
     * @param  array<string, string>  $parameters  values of 'service'|'article'|'message' are replaced by model ids
     */
    #[DataProvider('adminPages')]
    public function test_admin_page_renders(string $routeName, array $parameters): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $models = [
            'service' => Service::factory()->create(['category_id' => ServiceCategory::factory()->create()->id]),
            'article' => Article::factory()->create(),
            'message' => ContactMessage::factory()->create(),
        ];
        GalleryItem::factory()->create();
        Review::factory()->create();

        $parameters = array_map(fn (string $value) => isset($models[$value]) ? $models[$value]->getKey() : $value, $parameters);

        $this->actingAs($admin)
            ->get(route($routeName, $parameters))
            ->assertOk()
            ->assertSee('id="admin-main"', false);
    }
}
