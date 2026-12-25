<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Gives a model an `image_url` attribute.
 *
 * - no image            -> shared placeholder
 * - "images/..." paths  -> files that ship with the project (public/images)
 * - anything else       -> uploaded files (storage/app/public, linked via `php artisan storage:link`)
 */
trait HasImage
{
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            $path = $this->image;

            if (! $path) {
                return asset('images/placeholder.svg');
            }

            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
        });
    }
}
