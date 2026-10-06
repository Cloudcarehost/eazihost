<x-user-layout :meta="$seo">
<!-- cch-page-presentation:v2 -->
    @php
        $articleSchema = ['@context' => 'https://schema.org', '@type' => 'TechArticle', 'headline' => $kb->title, 'description' => $seo['description'], 'mainEntityOfPage' => $seo['canonical'], 'image' => [app(\App\Services\HeroImageService::class)->resolve('<section><img src="'.e($kb->thumbnail ? asset($kb->thumbnail) : $seo['image']).'"></section>', request())], 'inLanguage' => 'en-US', 'datePublished' => $kb->published_at?->toIso8601String(), 'dateModified' => ($kb->content_updated_at ?: $kb->updated_at)?->toIso8601String(), 'author' => ['@type' => optional($kb->user)->name ? 'Person' : 'Organization', 'name' => optional($kb->user)->name ?: 'CloudCareHost'], 'publisher' => ['@type' => 'Organization', 'name' => 'CloudCareHost']];
        $breadcrumbSchema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => \App\Support\CanonicalUrl::forRequest(request(), '/')], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Knowledge Base', 'item' => \App\Support\CanonicalUrl::forRequest(request(), '/knowledge-base')], ['@type' => 'ListItem', 'position' => 3, 'name' => $kb->title, 'item' => $seo['canonical']]]];
    @endphp
    @push('schema')<script type="application/ld+json">@json($articleSchema, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)</script><script type="application/ld+json">@json($breadcrumbSchema, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)</script>@endpush
    @include('user.partials.single-content', ['content' => $kb, 'relatedContent' => $relatedKbs])
</x-user-layout>
