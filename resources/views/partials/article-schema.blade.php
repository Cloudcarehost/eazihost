@php
    $articleUrl = \App\Support\CanonicalUrl::forRequest(request());
    $articleOrigin = rtrim(\App\Support\CanonicalUrl::forRequest(request(), '/'), '/');
    $articleImage = app(\App\Services\HeroImageService::class)->resolve(
        '<section><img src="'.e($article->thumbnail ? asset($article->thumbnail) : asset('images/cloudcarehost-logo.jpeg')).'"></section>', request()
    );
    $articleSchema = [
        '@context' => 'https://schema.org', '@type' => $articleType, '@id' => $articleUrl.'#article',
        'headline' => $article->title,
        'description' => $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 155),
        'mainEntityOfPage' => ['@id' => $articleUrl.'#webpage'], 'inLanguage' => 'en-US',
        'image' => [$articleImage],
        'author' => ['@type' => optional($article->user)->name ? 'Person' : 'Organization',
            'name' => optional($article->user)->name ?: 'CloudCareHost'],
        'publisher' => ['@id' => $articleOrigin.'/#organization'],
    ];
    if ($article->published_at) $articleSchema['datePublished'] = $article->published_at->toIso8601String();
    if ($article->updated_at) $articleSchema['dateModified'] = $article->updated_at->toIso8601String();
@endphp
@push('schema')
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
@endpush
