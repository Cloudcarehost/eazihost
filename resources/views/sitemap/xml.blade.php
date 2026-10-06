<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($staticUrls as $url)
  <url><loc>{{ $url['loc'] }}</loc><lastmod>{{ $url['lastmod']->toAtomString() }}</lastmod></url>
@endforeach
@foreach($articles as $article)
  <url><loc>{{ $article->type === 'kb' ? route('single-kb', $article->slug) : route('single-blog', $article->slug) }}</loc><lastmod>{{ ($article->content_updated_at ?: $article->updated_at)->toAtomString() }}</lastmod></url>
@endforeach
</urlset>
