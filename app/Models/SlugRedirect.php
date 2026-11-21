<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Old public slug of an article or service, kept so renamed pages answer
 * with a 301 to their current URL instead of a 404.
 */
class SlugRedirect extends Model
{
    protected $fillable = ['type', 'old_slug', 'target_id'];

    public static function targetId(string $type, string $slug): ?int
    {
        return static::where('type', $type)->where('old_slug', $slug)->value('target_id');
    }
}
