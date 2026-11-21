<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Services\ImageUploadService;
use App\Support\ArticleContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(Request $request): View
    {
        $articles = Article::query()
            ->search($request->query('q'))
            ->when($request->query('status') === 'published', fn ($query) => $query->where('is_published', true))
            ->when($request->query('status') === 'draft', fn ($query) => $query->where('is_published', false))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->query('category')))
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $categories = Article::select('category')->distinct()->pluck('category');

        return view('admin.articles.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        $existingCategories = Article::select('category')->distinct()->pluck('category');

        return view('admin.articles.create', compact('existingCategories'));
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imageUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $imageUrl = $this->images->store($request->file('image_file'), 'articles');
        }

        $isPublished = $request->boolean('is_published', true);

        Article::create([
            'title' => $validated['title'],
            'slug' => ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']).'-'.Str::random(5),
            'category' => $validated['category'],
            'image_url' => $imageUrl ?? 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80',
            'excerpt' => $validated['excerpt'],
            'content' => ArticleContent::sanitize($validated['content']),
            'read_time' => $validated['read_time'] ?? '3 دقائق قراءة',
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $isPublished,
            'published_at' => $this->publishedAt($validated) ?? ($isPublished ? now() : null),
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'تم إنشاء ونشر المقال بنجاح.');
    }

    public function edit(Article $article): View
    {
        $existingCategories = Article::select('category')->distinct()->pluck('category');

        return view('admin.articles.edit', compact('article', 'existingCategories'));
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('image_file')) {
            $article->image_url = $this->images->replace($article->image_url, $request->file('image_file'), 'articles');
        } elseif (! empty($validated['image_url']) && $validated['image_url'] !== $article->image_url) {
            $this->images->delete($article->image_url);
            $article->image_url = $validated['image_url'];
        }

        $isPublished = $request->boolean('is_published');

        $article->title = $validated['title'];
        if (! empty($validated['slug'])) {
            $article->slug = Str::slug($validated['slug']);
        }
        $article->category = $validated['category'];
        $article->excerpt = $validated['excerpt'];
        $article->content = ArticleContent::sanitize($validated['content']);
        $article->read_time = $validated['read_time'] ?? $article->read_time;
        $article->meta_title = $validated['meta_title'] ?? null;
        $article->meta_description = $validated['meta_description'] ?? null;

        if ($publishedAt = $this->publishedAt($validated)) {
            $article->published_at = $publishedAt;
        } elseif ($isPublished && ! $article->is_published) {
            $article->published_at = now();
        }
        $article->is_published = $isPublished;
        $article->save();

        return redirect()->route('admin.articles.index')->with('success', 'تم تحديث المقال بنجاح.');
    }

    public function toggle(Article $article): JsonResponse|RedirectResponse
    {
        $article->is_published = ! $article->is_published;
        if ($article->is_published && empty($article->published_at)) {
            $article->published_at = now();
        }
        $article->save();

        $msg = $article->is_published ? 'تم نشر المقال في الموقع للزوار.' : 'تم تحويل المقال إلى مسودة مخفية.';

        return $this->toggleResponse($article->is_published, $msg);
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        $article->delete();
        $this->images->delete($article->image_url);

        return redirect()->route('admin.articles.index')->with('success', 'تم حذف المقال بنجاح.');
    }

    /**
     * The scheduling field is entered in the admins' timezone; store it in the app timezone.
     *
     * @param  array<string, mixed>  $validated
     */
    private function publishedAt(array $validated): ?Carbon
    {
        if (empty($validated['published_at'])) {
            return null;
        }

        return Carbon::parse($validated['published_at'], config('app.display_timezone'))->setTimezone(config('app.timezone'));
    }
}
