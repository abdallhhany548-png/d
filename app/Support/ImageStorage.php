<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageStorage
{
    /**
     * Works out the image path to save, based on the request:
     * a new upload replaces the old file, "remove_image" clears it, otherwise the old path is kept.
     */
    public static function sync(Request $request, ?string $old, string $directory): ?string
    {
        if ($request->hasFile('image')) {
            self::delete($old);

            return $request->file('image')->store($directory, 'public');
        }

        if ($request->boolean('remove_image')) {
            self::delete($old);

            return null;
        }

        return $old;
    }

    /** Deletes an uploaded file. Files that ship with the project (images/...) are never touched. */
    public static function delete(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
