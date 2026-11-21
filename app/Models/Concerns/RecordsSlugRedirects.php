<?php

namespace App\Models\Concerns;

use App\Models\SlugRedirect;

/**
 * Remember a model's previous slug whenever it changes (see SlugRedirect).
 *
 * @property string $slug
 */
trait RecordsSlugRedirects
{
    abstract public static function slugRedirectType(): string;

    protected static function bootRecordsSlugRedirects(): void
    {
        static::updated(function (self $model) {
            if (! $model->wasChanged('slug')) {
                return;
            }

            $type = static::slugRedirectType();
            $oldSlug = (string) $model->getOriginal('slug');

            // The new slug is live again: it must not redirect anywhere.
            SlugRedirect::where('type', $type)->where('old_slug', $model->slug)->delete();

            if ($oldSlug !== '') {
                SlugRedirect::updateOrCreate(['type' => $type, 'old_slug' => $oldSlug], ['target_id' => $model->getKey()]);
            }
        });

        static::deleted(function (self $model) {
            SlugRedirect::where('type', static::slugRedirectType())->where('target_id', $model->getKey())->delete();
        });
    }
}
