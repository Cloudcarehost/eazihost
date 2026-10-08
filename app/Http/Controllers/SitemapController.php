<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        return response()->view('sitemap.index')->header('Content-Type', 'text/xml');
    }

    public function blogs()
    {
        $blogs = Blog::where('type', 'blog')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->cursor();
            
        return response()->view('sitemap.dynamic', [
            'items' => $blogs,
            'routePrefix' => 'single-blog'
        ])->header('Content-Type', 'text/xml');
    }

    public function kb()
    {
        $kbs = Blog::where('type', 'kb')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->cursor();
            
        return response()->view('sitemap.dynamic', [
            'items' => $kbs,
            'routePrefix' => 'single-kb'
        ])->header('Content-Type', 'text/xml');
    }
}
