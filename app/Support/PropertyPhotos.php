<?php

namespace App\Support;

use App\Models\Property;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class PropertyPhotos
{
    /** Save uploaded photos after the property's existing ones. */
    public static function add(Property $property, mixed $files): void
    {
        $next = (int) $property->images()->max('sort_order') + 1;

        foreach (Arr::wrap($files) as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $property->images()->create([
                'path' => $file->store("properties/{$property->id}", 'public'),
                'sort_order' => $next++,
            ]);
        }
    }

    /** Delete the given image ids (only ones that belong to this property). */
    public static function remove(Property $property, mixed $ids): void
    {
        $ids = array_filter(Arr::wrap($ids), 'is_numeric');
        if (! $ids) {
            return;
        }

        $images = $property->images()->whereIn('id', array_map('intval', $ids))->get();

        foreach ($images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
    }

    /** Move one image to the front so it becomes the cover. */
    public static function makeCover(Property $property, int $imageId): void
    {
        $images = $property->images()->get();

        if (! $images->contains('id', $imageId)) {
            return;
        }

        $order = 1;
        foreach ($images as $image) {
            $image->update(['sort_order' => $image->id === $imageId ? 0 : $order++]);
        }
    }

    public static function removeAll(Property $property): void
    {
        Storage::disk('public')->deleteDirectory("properties/{$property->id}");
    }
}
