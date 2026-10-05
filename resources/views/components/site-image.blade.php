@props([
    'mediaKey',
    'alt' => '',
    'fallback' => null,
    'loading' => 'lazy',
    'width' => null,
    'height' => null,
])

@php
    $managedImage = app(\App\Services\SiteMediaService::class)->resolve(
        $mediaKey,
        $fallback,
        $alt
    );
    $hasMarkupFallback = trim((string) $slot) !== '';
    $renderManagedImage = $managedImage['has_override'] || !$hasMarkupFallback;
@endphp

@if ($renderManagedImage && $managedImage['url'])
    <img
        src="{{ $managedImage['url'] }}"
        alt="{{ $managedImage['alt_text'] }}"
        loading="{{ $loading }}"
        @if ($width) width="{{ $width }}" @endif
        @if ($height) height="{{ $height }}" @endif
        decoding="async"
        {{ $attributes }}
    >
@elseif ($hasMarkupFallback)
    {{ $slot }}
@endif
