@php
    $schemaImage = app(\App\Services\HeroImageService::class)->resolve((string) $slot, request(), $meta['image'] ?? null);
    $pageSchema = app(\App\Services\PublicPageSchemaService::class)->graph(
        request(),
        $meta['title'] ?? $__env->yieldContent('title', 'CloudCareHost'),
        $meta['description'] ?? $__env->yieldContent('meta_description', 'CloudCareHost provides hosting and domain services.'),
        $schemaImage,
        $meta['canonical'] ?? null
    );
@endphp
<script id="page-schema" type="application/ld+json">{!! json_encode($pageSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
