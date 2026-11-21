<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ArticleSchedulingAndPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduled_articles_stay_hidden_until_their_time(): void
    {
        $scheduled = Article::factory()->create(['title' => 'مقال مجدول', 'is_published' => true, 'published_at' => now()->addDay()]);
        Article::factory()->create(['title' => 'مقال منشور', 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get(route('articles.index'))->assertSee('مقال منشور')->assertDontSee('مقال مجدول');
        $this->get(route('articles.show', $scheduled->slug))->assertNotFound();
        $this->get(route('sitemap'))->assertDontSee($scheduled->slug);

        $this->travel(2)->days();

        $this->get(route('articles.show', $scheduled->slug))->assertOk();
    }

    public function test_schedule_time_is_entered_in_the_display_timezone(): void
    {
        config(['app.display_timezone' => 'Asia/Riyadh']);
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $article = Article::factory()->create();

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'category' => $article->category,
            'excerpt' => $article->excerpt,
            'content' => $article->content,
            'is_published' => 1,
            'published_at' => '2030-01-01T10:00',
        ])->assertSessionHasNoErrors();

        // The field is Riyadh time: 10:00 there is 07:00 UTC.
        $this->assertTrue($article->fresh()->published_at->equalTo(\Illuminate\Support\Carbon::parse('2030-01-01 07:00', 'UTC')));
    }

    public function test_drafts_can_be_previewed_only_through_a_signed_link(): void
    {
        $draft = Article::factory()->create(['title' => 'مسودة سرية', 'is_published' => false, 'published_at' => null, 'views_count' => 0]);

        $this->get(route('articles.show', $draft->slug))->assertNotFound();
        $this->get(route('articles.preview', $draft))->assertForbidden();

        $this->get(URL::temporarySignedRoute('articles.preview', now()->addHour(), ['article' => $draft]))
            ->assertOk()
            ->assertSee('مسودة سرية')
            ->assertSee('noindex, nofollow', false)
            ->assertSee('معاينة خاصة');

        $this->assertSame(0, $draft->fresh()->views_count);
    }

    public function test_admin_edit_page_offers_preview_link_for_drafts(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $draft = Article::factory()->create(['is_published' => false]);

        $this->actingAs($admin)->get(route('admin.articles.edit', $draft))
            ->assertOk()
            ->assertSee('/articles/preview/'.$draft->id.'?expires=', false);
    }
}
