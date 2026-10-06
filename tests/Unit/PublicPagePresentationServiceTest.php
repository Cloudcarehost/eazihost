<?php

use App\Services\PublicPagePresentationService;

it('marks outer content sections while preserving nested layouts and scripts', function () {
    $html = '<div><section class="hero">Hero</section><section style="background:#000"><section>Inner card</section></section><section>Last</section><script>const x = "<section>";</script></div>';
    $result = (new PublicPagePresentationService())->prepare($html);
    expect($result)->toContain('class="hero cch-page-hero"')
        ->toContain('<section style="background:#000" class="cch-page-section"><section>Inner card</section>')
        ->toContain('<section class="cch-page-section">Last</section>')
        ->toContain('<script>const x = "<section>";</script>');
});

it('preserves an article header and does not mistake the author panel for a hero', function () {
    $result = (new PublicPagePresentationService())->prepare('<header class="article-hero">Title</header><section>Author</section>');
    expect($result)->toContain('<section class="cch-page-section">Author</section>')->not->toContain('cch-page-hero');
});


it('marks the hero title without promoting badges or section headings', function () {
    $html = '<!-- <section> --> <section><h1 class="inline-flex">Hosting</h1><h2>Build your website</h2></section><section><h2>Features</h2></section>';
    $result = (new PublicPagePresentationService())->prepare($html);
    expect($result)->toContain('<!-- <section> -->')
        ->toContain('<h1 class="inline-flex">Hosting</h1>')
        ->toContain('<h2 class="cch-hero-title">Build your website</h2>')
        ->toContain('<section class="cch-page-section"><h2>Features</h2>');
});
