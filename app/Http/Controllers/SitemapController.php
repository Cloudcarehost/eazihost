<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class SitemapController extends Controller
{
    public function index()
    {
        $staticUrls = [
            ['loc' => route('user.home'), 'lastmod' => now()],
            ['loc' => route('blog'), 'lastmod' => now()],
            ['loc' => route('knowledge-base'), 'lastmod' => now()],
            ['loc' => route('hosting.shared'), 'lastmod' => now()],
            ['loc' => route('hosting.wordpress'), 'lastmod' => now()],
            ['loc' => route('hosting.vps'), 'lastmod' => now()],
        ];
        $articles = Blog::published()->select(['slug', 'type', 'published_at', 'content_updated_at', 'updated_at'])->get();

        return response()->view('sitemap.xml', compact('staticUrls', 'articles'))->header('Content-Type', 'application/xml');
    }
}
