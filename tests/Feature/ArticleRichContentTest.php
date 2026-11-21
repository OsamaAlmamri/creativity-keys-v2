<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleRichContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $content): array
    {
        return [
            'title' => 'مقال منسق',
            'category' => 'نصائح أمنية',
            'excerpt' => 'ملخص',
            'content' => $content,
            'is_published' => 1,
        ];
    }

    public function test_rich_content_is_sanitised_on_save_and_rendered_as_html(): void
    {
        $this->actingAs($this->admin)->post(route('admin.articles.store'), $this->payload(
            '<h2>خطوات الأمان</h2><ul><li>أولاً</li></ul><script>alert(1)</script><p onclick="x()">نص</p>'
        ))->assertSessionHasNoErrors();

        $article = Article::firstOrFail();
        $this->assertStringNotContainsString('<script', $article->content);
        $this->assertStringNotContainsString('onclick', $article->content);

        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('<h2>خطوات الأمان</h2>', false)
            ->assertSee('<ul><li>أولاً</li></ul>', false)
            ->assertDontSee('alert(1)', false);
    }

    public function test_empty_editor_content_is_rejected(): void
    {
        $this->actingAs($this->admin)->post(route('admin.articles.store'), $this->payload('<p></p>'))
            ->assertSessionHasErrors(['content' => 'نص ومحتوى المقال مطلوب']);
    }

    public function test_legacy_plain_text_articles_still_render_as_paragraphs(): void
    {
        $article = Article::factory()->create([
            'content' => "الفقرة الأولى\n\nالفقرة <b>الثانية</b> مع وسم",
            'is_published' => true,
            'published_at' => now(),
        ]);

        // Contains a real tag, so it is treated as HTML and sanitised (the <b> survives).
        $this->get(route('articles.show', $article->slug))->assertSee('<b>الثانية</b>', false);

        $plain = Article::factory()->create(['content' => "سطر أول\nسطر ثانٍ", 'is_published' => true, 'published_at' => now()]);
        $this->get(route('articles.show', $plain->slug))->assertSee('<p>سطر أول<br>', false);
    }
}
