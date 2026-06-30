@php
    $directory = trim($directory ?? '', '/');
    $filename = $filename ?? null;
    $path = isset($path) && is_string($path) ? trim($path, '/') : '';
    $src = $src ?? null;
    $alt = $alt ?? '';
    $class = $class ?? null;
    $loading = $loading ?? 'lazy';
    $decoding = $decoding ?? 'async';
    $fetchpriority = $fetchpriority ?? null;
    $sizes = $sizes ?? null;
    $defaultSizes = '(max-width: 575px) calc(100vw - 24px), (max-width: 991px) 50vw, 33vw';
    $responsiveWidths = collect($responsiveWidths ?? [360, 480, 640, 768, 960, 1200, 1600])
        ->map(fn ($value) => (int) $value)
        ->filter(fn ($value) => $value > 0)
        ->unique()
        ->sort()
        ->values();
    $width = $width ?? null;
    $height = $height ?? null;
    $objectPosition = $objectPosition ?? null;
    $fallbackDirectory = trim($fallbackDirectory ?? '', '/');
    $fallbackFilename = $fallbackFilename ?? null;
    $errorFallbackPath = trim($errorFallbackPath ?? 'media/banner/20260422104706-premium-sa.com.webp', '/');
    $errorFallbackSrc = asset('/' . $errorFallbackPath);
    $webpSrc = null;
    $webpSrcset = null;
    $localImagePath = null;
    $appendMediaVersion = static function (string $url, ?string $path): string {
        if (! $path || ! file_exists($path)) {
            return $url;
        }

        $separator = str_contains($url, '?') ? '&' : '?';

        return $url . $separator . 'v=' . filemtime($path);
    };

    if (($directory && $filename) || $path) {
        $isRelativeAssetPath = $path !== '';

        if ($isRelativeAssetPath) {
            $path = str_replace('\\', '/', $path);
            $path = ltrim($path, '/');
            $filename = basename($path);
            $directory = trim(str_replace('\\', '/', dirname($path)), './');
            $src = $src ?: asset($path);
        } else {
            $filename = \App\Support\PublicMedia::safeFilename($filename);
            $src = $src ?: asset("/media/{$directory}/{$filename}");
        }

        $fallbackFilename = $fallbackFilename ? \App\Support\PublicMedia::safeFilename($fallbackFilename) : null;
        $resolvePath = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            $path = trim(str_replace('\\', '/', $path), '/');
            $candidates = [public_path($path)];

            if (str_starts_with($path, 'media/')) {
                $candidates[] = base_path($path);
            }

            foreach ($candidates as $candidate) {
                if (file_exists($candidate)) {
                    return $candidate;
                }
            }

            return null;
        };

        $localImagePath = "media/{$directory}/{$filename}";
        if ($isRelativeAssetPath) {
            $localImagePath = "{$directory}/{$filename}";
        }

        $resolvedImagePath = $resolvePath($localImagePath);

        if (! $isRelativeAssetPath && ! $resolvedImagePath && $fallbackDirectory && $fallbackFilename) {
            $fallbackImagePath = "media/{$fallbackDirectory}/{$fallbackFilename}";
            $resolvedFallbackPath = $resolvePath($fallbackImagePath);

            if ($resolvedFallbackPath) {
                $directory = $fallbackDirectory;
                $filename = $fallbackFilename;
                $localImagePath = $fallbackImagePath;
                $resolvedImagePath = $resolvedFallbackPath;
                $src = asset("/media/{$directory}/{$filename}");
            }
        }

        if (! $resolvedImagePath) {
            $defaultFallbacks = [
                'media/banner/20260422104706-premium-sa.com.webp',
                'media/service/psfm-facility-management-technical-team.jpg',
            ];

            foreach ($defaultFallbacks as $defaultFallbackPath) {
                $resolvedDefaultFallbackPath = $resolvePath($defaultFallbackPath);

                if ($resolvedDefaultFallbackPath) {
                    $fallbackPathInfo = pathinfo($defaultFallbackPath);
                    $directory = trim($fallbackPathInfo['dirname'] ?? '', './');
                    $filename = $fallbackPathInfo['basename'] ?? basename($defaultFallbackPath);
                    $localImagePath = $defaultFallbackPath;
                    $resolvedImagePath = $resolvedDefaultFallbackPath;
                    $src = asset('/' . $defaultFallbackPath);
                    $isRelativeAssetPath = true;

                    break;
                }
            }
        }

        if ($resolvedImagePath) {
            $src = $appendMediaVersion($src, $resolvedImagePath);
        }

        $pathInfo = pathinfo($filename);
        $webpPath = ($isRelativeAssetPath ? "{$directory}/{$pathInfo['filename']}.webp" : "media/{$directory}/{$pathInfo['filename']}.webp");
        $resolvedWebpPath = $resolvePath($webpPath);

        if ($resolvedWebpPath) {
            $webpSrc = $appendMediaVersion(asset("/{$webpPath}"), $resolvedWebpPath);
        }

        if ((!$width || !$height) && $resolvedImagePath) {
            $imageSize = @getimagesize($resolvedImagePath);
            $width = $width ?: ($imageSize[0] ?? null);
            $height = $height ?: ($imageSize[1] ?? null);
        }

        if ($webpSrc && $resolvedImagePath) {
            $sourceWidth = (int) ($width ?: 0);
            $webpSources = [];

            foreach ($responsiveWidths as $responsiveWidth) {
                if ($sourceWidth > 0 && $responsiveWidth > $sourceWidth) {
                    continue;
                }

                $variantPath = ($isRelativeAssetPath ? "{$directory}/{$pathInfo['filename']}-{$responsiveWidth}w.webp" : "media/{$directory}/{$pathInfo['filename']}-{$responsiveWidth}w.webp");
                $resolvedVariantPath = $resolvePath($variantPath);

                if ($resolvedVariantPath) {
                    $webpSources[$responsiveWidth] = $appendMediaVersion(asset("/{$variantPath}"), $resolvedVariantPath) . " {$responsiveWidth}w";
                }
            }

            if ($sourceWidth > 0 && !isset($webpSources[$sourceWidth])) {
                $webpSources[$sourceWidth] = $webpSrc . " {$sourceWidth}w";
            }

            if (!empty($webpSources)) {
                ksort($webpSources);
                $webpSrcset = implode(', ', $webpSources);
                $sizes = $sizes ?: $defaultSizes;
            }
        }
    }

    $inlineStyle = $objectPosition ? "object-position: {$objectPosition};" : null;
    $onError = "this.onerror=null;var p=this.parentNode;if(p&&p.tagName==='PICTURE'){Array.from(p.querySelectorAll('source')).forEach(function(s){s.remove();});}this.src='{$errorFallbackSrc}';";
@endphp

@if ($webpSrc)
    <picture>
        <source srcset="{{ $webpSrcset ?: $webpSrc }}" type="image/webp" @if($sizes) sizes="{{ $sizes }}" @endif>
        <img src="{{ $src }}" alt="{{ $alt }}" @if($class) class="{{ $class }}" @endif
            loading="{{ $loading }}" decoding="{{ $decoding }}" @if($width) width="{{ $width }}" @endif
            @if($height) height="{{ $height }}" @endif @if($sizes) sizes="{{ $sizes }}" @endif
            @if($inlineStyle) style="{{ $inlineStyle }}" @endif @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
            onerror="{{ $onError }}">
    </picture>
@else
    <img src="{{ $src }}" alt="{{ $alt }}" @if($class) class="{{ $class }}" @endif
        loading="{{ $loading }}" decoding="{{ $decoding }}" @if($width) width="{{ $width }}" @endif
        @if($height) height="{{ $height }}" @endif @if($sizes) sizes="{{ $sizes }}" @endif
        @if($inlineStyle) style="{{ $inlineStyle }}" @endif @if($fetchpriority) fetchpriority="{{ $fetchpriority }}" @endif
        onerror="{{ $onError }}">
@endif
