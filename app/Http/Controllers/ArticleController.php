<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Setting;
use App\Models\SlugRedirect;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::published()
            ->orderBy('published_at', 'desc')
            ->orderBy('id', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('q')) {
            $search = '%'.$request->input('q').'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('excerpt', 'like', $search)
                    ->orWhere('content', 'like', $search);
            });
        }

        $articles = $query->paginate(9)->withQueryString();
        $categories = Article::published()->whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category');
        $settings = Setting::allCached();

        return view('articles.index', compact('articles', 'categories', 'settings'));
    }

    public function show(Request $request, string $slug): View|RedirectResponse
    {
        $article = Article::published()->where('slug', $slug)->first();

        if (! $article) {
            $renamed = Article::published()->find(SlugRedirect::targetId('article', $slug));
            abort_unless($renamed, 404);

            return redirect()->route('articles.show', $renamed->slug, 301);
        }

        $this->countView($request, $article);

        // Related articles
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->take(3)
            ->get();

        if ($relatedArticles->count() < 3) {
            $extra = Article::published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->take(3 - $relatedArticles->count())
                ->get();
            $relatedArticles = $relatedArticles->concat($extra);
        }

        $settings = Setting::allCached();

        return view('articles.show', compact('article', 'relatedArticles', 'settings'));
    }

    /**
     * Preview of a draft or scheduled article through a signed, expiring link
     * created in the admin panel. Not counted as a view and not indexed.
     */
    public function preview(Article $article): View
    {
        $settings = Setting::allCached();
        $relatedArticles = collect();
        $isPreview = true;

        return view('articles.show', compact('article', 'relatedArticles', 'settings', 'isPreview'));
    }

    /**
     * Count one view per visitor session; reloads, and crawlers and link previews, don't inflate the number.
     */
    private function countView(Request $request, Article $article): void
    {
        if (preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp/i', (string) $request->userAgent())) {
            return;
        }

        $viewed = $request->session()->get('viewed_articles', []);

        if (in_array($article->id, $viewed, true)) {
            return;
        }

        $article->increment('views_count');
        $request->session()->put('viewed_articles', [...$viewed, $article->id]);
    }
}
