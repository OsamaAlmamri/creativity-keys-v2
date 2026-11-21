<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleSeoFieldsTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_meta_fields_are_saved_and_used_on_the_public_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $article = Article::factory()->create(['is_published' => true, 'published_at' => now()]);

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'category' => $article->category,
            'excerpt' => $article->excerpt,
            'content' => $article->content,
            'is_published' => 1,
            'meta_title' => 'عنوان مخصص لمحركات البحث',
            'meta_description' => 'وصف مخصص يظهر في نتائج جوجل',
        ])->assertSessionHasNoErrors();

        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('<title>عنوان مخصص لمحركات البحث', false)
            ->assertSee('وصف مخصص يظهر في نتائج جوجل');
    }

    public function test_public_page_falls_back_to_title_and_excerpt(): void
    {
        $article = Article::factory()->create([
            'title' => 'عنوان المقال الأصلي',
            'excerpt' => 'ملخص المقال',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get(route('articles.show', $article->slug))
            ->assertSee('<title>عنوان المقال الأصلي', false)
            ->assertSee('ملخص المقال');
    }
}
