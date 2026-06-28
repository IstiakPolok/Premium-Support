<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class ProtectedMediaController extends Controller
{
    private const DIRECTORIES = [
        'contact' => 'media/contact',
        'job-application' => 'media/job-applie',
        'vendor-registration' => 'media/vendor-registration',
    ];

    public function show(string $category, string $filename): Response
    {
        abort_unless(array_key_exists($category, self::DIRECTORIES), 404);

        $safeFilename = basename($filename);
        abort_if($safeFilename === '' || $safeFilename !== $filename, 404);

        $directory = base_path(self::DIRECTORIES[$category]);
        $path = $directory . DIRECTORY_SEPARATOR . $safeFilename;

        abort_unless(File::isFile($path), 404);

        $response = response()->file($path, [
            'X-Robots-Tag' => 'noindex, nofollow, noarchive',
        ]);

        $response->setPrivate();
        $response->headers->set('Cache-Control', 'private, no-store, max-age=0, must-revalidate');

        return $response;
    }
}
