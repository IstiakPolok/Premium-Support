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

                return $compressedName;
            }

            return $temporaryName;
        }

        $storedName = $filename . '.' . $extension;
        $image->move($targetPath, $storedName);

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
    }
}
