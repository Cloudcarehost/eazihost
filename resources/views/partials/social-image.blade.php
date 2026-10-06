@php
    $heroImage = app(\App\Services\HeroImageService::class)->resolve((string) $slot, request(), $meta['image'] ?? null);
@endphp
<meta property="og:image" content="{{ $heroImage }}">
<meta name="twitter:image" content="{{ $heroImage }}">
