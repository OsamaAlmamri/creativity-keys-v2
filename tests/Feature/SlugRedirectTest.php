<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlugRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_renamed_article_slug_redirects_permanently(): void
    {
        $article = Article::factory()->create(['slug' => 'old-article', 'is_published' => true, 'published_at' => now()->subDay()]);

        $article->update(['slug' => 'new-article']);

        $this->get('/articles/old-article')->assertStatus(301)->assertRedirect(route('articles.show', 'new-article'));
        $this->get('/articles/new-article')->assertOk();
    }

    public function test_renamed_service_slug_redirects_and_chains_collapse(): void
    {
        $service = Service::factory()->create(['slug' => 'first', 'is_active' => true]);

        $service->update(['slug' => 'second']);
        $service->update(['slug' => 'third']);

        $this->get('/services/first')->assertStatus(301)->assertRedirect(route('services.show', 'third'));
        $this->get('/services/second')->assertStatus(301)->assertRedirect(route('services.show', 'third'));
    }

    public function test_reusing_an_old_slug_stops_redirecting_it(): void
    {
        $service = Service::factory()->create(['slug' => 'alpha', 'is_active' => true]);
        $service->update(['slug' => 'beta']);
        $service->update(['slug' => 'alpha']);

        $this->get('/services/alpha')->assertOk();
        $this->get('/services/beta')->assertStatus(301)->assertRedirect(route('services.show', 'alpha'));
    }

    public function test_redirects_to_unpublished_or_deleted_content_return_404(): void
    {
        $article = Article::factory()->create(['slug' => 'draft-old', 'is_published' => false]);
        $article->update(['slug' => 'draft-new']);
        $this->get('/articles/draft-old')->assertNotFound();

        $service = Service::factory()->create(['slug' => 'gone-old', 'is_active' => true]);
        $service->update(['slug' => 'gone-new']);
        $service->delete();
        $this->get('/services/gone-old')->assertNotFound();
        $this->assertDatabaseMissing('slug_redirects', ['old_slug' => 'gone-old']);
    }
}
