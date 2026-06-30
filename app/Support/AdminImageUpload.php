<?php

namespace App\Support;

use App\Models\PsfmMediaAsset;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminImageUpload
{
    public static function store(UploadedFile $image, string $directory, string $nameSeed = 'image', int $quality = 75): string
    {
        $directory = trim($directory, '/');
        $targetPath = base_path($directory);

        if (!File::isDirectory($targetPath)) {
            File::makeDirectory($targetPath, 0755, true);
        }

        $existingFilename = self::existingSameDirectoryFilename($image, $directory);

        if ($existingFilename !== null) {
            self::mirrorToPublicMedia($existingFilename, $directory);

            return $existingFilename;
        }

        $extension = strtolower($image->getClientOriginalExtension());
        $filename = Str::slug($nameSeed ?: 'image') . '-' . now()->format('YmdHis') . '-' . Branding::fileToken();

        $creatorAvailable = match ($extension) {
            'png' => function_exists('imagecreatefrompng'),
            'gif' => function_exists('imagecreatefromgif'),
            'webp' => function_exists('imagecreatefromwebp'),
            'jpg', 'jpeg' => function_exists('imagecreatefromjpeg'),
            default => false,
        };

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) && function_exists('imagejpeg') && $creatorAvailable) {
            $temporaryName = $filename . '.' . $extension;
            $image->move($targetPath, $temporaryName);
            $temporaryPath = $targetPath . DIRECTORY_SEPARATOR . $temporaryName;
            $compressedName = $filename . '.jpg';
            $compressedPath = $targetPath . DIRECTORY_SEPARATOR . $compressedName;

            $resource = match ($extension) {
                'png' => imagecreatefrompng($temporaryPath),
                'gif' => imagecreatefromgif($temporaryPath),
                'webp' => imagecreatefromwebp($temporaryPath),
                default => imagecreatefromjpeg($temporaryPath),
            };

            if ($resource) {
                imagejpeg($resource, $compressedPath, $quality);
                imagedestroy($resource);

                if (File::exists($temporaryPath)) {
                    File::delete($temporaryPath);
                }

                self::mirrorToPublicMedia($compressedName, $directory);

                return $compressedName;
            }

            self::mirrorToPublicMedia($temporaryName, $directory);

            return $temporaryName;
        }

        $storedName = $filename . '.' . $extension;
        $image->move($targetPath, $storedName);

        self::mirrorToPublicMedia($storedName, $directory);

        return $storedName;
    }

    protected static function existingSameDirectoryFilename(UploadedFile $image, string $directory): ?string
    {
        try {
            if (!Schema::hasTable('psfm_media_assets') || !is_file($image->getRealPath())) {
                return null;
            }

            $hash = hash_file('sha256', $image->getRealPath());
            $directory = trim($directory, '/');

            $asset = PsfmMediaAsset::query()
                ->where('sha256', $hash)
                ->where('file_path', 'like', $directory . '/%')
                ->where('duplicate_status', '!=', 'archived')
                ->orderBy('file_size')
                ->first();

            return $asset ? basename($asset->file_path) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    public static function replace(?string $oldFilename, UploadedFile $image, string $directory, string $nameSeed = 'image', array $protected = ['default.png', 'banner.png']): string
    {
        $newFilename = self::store($image, $directory, $nameSeed);
        self::delete($oldFilename, $directory, $protected);

        return $newFilename;
    }

    public static function delete(?string $filename, string $directory, array $protected = ['default.png', 'banner.png']): void
    {
        $filename = basename((string) $filename);

        if ($filename === '' || in_array($filename, $protected, true)) {
            return;
        }

        $path = base_path(trim($directory, '/') . DIRECTORY_SEPARATOR . $filename);

        if (File::exists($path)) {
            File::delete($path);
        }

        $publicPath = self::publicMediaPath($filename, $directory);

        if ($publicPath && File::exists($publicPath)) {
            File::delete($publicPath);
        }
    }

    protected static function mirrorToPublicMedia(string $filename, string $directory): void
    {
        $sourcePath = base_path(trim($directory, '/') . DIRECTORY_SEPARATOR . basename($filename));
        $publicPath = self::publicMediaPath($filename, $directory);

        if (! $publicPath || ! File::exists($sourcePath)) {
            return;
        }

        File::ensureDirectoryExists(dirname($publicPath));
        File::copy($sourcePath, $publicPath);
    }

    protected static function publicMediaPath(string $filename, string $directory): ?string
    {
        $directory = trim($directory, '/');

        if ($directory === '' || ! Str::startsWith($directory, 'media/')) {
            return null;
        }

        return public_path($directory . DIRECTORY_SEPARATOR . basename($filename));
    }
}
