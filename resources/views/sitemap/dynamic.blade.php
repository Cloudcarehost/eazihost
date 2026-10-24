<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<?php echo '<?xml-stylesheet type="text/xsl" href="' . url('sitemap-style.xsl') . '"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($items as $item)
    <url>
        <loc>{{ route($routePrefix, $item->slug) }}</loc>
        <lastmod>{{ ($item->updated_at ?? $item->created_at ?? now())->startOfDay()->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach
</urlset>
