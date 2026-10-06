<?php

use App\Models\Blog;
use App\Services\ContentEditorService;

it('preserves unicode content while removing unsafe HTML', function () {
    $contentItem = new Blog();
    $contentItem->id = 14;

    $content = (new ContentEditorService())->prepare(
        $contentItem,
        '<h2>Symbols © ™ ₹</h2><p>Emoji 😀 🚀 — café</p><script>alert(1)</script><a href="javascript:alert(1)">unsafe</a>'
    );

    expect($content)
        ->toContain('Symbols © ™ ₹')
        ->toContain('Emoji 😀 🚀 — café')
        ->not->toContain('<script')
        ->not->toContain('javascript:');
});

it('separates blog and knowledge base media directories', function () {
    $service = new ContentEditorService();
    $relativeDirectory = new ReflectionMethod($service, 'relativeDirectory');
    $relativePath = new ReflectionMethod($service, 'relativePath');

    $blog = new Blog(['type' => 'blog']);
    $blog->id = 14;

    $knowledgeBaseArticle = new Blog(['type' => 'kb']);
    $knowledgeBaseArticle->id = 27;

    expect($relativeDirectory->invoke($service, $blog))
        ->toBe('images/blog/14')
        ->and($relativeDirectory->invoke($service, $knowledgeBaseArticle))
        ->toBe('images/kb/27')
        ->and($relativePath->invoke($service, $knowledgeBaseArticle, '27.webp'))
        ->toBe('images/kb/27/27.webp');
});

it('applies the shared formatting and sanitization rules to knowledge base content', function () {
    $knowledgeBaseArticle = new Blog(['type' => 'kb']);
    $knowledgeBaseArticle->id = 27;

    $content = (new ContentEditorService())->prepare(
        $knowledgeBaseArticle,
        '<h2>SSH setup 🚀</h2><ul><li>Open the terminal</li></ul><table><tbody><tr><td>Command</td></tr></tbody></table><script>alert(1)</script>'
    );

    expect($content)
        ->toContain('<h2>SSH setup 🚀</h2>')
        ->toContain('<ul><li>Open the terminal</li></ul>')
        ->toContain('<table><tbody><tr><td>Command</td></tr></tbody></table>')
        ->not->toContain('<script');
});

it('limits knowledge base file cleanup to its own directory and legacy thumbnail', function () {
    $service = new ContentEditorService();
    $isManagedContentPath = new ReflectionMethod($service, 'isManagedContentPath');
    $isDeletableThumbnailPath = new ReflectionMethod($service, 'isDeletableThumbnailPath');

    $knowledgeBaseArticle = new Blog(['type' => 'kb']);
    $knowledgeBaseArticle->id = 27;

    expect($isManagedContentPath->invoke($service, $knowledgeBaseArticle, 'images/kb/27/inline-image.webp'))
        ->toBeTrue()
        ->and($isManagedContentPath->invoke($service, $knowledgeBaseArticle, 'images/kb/28/inline-image.webp'))
        ->toBeFalse()
        ->and($isManagedContentPath->invoke($service, $knowledgeBaseArticle, 'images/kb/27/../../shared.webp'))
        ->toBeFalse()
        ->and($isDeletableThumbnailPath->invoke($service, $knowledgeBaseArticle, 'images/blog/27.jpg'))
        ->toBeTrue()
        ->and($isDeletableThumbnailPath->invoke($service, $knowledgeBaseArticle, 'images/blog/28.jpg'))
        ->toBeFalse();
});

it('processes blog and knowledge base formatting with the same rules', function () {
    $service = new ContentEditorService();
    $blog = new Blog(['type' => 'blog']);
    $blog->id = 14;
    $knowledgeBaseArticle = new Blog(['type' => 'kb']);
    $knowledgeBaseArticle->id = 27;
    $html = '<p>Introduction</p><p></p><h2>Heading</h2><ol><li>Step one</li></ol>'
        .'<blockquote>Important</blockquote><pre><code>php artisan</code></pre>'
        .'<table><tbody><tr><th>Command</th></tr><tr><td>serve</td></tr></tbody></table>';

    $blogContent = $service->prepare($blog, $html);
    $knowledgeBaseContent = $service->prepare($knowledgeBaseArticle, $html);

    expect($knowledgeBaseContent)
        ->toBe($blogContent)
        ->toContain('<p></p>')
        ->toContain('<blockquote>Important</blockquote>')
        ->toContain('<pre><code>php artisan</code></pre>')
        ->toContain('<table><tbody><tr><th>Command</th></tr><tr><td>serve</td></tr></tbody></table>');
});

it('keeps approved video embeds and removes unapproved iframe sources', function () {
    $blog = new Blog(['type' => 'blog']);
    $blog->id = 14;

    $content = (new ContentEditorService())->prepare(
        $blog,
        '<iframe data-video-embed src="https://www.youtube-nocookie.com/embed/abc123" title="Video"></iframe>'
        .'<iframe data-video-embed src="https://untrusted.example/embed/abc"></iframe>'
        .'<blockquote data-callout="warning">Check your backup first.</blockquote>'
    );

    expect($content)
        ->toContain('youtube-nocookie.com/embed/abc123')
        ->toContain('data-callout="warning"')
        ->not->toContain('untrusted.example');
});
