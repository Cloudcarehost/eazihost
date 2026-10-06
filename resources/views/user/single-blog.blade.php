<x-user-layout :meta="$seo">
<!-- cch-page-presentation:v2 -->
    @php
        $articleSchema = ['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $blog->title, 'description' => $seo['description'], 'mainEntityOfPage' => $seo['canonical'], 'image' => [$seo['image']], 'datePublished' => $blog->published_at?->toIso8601String(), 'dateModified' => ($blog->content_updated_at ?: $blog->updated_at)?->toIso8601String(), 'author' => ['@type' => 'Person', 'name' => optional($blog->user)->name ?: 'CloudCareHost'], 'publisher' => ['@type' => 'Organization', 'name' => 'CloudCareHost', 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/cloudcarehost-logo.jpeg')]]];
        $breadcrumbSchema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('user.home')], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')], ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => $seo['canonical']]]];
    @endphp
    @push('schema')<script type="application/ld+json">@json($articleSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)</script><script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)</script>@endpush
    @include('user.partials.single-content', ['content' => $blog, 'relatedContent' => $relatedBlogs])
</x-user-layout>
