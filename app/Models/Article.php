<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use App\Models\Concerns\RecordsSlugRedirects;
use App\Models\Concerns\Searchable;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    use LogsActivity;
    use RecordsSlugRedirects, Searchable;

    /** @var list<string> */
    protected array $searchable = ['title', 'excerpt', 'slug'];

    public static function slugRedirectType(): string
    {
        return 'article';
    }

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image_url',
        'excerpt',
        'meta_title',
        'meta_description',
        'content',
        'read_time',
        'views_count',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    /**
     * Articles visible on the public site: published, and (if scheduled) whose time has come.
     *
     * @param  Builder<self>  $query
     */
    public function scopePublished($query): void
    {
        $query->where('is_published', true)
            ->where(fn ($when) => $when->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function isScheduled(): bool
    {
        return $this->is_published && $this->published_at?->isFuture();
    }

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title).'-'.Str::random(5);
            }
            if ($article->is_published && empty($article->published_at)) {
                $article->published_at = now();
            }
        });
    }
}
