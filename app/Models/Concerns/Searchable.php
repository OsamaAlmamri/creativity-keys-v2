<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Simple case-insensitive "contains" search across a model's $searchable columns.
 *
 * @property list<string> $searchable
 */
trait Searchable
{
    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        // No wildcard escaping: SQLite (local/tests) and MySQL treat LIKE escapes differently,
        // and a stray % or _ in an admin search is harmless.
        $like = '%'.$term.'%';

        return $query->where(function (Builder $where) use ($like) {
            foreach ($this->searchable as $column) {
                $where->orWhere($column, 'like', $like);
            }
        });
    }
}
