<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class PsfmClientLogoSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('clients') || Client::count() > 0) {
            return;
        }

        $path = base_path('media/client');

        if (!File::isDirectory($path)) {
            return;
        }

        collect(File::files($path))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true))
            ->take(60)
            ->each(function ($file) {
                Client::firstOrCreate(
                    ['image' => $file->getFilename()],
                    [
                        'url' => '/clients',
                        'status' => 1,
                    ]
                );
            });
    }
}
