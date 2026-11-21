<?php

namespace App\Models;

use App\Models\Concerns\Searchable;
use Database\Factories\GalleryItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    /** @use HasFactory<GalleryItemFactory> */
    use HasFactory;

    use Searchable;

    /** @var list<string> */
    protected array $searchable = ['title', 'description', 'category'];

    protected $fillable = [
        'title',
        'category',
        'image_url',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
