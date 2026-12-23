<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorageService
{
    public static function store(UploadedFile $file, string $directory = 'uploads'): string
    {
        $path = $file->store($directory, 'public');
        return 'storage/' . $path;
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'storage/')) {
            $relative = str_replace('storage/', '', $path);
            if (Storage::disk('public')->exists($relative)) {
                Storage::disk('public')->delete($relative);
            }
        }
    }
}
