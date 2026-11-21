<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    use Searchable;

    /** @var list<string> */
    protected array $searchable = ['title', 'excerpt', 'slug'];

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
