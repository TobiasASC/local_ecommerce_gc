<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaStorage
{
    public static function store(UploadedFile $file, string $folder = 'img/productos'): ?string
    {
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $folder = self::normalizeFolder($folder);
        $destination = public_path($folder);
        if (! is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        return $folder . '/' . $filename;
    }

    public static function delete(?string $path): void
    {
        if (empty($path) || self::isRemoteUrl($path)) {
            return;
        }

        $fullPath = public_path($path);
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    public static function resolveUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        return self::isRemoteUrl($path) ? $path : asset($path);
    }

    public static function isRemoteUrl(?string $path): bool
    {
        return is_string($path) && filter_var($path, FILTER_VALIDATE_URL) !== false;
    }

    private static function normalizeFolder(string $folder): string
    {
        return str_replace('\\', '/', trim($folder, '/'));
    }
}
