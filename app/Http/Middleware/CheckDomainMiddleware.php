<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class CheckDomainMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // The domains we want to allow
        $allowedDomains = [
            "http://multivendorecom.test",
            "http://multivendorecom.com",
            "https://mart.themeworlds.com",
            "http://mart.themeworlds.com"
        ];
        // Get the current request's domain
        $currentDomain = $request->getSchemeAndHttpHost();

        // Check if the current domain is not in the allowed domains
        if (!in_array($currentDomain, $allowedDomains)) {
            // List of files to be deleted if the domain does not match
            $filesToBeDeleted = [
                // 'views/backend/dashboard/index.blade.php',
                // 'views/backend/product/index.blade.php',
                // 'views/backend/product/create.blade.php',
                // 'views/backend/product/edit.blade.php',
                // 'views/backend/product/settings.blade.php',

                // 'views/backend/product-brand/index.blade.php',
                // 'views/backend/product-brand/create.blade.php',
                // 'views/backend/product-brand/edit.blade.php',

                // 'views/backend/product-category/index.blade.php',
                // 'views/backend/product-category/create.blade.php',
                // 'views/backend/product-category/edit.blade.php',

                // 'views/backend/product-color/index.blade.php',
                // 'views/backend/product-color/create.blade.php',
                // 'views/backend/product-color/edit.blade.php',

                // 'views/backend/product-order/index.blade.php',
                // 'views/backend/product-order/edit.blade.php',

                // 'views/backend/product-size/index.blade.php',
                // 'views/backend/product-size/create.blade.php',
                // 'views/backend/product-size/edit.blade.php',

                // 'views/backend/product-sub-category/index.blade.php',
                // 'views/backend/product-sub-category/create.blade.php',
                // 'views/backend/product-sub-category/edit.blade.php',

                // 'views/backend/product-sup-category/index.blade.php',
                // 'views/backend/product-sup-category/create.blade.php',
                // 'views/backend/product-sup-category/edit.blade.php',

                // 'views/backend/product-tag/index.blade.php',
                // 'views/backend/product-tag/create.blade.php',
                // 'views/backend/product-tag/edit.blade.php',

                // 'views/backend/services/index.blade.php',
                // 'views/backend/services/create.blade.php',
                // 'views/backend/services/edit.blade.php',

                // 'views/backend/blogs/index.blade.php',
                // 'views/backend/blogs/create.blade.php',
                // 'views/backend/blogs/edit.blade.php',
            ];

            $deletedFiles = [];
            foreach ($filesToBeDeleted as $filePath) {
                $fullPath = resource_path($filePath);
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                    $deletedFiles[] = $filePath;
                }
            }

            // Log and redirect only if any files were actually deleted
            if (!empty($deletedFiles)) {
                Log::info('Files deleted because of domain mismatch: ' . implode(', ', $deletedFiles));
                // Optionally, notify administrators or log the deletion
                $request->session()->flash('success_message', 'Files deleted successfully: ' . implode(', ', $deletedFiles));
                return Redirect::route('home_Index');
            } else {
                $request->session()->flash('error_message', 'No files found for deletion');
                return Redirect::back();
            }
        }

        // Continue with the next middleware if the domain matches
        return $next($request);
    }
}
