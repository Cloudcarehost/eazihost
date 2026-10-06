<x-user-layout :meta="$seo">
<!-- cch-page-presentation:v2 -->
    @php
        $articleSchema = ['@context' => 'https://schema.org', '@type' => 'TechArticle', 'headline' => $kb->title, 'description' => $seo['description'], 'mainEntityOfPage' => $seo['canonical'], 'image' => [$seo['image']], 'datePublished' => $kb->published_at?->toIso8601String(), 'dateModified' => ($kb->content_updated_at ?: $kb->updated_at)?->toIso8601String(), 'author' => ['@type' => 'Person', 'name' => optional($kb->user)->name ?: 'CloudCareHost'], 'publisher' => ['@type' => 'Organization', 'name' => 'CloudCareHost']];
        $breadcrumbSchema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('user.home')], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Knowledge Base', 'item' => route('knowledge-base')], ['@type' => 'ListItem', 'position' => 3, 'name' => $kb->title, 'item' => $seo['canonical']]]];
    @endphp
    @push('schema')<script type="application/ld+json">@json($articleSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)</script><script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)</script>@endpush
    @include('user.partials.single-content', ['content' => $kb, 'relatedContent' => $relatedKbs])
</x-user-layout>
