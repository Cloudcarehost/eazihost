<?php

use App\Models\Blog;
use App\Services\BlogContentService;

it('preserves unicode content while removing unsafe HTML', function () {
    $blog = new Blog();
    $blog->id = 14;

    $content = (new BlogContentService())->prepare(
        $blog,
        '<h2>Symbols © ™ ₹</h2><p>Emoji 😀 🚀 — café</p><script>alert(1)</script><a href="javascript:alert(1)">unsafe</a>'
    );

    expect($content)
        ->toContain('Symbols © ™ ₹')
        ->toContain('Emoji 😀 🚀 — café')
        ->not->toContain('<script')
        ->not->toContain('javascript:');
});
